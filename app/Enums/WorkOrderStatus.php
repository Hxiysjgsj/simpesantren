<?php

declare(strict_types=1);

namespace App\Enums;

enum WorkOrderStatus: string
{
    case OPEN = 'open';
    case APPROVED = 'approved';
    case ASSIGNED = 'assigned';
    case IN_PROGRESS = 'in_progress';
    case PENDING_VERIFICATION = 'pending_verification';
    case CLOSED = 'closed';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::OPEN => 'Open',
            self::APPROVED => 'Approved',
            self::ASSIGNED => 'Assigned',
            self::IN_PROGRESS => 'In Progress',
            self::PENDING_VERIFICATION => 'Pending Verification',
            self::CLOSED => 'Closed',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::OPEN => 'bg-secondary',
            self::APPROVED => 'bg-primary',
            self::ASSIGNED => 'bg-info text-dark',
            self::IN_PROGRESS => 'bg-warning text-dark',
            self::PENDING_VERIFICATION => 'bg-purple text-white',
            self::CLOSED => 'bg-success',
            self::CANCELLED => 'bg-dark',
        };
    }
}
