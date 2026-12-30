<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\InspectionCycleType;
use App\Enums\InspectionStatus;
use App\Models\Building;
use App\Models\Inspection;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InspectionController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Inspection::class);

        $inspections = Inspection::query()
            ->with(['building', 'inspector'])
            ->withCount('findings')
            ->latest('inspection_date')
            ->paginate(15);

        return view('inspections.index', compact('inspections'));
    }

    public function create(): View
    {
        $this->authorize('create', Inspection::class);
        $buildings = Building::query()->where('is_active', true)->orderBy('code')->get();

        return view('inspections.create', compact('buildings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Inspection::class);

        $data = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'inspection_date' => ['required', 'date'],
            'cycle_type' => ['required', Rule::enum(InspectionCycleType::class)],
            'safety_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'health_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'comfort_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'accessibility_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::enum(InspectionStatus::class)],
            'evidence_photos.*' => ['nullable', 'image', 'max:4096'],
        ]);

        $inspection = Inspection::query()->create([
            ...collect($data)->except('evidence_photos')->all(),
            'inspector_id' => $request->user()->id,
        ]);

        if ($request->hasFile('evidence_photos')) {
            foreach ($request->file('evidence_photos') as $file) {
                $inspection->addMedia($file)->toMediaCollection('inspection_evidence', 'private');
            }
        }

        return redirect()
            ->route('inspections.show', $inspection)
            ->with('success', 'Data inspeksi berkala berhasil disimpan.');
    }

    public function show(Inspection $inspection): View
    {
        $this->authorize('view', $inspection);
        $inspection->load(['building.rooms', 'building.sanitationUnits', 'building.assetComponents', 'inspector', 'findings', 'media']);

        return view('inspections.show', compact('inspection'));
    }

    public function updateStatus(Request $request, Inspection $inspection): RedirectResponse
    {
        $this->authorize('update', $inspection);

        $data = $request->validate([
            'status' => ['required', Rule::enum(InspectionStatus::class)],
        ]);

        $inspection->update(['status' => $data['status']]);

        return back()->with('success', 'Status inspeksi diperbarui.');
    }

    public function pdf(Inspection $inspection): Response
    {
        $this->authorize('view', $inspection);
        $inspection->load(['building', 'inspector', 'findings']);

        $pdf = Pdf::loadView('exports.inspection-pdf', compact('inspection'));

        return $pdf->download("berita-acara-inspeksi-{$inspection->building->code}-{$inspection->inspection_date->format('Ymd')}.pdf");
    }
}
