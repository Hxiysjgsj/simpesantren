<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\RoleName;
use App\Enums\WorkOrderPriority;
use App\Enums\WorkOrderStatus;
use App\Models\Building;
use App\Models\MaintenanceLog;
use App\Models\User;
use App\Models\WorkOrder;
use App\Services\Maintenance\WorkOrderStateMachine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class WorkOrderController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', WorkOrder::class);
        $user = $request->user();

        $query = WorkOrder::query()->with(['building', 'finding', 'assignee', 'requester'])->latest();

        if ($user->hasRole(RoleName::TEKNISI->value)) {
            $query->where('assigned_to', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->string('priority'));
        }

        $workOrders = $query->paginate(15)->withQueryString();
        $buildings = Building::query()->where('is_active', true)->orderBy('code')->get();

        return view('work-orders.index', compact('workOrders', 'buildings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', WorkOrder::class);

        $data = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'priority' => ['required', Rule::enum(WorkOrderPriority::class)],
            'estimated_cost_rp' => ['required', 'integer', 'min:0'],
            'note' => ['required', 'string', 'max:1000'],
        ]);

        $priority = WorkOrderPriority::from($data['priority']);

        $wo = DB::transaction(function () use ($request, $data, $priority): WorkOrder {
            $wo = WorkOrder::query()->create([
                'wo_number' => 'WO-'.now()->format('Y').'-'.str_pad((string) (WorkOrder::query()->max('id') + 1), 4, '0', STR_PAD_LEFT),
                'building_id' => $data['building_id'],
                'requested_by' => $request->user()->id,
                'priority' => $priority,
                'due_date' => WorkOrderStateMachine::defaultDueDateForPriority($priority)->toDateString(),
                'estimated_cost_rp' => $data['estimated_cost_rp'],
                'status' => WorkOrderStatus::OPEN,
            ]);

            MaintenanceLog::query()->create([
                'work_order_id' => $wo->id,
                'actor_id' => $request->user()->id,
                'from_status' => null,
                'to_status' => WorkOrderStatus::OPEN->value,
                'note' => $data['note'],
                'logged_at' => now(),
            ]);

            return $wo;
        });

        return redirect()->route('work-orders.show', $wo)->with('success', "Work Order {$wo->wo_number} dibuat.");
    }

    public function show(Request $request, WorkOrder $workOrder, WorkOrderStateMachine $stateMachine): View
    {
        $this->authorize('view', $workOrder);

        $workOrder->load(['building', 'finding', 'requester', 'approver', 'assignee', 'logs.actor', 'media']);
        $allowedNext = $stateMachine->allowedNextStatuses($workOrder, $request->user());
        $technicians = User::role(RoleName::TEKNISI->value)->where('is_active', true)->orderBy('name')->get();

        return view('work-orders.show', compact('workOrder', 'allowedNext', 'technicians'));
    }

    public function transition(Request $request, WorkOrder $workOrder, WorkOrderStateMachine $stateMachine): RedirectResponse
    {
        $this->authorize('view', $workOrder);

        $data = $request->validate([
            'to_status' => ['required', Rule::enum(WorkOrderStatus::class)],
            'note' => ['nullable', 'string', 'max:2000'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'actual_cost_rp' => ['nullable', 'integer', 'min:0'],
            'repair_proof' => ['nullable', 'image', 'max:4096'],
        ]);

        $toStatus = WorkOrderStatus::from($data['to_status']);

        try {
            $stateMachine->transition(
                $workOrder,
                $request->user(),
                $toStatus,
                $data['note'] ?? null,
                isset($data['assigned_to']) ? (int) $data['assigned_to'] : null,
                isset($data['actual_cost_rp']) ? (int) $data['actual_cost_rp'] : null
            );

            if ($request->hasFile('repair_proof')) {
                $workOrder->addMedia($request->file('repair_proof'))
                    ->toMediaCollection('repair_proof', 'private');
            }
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Status Work Order {$workOrder->wo_number} diperbarui ke {$toStatus->label()}.");
    }
}
