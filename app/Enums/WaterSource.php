<?php

declare(strict_types=1);

namespace App\Enums;

enum WaterSource: string
{
    case PDAM = 'pdam';
    case SUMUR_BOR = 'sumur_bor';
    case MATA_AIR = 'mata_air';
    case TADAH_HUJAN = 'tadah_hujan';
    case CAMPURAN = 'campuran';

    public function label(): string
    {
        return match ($this) {
            self::PDAM => 'PDAM',
            self::SUMUR_BOR => 'Sumur Bor',
            self::MATA_AIR => 'Mata Air',
            self::TADAH_HUJAN => 'Tadah Hujan',
            self::CAMPURAN => 'Campuran',
        };
    }
}
