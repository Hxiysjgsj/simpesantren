<?php

declare(strict_types=1);

namespace App\Enums;

enum BuildingTypology: string
{
    case SALAFIYAH = 'salafiyah';
    case MODERN = 'modern';
    case TAHFIDZ = 'tahfidz';
    case CAMPURAN = 'campuran';

    public function label(): string
    {
        return match ($this) {
            self::SALAFIYAH => 'Salafiyah',
            self::MODERN => 'Modern',
            self::TAHFIDZ => 'Tahfidz',
            self::CAMPURAN => 'Campuran',
        };
    }
}
