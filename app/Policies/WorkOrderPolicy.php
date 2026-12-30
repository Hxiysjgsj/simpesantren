<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\RoleName;
use App\Enums\WorkOrderPriority;
use App\Models\User;
use App\Models\WorkOrder;

class WorkOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::PIMPINAN->value,
            RoleName::MANAJER_SARPRAS->value,
            RoleName::TEKNISI->value,
        ]);
    }

    public function view(User $user, WorkOrder $workOrder): bool
    {
        if ($user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::PIMPINAN->value,
            RoleName::MANAJER_SARPRAS->value,
        ])) {
            return true;
        }

        if ($user->hasRole(RoleName::TEKNISI->value)) {
            return (int) $workOrder->assigned_to === (int) $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::MANAJER_SARPRAS->value,
        ]);
    }

    public function approve(User $user, WorkOrder $workOrder): bool
    {
        if ($user->hasRole(RoleName::SUPER_ADMIN->value)) {
            return true;
        }

        if (in_array($workOrder->priority, [WorkOrderPriority::HIGH, WorkOrderPriority::CRITICAL_P1], true)) {
            return $user->hasRole(RoleName::PIMPINAN->value);
        }

        return $user->hasAnyRole([
            RoleName::PIMPINAN->value,
            RoleName::MANAJER_SARPRAS->value,
        ]);
    }

    public function assign(User $user, WorkOrder $workOrder): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::MANAJER_SARPRAS->value,
        ]);
    }

    public function executeWork(User $user, WorkOrder $workOrder): bool
    {
        if ($user->hasRole(RoleName::SUPER_ADMIN->value)) {
            return true;
        }

        return $user->hasRole(RoleName::TEKNISI->value)
            && (int) $workOrder->assigned_to === (int) $user->id;
    }

    public function verifyClose(User $user, WorkOrder $workOrder): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::MANAJER_SARPRAS->value,
        ]);
    }
}
