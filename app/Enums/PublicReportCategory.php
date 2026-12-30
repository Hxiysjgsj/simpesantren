<?php

declare(strict_types=1);

namespace App\Enums;

enum PublicReportCategory: string
{
    case KEBOCORAN = 'kebocoran';
    case TOILET_RUSAK = 'toilet_rusak';
    case AIR_MATI = 'air_mati';
    case LISTRIK = 'listrik';
    case STRUKTUR_BAHAYA = 'struktur_bahaya';
    case KEBERSIHAN = 'kebersihan';

    public function label(): string
    {
        return match ($this) {
            self::KEBOCORAN => 'Kebocoran Atap / Pipa',
            self::TOILET_RUSAK => 'Toilet / Sanitasi Rusak',
            self::AIR_MATI => 'Air Bersih Mati / Keruh',
            self::LISTRIK => 'Gangguan Listrik / Korsleting',
            self::STRUKTUR_BAHAYA => 'Kerusakan Struktur Berbahaya',
            self::KEBERSIHAN => 'Masalah Kebersihan & Kesehatan',
        };
    }
}
