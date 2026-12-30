<?php

declare(strict_types=1);

namespace App\Enums;

enum SanitationType: string
{
    case TOILET_JONGKOK = 'toilet_jongkok';
    case TOILET_DUDUK = 'toilet_duduk';
    case URINOIR = 'urinoir';
    case KAMAR_MANDI = 'kamar_mandi';
    case TEMPAT_WUDHU = 'tempat_wudhu';
    case WASTAFEL = 'wastafel';

    public function label(): string
    {
        return match ($this) {
            self::TOILET_JONGKOK => 'Toilet Jongkok',
            self::TOILET_DUDUK => 'Toilet Duduk',
            self::URINOIR => 'Urinoir',
            self::KAMAR_MANDI => 'Kamar Mandi',
            self::TEMPAT_WUDHU => 'Tempat Wudhu',
            self::WASTAFEL => 'Wastafel',
        };
    }

    public function isToilet(): bool
    {
        return match ($this) {
            self::TOILET_JONGKOK, self::TOILET_DUDUK => true,
            default => false,
        };
    }
}
