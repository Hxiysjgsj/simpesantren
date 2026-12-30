<?php

declare(strict_types=1);

namespace App\Enums;

enum AssetCategory: string
{
    case STRUKTUR = 'struktur';
    case ATAP = 'atap';
    case DINDING = 'dinding';
    case LISTRIK = 'listrik';
    case PLAMBING = 'plambing';
    case PROTEKSI_KEBAKARAN = 'proteksi_kebakaran';
    case EVAKUASI = 'evakuasi';
    case MEP = 'mep';

    public function label(): string
    {
        return match ($this) {
            self::STRUKTUR => 'Struktur',
            self::ATAP => 'Atap',
            self::DINDING => 'Dinding',
            self::LISTRIK => 'Listrik',
            self::PLAMBING => 'Plambing',
            self::PROTEKSI_KEBAKARAN => 'Proteksi Kebakaran',
            self::EVAKUASI => 'Jalur Evakuasi',
            self::MEP => 'MEP (Mekanikal, Elektrikal, Plambing)',
        };
    }
}
