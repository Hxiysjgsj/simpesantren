<?php

declare(strict_types=1);

namespace App\Enums;

enum InspectionCycleType: string
{
    case RUTIN_BULANAN = 'rutin_bulanan';
    case SEMESTERAN = 'semesteran';
    case DARURAT = 'darurat';
    case PRA_SLF = 'pra_slf';

    public function label(): string
    {
        return match ($this) {
            self::RUTIN_BULANAN => 'Rutin Bulanan',
            self::SEMESTERAN => 'Semesteran',
            self::DARURAT => 'Darurat',
            self::PRA_SLF => 'Pra-SLF',
        };
    }
}
