<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\BuildingTypology;
use App\Enums\GenderZone;
use App\Models\Building;
use App\Services\QrCodeService;
use App\Services\RiskEngine\RiskScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BuildingController extends Controller
{
    public function index(RiskScoringService $riskScoring): View
    {
        $this->authorize('viewAny', Building::class);

        $buildings = Building::query()
            ->with(['rooms', 'sanitationUnits', 'findings', 'waterUtilities', 'envHealthAggregates'])
            ->orderBy('code')
            ->get();

        $riskMap = [];
        foreach ($buildings as $b) {
            $riskMap[$b->id] = $riskScoring->calculateBuildingCompositeRisk($b);
        }

        return view('buildings.index', compact('buildings', 'riskMap'));
    }

    public function create(): View
    {
        $this->authorize('create', Building::class);

        return view('buildings.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Building::class);

        $data = $this->validateData($request);
        $building = Building::query()->create($data);

        return redirect()
            ->route('buildings.show', $building)
            ->with('success', "Gedung {$building->name} berhasil ditambahkan.");
    }

    public function show(Building $building, RiskScoringService $riskScoring, QrCodeService $qrService): View
    {
        $this->authorize('view', $building);

        $building->load([
            'rooms',
            'sanitationUnits',
            'assetComponents.room',
            'findings' => fn ($q) => $q->latest(),
            'slfDocuments' => fn ($q) => $q->latest('issued_date'),
        ]);

        $risk = $riskScoring->calculateBuildingCompositeRisk($building);
        $qrSvg = $qrService->generateSvgDataUri(route('public.report.create', $building->qr_token));

        return view('buildings.show', compact('building', 'risk', 'qrSvg'));
    }

    public function edit(Building $building): View
    {
        $this->authorize('update', $building);

        return view('buildings.edit', compact('building'));
    }

    public function update(Request $request, Building $building): RedirectResponse
    {
        $this->authorize('update', $building);

        $data = $this->validateData($request, $building);
        $building->update($data);

        return redirect()
            ->route('buildings.show', $building)
            ->with('success', "Data gedung {$building->name} berhasil diperbarui.");
    }

    public function destroy(Building $building): RedirectResponse
    {
        $this->authorize('delete', $building);
        $building->delete();

        return redirect()
            ->route('buildings.index')
            ->with('success', "Gedung {$building->name} telah diarsipkan.");
    }

    public function qrLabels(Building $building, QrCodeService $qrService): View
    {
        $this->authorize('view', $building);
        $building->load(['rooms', 'sanitationUnits', 'assetComponents']);

        $labels = [];
        $labels[] = [
            'type' => 'Gedung Asrama',
            'code' => $building->code,
            'name' => $building->name,
            'url' => route('public.report.create', $building->qr_token),
            'qr' => $qrService->generateSvgDataUri(route('public.report.create', $building->qr_token)),
        ];

        foreach ($building->rooms as $room) {
            $url = route('public.report.create', $room->qr_token);
            $labels[] = [
                'type' => 'Kamar Santri',
                'code' => $building->code.' / '.$room->code,
                'name' => $room->name,
                'url' => $url,
                'qr' => $qrService->generateSvgDataUri($url),
            ];
        }

        foreach ($building->sanitationUnits as $unit) {
            $url = route('public.report.create', $unit->qr_token);
            $labels[] = [
                'type' => $unit->type->label(),
                'code' => $building->code.' / '.$unit->code,
                'name' => 'Zona '.$unit->gender_zone->value,
                'url' => $url,
                'qr' => $qrService->generateSvgDataUri($url),
            ];
        }

        foreach ($building->assetComponents as $asset) {
            $url = route('public.report.create', $asset->qr_token);
            $labels[] = [
                'type' => 'Aset: '.$asset->category->label(),
                'code' => $building->code,
                'name' => $asset->name,
                'url' => $url,
                'qr' => $qrService->generateSvgDataUri($url),
            ];
        }

        return view('buildings.qr-labels', compact('building', 'labels'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?Building $building = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:40', Rule::unique('buildings', 'code')->ignore($building?->id)],
            'name' => ['required', 'string', 'max:255'],
            'typology' => ['required', Rule::enum(BuildingTypology::class)],
            'gender_zone' => ['required', Rule::enum(GenderZone::class)],
            'floors_count' => ['required', 'integer', 'min:1', 'max:20'],
            'year_built' => ['required', 'integer', 'min:1950', 'max:2035'],
            'crv_amount_rp' => ['required', 'integer', 'min:1000000'],
            'total_santri' => ['required', 'integer', 'min:0', 'max:50000'],
            'is_active' => ['sometimes', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active', true)];
    }
}
