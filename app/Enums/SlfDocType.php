<?php

declare(strict_types=1);

namespace App\Enums;

enum SlfDocType: string
{
    case PBG = 'pbg';
    case SLF = 'slf';
    case AS_BUILT = 'as_built';
    case MEP = 'mep';
    case STRUKTUR = 'struktur';
    case PEMERIKSAAN_BERKALA = 'pemeriksaan_berkala';
    case IMB_LAMA = 'imb_lama';

    public function label(): string
    {
        return match ($this) {
            self::PBG => 'PBG (Persetujuan Bangunan Gedung)',
            self::SLF => 'SLF (Sertifikat Laik Fungsi)',
            self::AS_BUILT => 'As-Built Drawing',
            self::MEP => 'Dokumen MEP',
            self::STRUKTUR => 'Kajian Struktur',
            self::PEMERIKSAAN_BERKALA => 'Laporan Pemeriksaan Berkala',
            self::IMB_LAMA => 'IMB Lama',
        };
    }
}
