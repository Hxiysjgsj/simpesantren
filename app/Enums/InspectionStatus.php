<?php

declare(strict_types=1);

namespace App\Enums;

enum InspectionStatus: string
{
    case DRAFT = 'draft';
    case SUBMITTED = 'submitted';
    case VERIFIED = 'verified';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::SUBMITTED => 'Diserahkan',
            self::VERIFIED => 'Terverifikasi',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::DRAFT => 'bg-secondary',
            self::SUBMITTED => 'bg-primary',
            self::VERIFIED => 'bg-success',
        };
    }
}
