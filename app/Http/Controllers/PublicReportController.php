<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\BuildingDimension;
use App\Enums\FindingStatus;
use App\Enums\PublicReportCategory;
use App\Enums\PublicReportStatus;
use App\Models\AssetComponent;
use App\Models\Building;
use App\Models\Finding;
use App\Models\PublicReport;
use App\Models\Room;
use App\Models\SanitationUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PublicReportController extends Controller
{
    public function create(string $qrToken): View
    {
        $resolved = $this->resolveLocation($qrToken);
        abort_if($resolved === null, 404, 'QR Lokasi tidak ditemukan.');

        return view('public.report-form', [
            'qrToken' => $qrToken,
            'building' => $resolved['building'],
            'room' => $resolved['room'],
            'sanitationUnit' => $resolved['sanitationUnit'],
            'assetComponent' => $resolved['assetComponent'],
            'locationLabel' => $resolved['label'],
        ]);
    }

    public function store(Request $request, string $qrToken): RedirectResponse
    {
        $resolved = $this->resolveLocation($qrToken);
        abort_if($resolved === null, 404);

        // Honeypot anti-spam check
        if ($request->filled('website_url')) {
            abort(422, 'Permintaan tidak valid.');
        }

        $data = $request->validate([
            'category' => ['required', Rule::enum(PublicReportCategory::class)],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $report = PublicReport::query()->create([
            'building_id' => $resolved['building']->id,
            'room_id' => $resolved['room']?->id,
            'sanitation_unit_id' => $resolved['sanitationUnit']?->id,
            'category' => $data['category'],
            'description' => $data['description'],
            'status' => PublicReportStatus::RECEIVED,
        ]);

        return redirect()
            ->route('public.report.status', ['tracking_code' => $report->tracking_code])
            ->with('submitted', $report->tracking_code);
    }

    public function status(Request $request): View
    {
        $code = trim((string) $request->query('tracking_code', ''));
        $report = null;

        if ($code !== '') {
            $report = PublicReport::query()
                ->with(['building', 'room', 'sanitationUnit', 'finding.workOrder'])
                ->where('tracking_code', strtoupper($code))
                ->first();
        }

        return view('public.report-status', compact('code', 'report'));
    }

    public function index(): View
    {
        $this->authorize('viewAny', PublicReport::class);

        $reports = PublicReport::query()
            ->with(['building', 'room', 'sanitationUnit', 'finding.workOrder'])
            ->latest()
            ->paginate(15);

        return view('public-reports.index', compact('reports'));
    }

    public function convertToFinding(Request $request, PublicReport $publicReport): RedirectResponse
    {
        $this->authorize('triage', $publicReport);

        if ($publicReport->finding_id !== null) {
            return back()->with('info', 'Laporan ini sudah dikonversi menjadi Temuan.');
        }

        $data = $request->validate([
            'likelihood' => ['required', 'integer', 'min:1', 'max:5'],
            'impact' => ['required', 'integer', 'min:1', 'max:5'],
            'estimated_cost_rp' => ['required', 'integer', 'min:0'],
            'is_life_safety_p1' => ['sometimes', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $publicReport, $data): void {
            $dimension = match ($publicReport->category) {
                PublicReportCategory::LISTRIK, PublicReportCategory::STRUKTUR_BAHAYA => BuildingDimension::KESELAMATAN,
                PublicReportCategory::TOILET_RUSAK, PublicReportCategory::AIR_MATI, PublicReportCategory::KEBERSIHAN => BuildingDimension::KESEHATAN,
                default => BuildingDimension::KENYAMANAN,
            };

            $finding = Finding::query()->create([
                'building_id' => $publicReport->building_id,
                'room_id' => $publicReport->room_id,
                'sanitation_unit_id' => $publicReport->sanitation_unit_id,
                'dimension' => $dimension,
                'title' => '[Laporan QR '.$publicReport->tracking_code.'] '.$publicReport->category->label(),
                'description' => $publicReport->description,
                'likelihood' => (int) $data['likelihood'],
                'impact' => (int) $data['impact'],
                'is_life_safety_p1' => $request->boolean('is_life_safety_p1'),
                'estimated_cost_rp' => (int) $data['estimated_cost_rp'],
                'status' => FindingStatus::OPEN,
            ]);

            $publicReport->update([
                'status' => PublicReportStatus::TRIAGED,
                'finding_id' => $finding->id,
            ]);
        });

        return back()->with('success', "Laporan {$publicReport->tracking_code} berhasil dikonversi menjadi Temuan.");
    }

    public function reject(PublicReport $publicReport): RedirectResponse
    {
        $this->authorize('triage', $publicReport);
        $publicReport->update(['status' => PublicReportStatus::REJECTED]);

        return back()->with('success', "Laporan {$publicReport->tracking_code} ditandai ditolak.");
    }

    /**
     * @return array{building: Building, room: ?Room, sanitationUnit: ?SanitationUnit, assetComponent: ?AssetComponent, label: string}|null
     */
    private function resolveLocation(string $qrToken): ?array
    {
        if ($building = Building::query()->where('qr_token', $qrToken)->first()) {
            return [
                'building' => $building,
                'room' => null,
                'sanitationUnit' => null,
                'assetComponent' => null,
                'label' => $building->name.' ('.$building->code.')',
            ];
        }

        if ($room = Room::query()->with('building')->where('qr_token', $qrToken)->first()) {
            return [
                'building' => $room->building,
                'room' => $room,
                'sanitationUnit' => null,
                'assetComponent' => null,
                'label' => $room->building->name.' — '.$room->name.' ('.$room->code.')',
            ];
        }

        if ($unit = SanitationUnit::query()->with('building')->where('qr_token', $qrToken)->first()) {
            return [
                'building' => $unit->building,
                'room' => null,
                'sanitationUnit' => $unit,
                'assetComponent' => null,
                'label' => $unit->building->name.' — '.$unit->type->label().' ('.$unit->code.')',
            ];
        }

        if ($asset = AssetComponent::query()->with(['building', 'room'])->where('qr_token', $qrToken)->first()) {
            return [
                'building' => $asset->building,
                'room' => $asset->room,
                'sanitationUnit' => null,
                'assetComponent' => $asset,
                'label' => $asset->building->name.' — '.$asset->name,
            ];
        }

        return null;
    }
}
