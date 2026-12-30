<?php

declare(strict_types=1);

namespace App\Enums;

enum RiskLevel: string
{
    case GOOD = 'good';
    case FAIR = 'fair';
    case POOR = 'poor';
    case CRITICAL = 'critical';

    public function label(): string
    {
        return match ($this) {
            self::GOOD => 'Baik (Good)',
            self::FAIR => 'Cukup (Fair)',
            self::POOR => 'Buruk (Poor)',
            self::CRITICAL => 'Kritis (Critical)',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::GOOD => 'bg-success',
            self::FAIR => 'bg-info text-dark',
            self::POOR => 'bg-warning text-dark',
            self::CRITICAL => 'bg-danger',
        };
    }
}
