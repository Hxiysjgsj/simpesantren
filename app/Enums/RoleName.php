<?php

declare(strict_types=1);

namespace App\Enums;

enum RoleName: string
{
    case SUPER_ADMIN = 'super_admin';
    case PIMPINAN = 'pimpinan';
    case MANAJER_SARPRAS = 'manajer_sarpras';
    case TEKNISI = 'teknisi';
    case PETUGAS_KESLING = 'petugas_kesling';

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::PIMPINAN => 'Pimpinan Pondok',
            self::MANAJER_SARPRAS => 'Manajer Sarpras',
            self::TEKNISI => 'Teknisi Lapangan',
            self::PETUGAS_KESLING => 'Petugas Kesling',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'bg-dark',
            self::PIMPINAN => 'bg-primary',
            self::MANAJER_SARPRAS => 'bg-info text-dark',
            self::TEKNISI => 'bg-warning text-dark',
            self::PETUGAS_KESLING => 'bg-success',
        };
    }
}
