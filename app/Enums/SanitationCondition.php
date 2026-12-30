<?php

declare(strict_types=1);

namespace App\Enums;

enum SanitationCondition: string
{
    case ACTIVE = 'active';
    case DEGRADED = 'degraded';
    case BROKEN = 'broken';
    case UNDER_REPAIR = 'under_repair';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Aktif / Layak',
            self::DEGRADED => 'Menurun / Perlu Perhatian',
            self::BROKEN => 'Rusak',
            self::UNDER_REPAIR => 'Dalam Perbaikan',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::ACTIVE => 'bg-success',
            self::DEGRADED => 'bg-warning text-dark',
            self::BROKEN => 'bg-danger',
            self::UNDER_REPAIR => 'bg-info text-dark',
        };
    }
}
