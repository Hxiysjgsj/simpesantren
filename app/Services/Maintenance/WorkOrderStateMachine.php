<?php

declare(strict_types=1);

namespace App\Services\Maintenance;

use App\Enums\FindingStatus;
use App\Enums\RoleName;
use App\Enums\WorkOrderPriority;
use App\Enums\WorkOrderStatus;
use App\Models\MaintenanceLog;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class WorkOrderStateMachine
{
    /**
     * Allowed CMMS transitions.
     *
     * @var array<string, list<string>>
     */
    private const TRANSITIONS = [
        WorkOrderStatus::OPEN->value => [
            WorkOrderStatus::APPROVED->value,
            WorkOrderStatus::CANCELLED->value,
        ],
        WorkOrderStatus::APPROVED->value => [
            WorkOrderStatus::ASSIGNED->value,
            WorkOrderStatus::CANCELLED->value,
        ],
        WorkOrderStatus::ASSIGNED->value => [
            WorkOrderStatus::IN_PROGRESS->value,
            WorkOrderStatus::CANCELLED->value,
        ],
        WorkOrderStatus::IN_PROGRESS->value => [
            WorkOrderStatus::PENDING_VERIFICATION->value,
            WorkOrderStatus::CANCELLED->value,
        ],
        WorkOrderStatus::PENDING_VERIFICATION->value => [
            WorkOrderStatus::CLOSED->value,
            WorkOrderStatus::IN_PROGRESS->value,
        ],
        WorkOrderStatus::CLOSED->value => [],
        WorkOrderStatus::CANCELLED->value => [],
    ];

    public function canTransition(WorkOrderStatus $from, WorkOrderStatus $to): bool
    {
        return in_array($to->value, self::TRANSITIONS[$from->value] ?? [], true);
    }

    /**
     * @return list<WorkOrderStatus>
     */
    public function allowedNextStatuses(WorkOrder $workOrder, User $actor): array
    {
        $nextValues = self::TRANSITIONS[$workOrder->status->value] ?? [];
        $allowed = [];

        foreach ($nextValues as $value) {
            $nextEnum = WorkOrderStatus::from($value);
            if ($this->actorCanExecuteTransition($workOrder, $actor, $nextEnum)) {
                $allowed[] = $nextEnum;
            }
        }

        return $allowed;
    }

    public function actorCanExecuteTransition(WorkOrder $workOrder, User $actor, WorkOrderStatus $to): bool
    {
        if ($actor->hasRole(RoleName::SUPER_ADMIN->value)) {
            return true;
        }

        return match ($to) {
            WorkOrderStatus::APPROVED => $this->canApprove($workOrder, $actor),
            WorkOrderStatus::ASSIGNED, WorkOrderStatus::CLOSED, WorkOrderStatus::CANCELLED => $actor->hasRole(RoleName::MANAJER_SARPRAS->value),
            WorkOrderStatus::IN_PROGRESS, WorkOrderStatus::PENDING_VERIFICATION => $actor->hasRole(RoleName::TEKNISI->value)
                && (int) $workOrder->assigned_to === (int) $actor->id,
            default => false,
        };
    }

    public function transition(
        WorkOrder $workOrder,
        User $actor,
        WorkOrderStatus $toStatus,
        ?string $note = null,
        ?int $assignedTo = null,
        ?int $actualCostRp = null
    ): WorkOrder {
        $fromStatus = $workOrder->status;

        if (! $this->canTransition($fromStatus, $toStatus)) {
            throw new InvalidArgumentException("Transisi status tidak valid dari {$fromStatus->value} ke {$toStatus->value}.");
        }

        if (! $this->actorCanExecuteTransition($workOrder, $actor, $toStatus)) {
            throw new InvalidArgumentException("Role pengguna tidak berwenang mengubah status ke {$toStatus->value}.");
        }

        return DB::transaction(function () use ($workOrder, $actor, $fromStatus, $toStatus, $note, $assignedTo, $actualCostRp): WorkOrder {
            $updates = ['status' => $toStatus];

            if ($toStatus === WorkOrderStatus::APPROVED) {
                $updates['approved_by'] = $actor->id;
            }

            if ($toStatus === WorkOrderStatus::ASSIGNED) {
                if ($assignedTo === null) {
                    throw new InvalidArgumentException('Teknisi pelaksana wajib dipilih saat menugaskan Work Order.');
                }
                $updates['assigned_to'] = $assignedTo;
            }

            if ($toStatus === WorkOrderStatus::PENDING_VERIFICATION && $actualCostRp !== null) {
                $updates['actual_cost_rp'] = $actualCostRp;
            }

            if ($toStatus === WorkOrderStatus::CLOSED) {
                $updates['completed_at'] = now();
                if ($actualCostRp !== null) {
                    $updates['actual_cost_rp'] = $actualCostRp;
                }
            }

            $workOrder->update($updates);

            if ($workOrder->finding) {
                if ($toStatus === WorkOrderStatus::CLOSED) {
                    $workOrder->finding->update([
                        'status' => FindingStatus::RESOLVED,
                        'resolved_at' => now(),
                    ]);
                } elseif (in_array($toStatus, [WorkOrderStatus::APPROVED, WorkOrderStatus::ASSIGNED, WorkOrderStatus::IN_PROGRESS, WorkOrderStatus::PENDING_VERIFICATION], true)) {
                    $workOrder->finding->update([
                        'status' => FindingStatus::IN_PROGRESS,
                    ]);
                }
            }

            MaintenanceLog::query()->create([
                'work_order_id' => $workOrder->id,
                'actor_id' => $actor->id,
                'from_status' => $fromStatus->value,
                'to_status' => $toStatus->value,
                'note' => $note ?: "Status berubah ke {$toStatus->label()}",
                'logged_at' => now(),
            ]);

            return $workOrder->fresh(['logs.actor', 'finding', 'building', 'assignee']);
        });
    }

    public static function defaultDueDateForPriority(WorkOrderPriority $priority): Carbon
    {
        return match ($priority) {
            WorkOrderPriority::CRITICAL_P1 => now()->addDay(),
            WorkOrderPriority::HIGH => now()->addDays(7),
            WorkOrderPriority::MEDIUM => now()->addDays(30),
            WorkOrderPriority::LOW => now()->addDays(60),
        };
    }

    private function canApprove(WorkOrder $workOrder, User $actor): bool
    {
        if (in_array($workOrder->priority, [WorkOrderPriority::HIGH, WorkOrderPriority::CRITICAL_P1], true)) {
            return $actor->hasRole(RoleName::PIMPINAN->value);
        }

        return $actor->hasAnyRole([RoleName::PIMPINAN->value, RoleName::MANAJER_SARPRAS->value]);
    }
}
