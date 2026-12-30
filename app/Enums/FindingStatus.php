<?php

declare(strict_types=1);

namespace App\Enums;

enum FindingStatus: string
{
    case OPEN = 'open';
    case IN_PROGRESS = 'in_progress';
    case RESOLVED = 'resolved';
    case DEFERRED = 'deferred';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::OPEN => 'Terbuka (Open)',
            self::IN_PROGRESS => 'Dalam Penanganan',
            self::RESOLVED => 'Selesai (Resolved)',
            self::DEFERRED => 'Ditunda (Deferred)',
            self::REJECTED => 'Ditolak',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::OPEN => 'bg-danger',
            self::IN_PROGRESS => 'bg-warning text-dark',
            self::RESOLVED => 'bg-success',
            self::DEFERRED => 'bg-secondary',
            self::REJECTED => 'bg-dark',
        };
    }

    public function countsTowardDeferredMaintenance(): bool
    {
        return match ($this) {
            self::OPEN, self::IN_PROGRESS, self::DEFERRED => true,
            default => false,
        };
    }
}
