<?php

declare(strict_types=1);

namespace App\Enums;

enum BuildingDimension: string
{
    case KESELAMATAN = 'keselamatan';
    case KESEHATAN = 'kesehatan';
    case KENYAMANAN = 'kenyamanan';
    case KEMUDAHAN = 'kemudahan';

    public function label(): string
    {
        return match ($this) {
            self::KESELAMATAN => 'Keselamatan',
            self::KESEHATAN => 'Kesehatan',
            self::KENYAMANAN => 'Kenyamanan',
            self::KEMUDAHAN => 'Kemudahan',
        };
    }
}
