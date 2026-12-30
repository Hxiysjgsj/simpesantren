<?php

declare(strict_types=1);

namespace App\Enums;

enum WorkOrderPriority: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';
    case CRITICAL_P1 = 'critical_p1';

    public function label(): string
    {
        return match ($this) {
            self::LOW => 'Rendah (Low)',
            self::MEDIUM => 'Sedang (<= 30 Hari)',
            self::HIGH => 'Tinggi (<= 7 Hari)',
            self::CRITICAL_P1 => 'Kritis P1 (<= 24 Jam)',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::LOW => 'bg-secondary',
            self::MEDIUM => 'bg-info text-dark',
            self::HIGH => 'bg-warning text-dark',
            self::CRITICAL_P1 => 'bg-danger',
        };
    }
}
