<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\BuildingDimension;
use App\Enums\FindingStatus;
use App\Enums\WorkOrderStatus;
use App\Models\Building;
use App\Models\Finding;
use App\Models\MaintenanceLog;
use App\Models\WorkOrder;
use App\Services\Maintenance\WorkOrderStateMachine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FindingController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Finding::class);

        $query = Finding::query()->with(['building', 'inspection', 'workOrder'])->latest();

        if ($request->filled('building_id')) {
            $query->where('building_id', $request->integer('building_id'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->boolean('p1_only')) {
            $query->where('is_life_safety_p1', true);
        }

        $findings = $query->paginate(15)->withQueryString();
        $buildings = Building::query()->where('is_active', true)->orderBy('code')->get();

        return view('findings.index', compact('findings', 'buildings'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Finding::class);
        $buildings = Building::query()->where('is_active', true)->with(['rooms', 'sanitationUnits', 'assetComponents'])->orderBy('code')->get();
        $selectedInspectionId = $request->integer('inspection_id') ?: null;
        $selectedBuildingId = $request->integer('building_id') ?: null;

        return view('findings.create', compact('buildings', 'selectedInspectionId', 'selectedBuildingId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Finding::class);

        $data = $request->validate([
            'inspection_id' => ['nullable', 'exists:inspections,id'],
            'building_id' => ['required', 'exists:buildings,id'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'sanitation_unit_id' => ['nullable', 'exists:sanitation_units,id'],
            'asset_component_id' => ['nullable', 'exists:asset_components,id'],
            'dimension' => ['required', Rule::enum(BuildingDimension::class)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'likelihood' => ['required', 'integer', 'min:1', 'max:5'],
            'impact' => ['required', 'integer', 'min:1', 'max:5'],
            'is_life_safety_p1' => ['sometimes', 'boolean'],
            'estimated_cost_rp' => ['required', 'integer', 'min:0'],
            'evidence_photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $finding = Finding::query()->create([
            ...collect($data)->except('evidence_photo')->all(),
            'is_life_safety_p1' => $request->boolean('is_life_safety_p1'),
            'status' => FindingStatus::OPEN,
        ]);

        if ($request->hasFile('evidence_photo')) {
            $finding->addMedia($request->file('evidence_photo'))
                ->toMediaCollection('finding_evidence', 'private');
        }

        return redirect()
            ->route('findings.show', $finding)
            ->with('success', "Temuan '{$finding->title}' berhasil dicatat (Skor Risiko: {$finding->risk_score}).");
    }

    public function show(Finding $finding): View
    {
        $this->authorize('view', $finding);
        $finding->load(['building', 'inspection', 'room', 'sanitationUnit', 'assetComponent', 'workOrder', 'media']);

        return view('findings.show', compact('finding'));
    }

    public function updateStatus(Request $request, Finding $finding): RedirectResponse
    {
        $this->authorize('update', $finding);

        $data = $request->validate([
            'status' => ['required', Rule::enum(FindingStatus::class)],
        ]);

        $newStatus = FindingStatus::from($data['status']);

        $finding->update([
            'status' => $newStatus,
            'resolved_at' => $newStatus === FindingStatus::RESOLVED ? now() : null,
        ]);

        return back()->with('success', 'Status temuan diperbarui.');
    }

    public function createWorkOrder(Request $request, Finding $finding): RedirectResponse
    {
        $this->authorize('create', WorkOrder::class);

        if ($finding->workOrder) {
            return redirect()
                ->route('work-orders.show', $finding->workOrder)
                ->with('info', 'Work Order untuk temuan ini sudah ada.');
        }

        $wo = DB::transaction(function () use ($request, $finding): WorkOrder {
            $priority = $finding->suggestedPriority();
            $dueDate = WorkOrderStateMachine::defaultDueDateForPriority($priority);

            $wo = WorkOrder::query()->create([
                'wo_number' => 'WO-'.now()->format('Y').'-'.str_pad((string) (WorkOrder::query()->max('id') + 1), 4, '0', STR_PAD_LEFT),
                'finding_id' => $finding->id,
                'building_id' => $finding->building_id,
                'requested_by' => $request->user()->id,
                'priority' => $priority,
                'due_date' => $dueDate->toDateString(),
                'estimated_cost_rp' => $finding->estimated_cost_rp,
                'status' => WorkOrderStatus::OPEN,
            ]);

            MaintenanceLog::query()->create([
                'work_order_id' => $wo->id,
                'actor_id' => $request->user()->id,
                'from_status' => null,
                'to_status' => WorkOrderStatus::OPEN->value,
                'note' => "Work Order dibuat dari temuan #{$finding->id}: {$finding->title}",
                'logged_at' => now(),
            ]);

            return $wo;
        });

        return redirect()
            ->route('work-orders.show', $wo)
            ->with('success', "Work Order {$wo->wo_number} berhasil dibuat (Prioritas: {$wo->priority->label()}).");
    }
}
