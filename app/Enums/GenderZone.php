<?php

declare(strict_types=1);

namespace App\Enums;

enum GenderZone: string
{
    case L = 'L';
    case P = 'P';

    public function label(): string
    {
        return match ($this) {
            self::L => 'Putra (L)',
            self::P => 'Putri (P)',
        };
    }
}
