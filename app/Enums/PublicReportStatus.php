<?php

declare(strict_types=1);

namespace App\Enums;

enum PublicReportStatus: string
{
    case RECEIVED = 'received';
    case TRIAGED = 'triaged';
    case CONVERTED_TO_WO = 'converted_to_wo';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::RECEIVED => 'Diterima',
            self::TRIAGED => 'Ditinjau (Triaged)',
            self::CONVERTED_TO_WO => 'Dikonversi ke WO',
            self::REJECTED => 'Ditolak',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::RECEIVED => 'bg-primary',
            self::TRIAGED => 'bg-info text-dark',
            self::CONVERTED_TO_WO => 'bg-success',
            self::REJECTED => 'bg-dark',
        };
    }
}
