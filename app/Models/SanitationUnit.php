<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\GenderZone;
use App\Enums\SanitationCondition;
use App\Enums\SanitationType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class SanitationUnit extends Model
{
    protected $fillable = [
        'building_id',
        'code',
        'type',
        'gender_zone',
        'is_accessible_disability',
        'has_running_water',
        'has_soap',
        'condition_status',
        'qr_token',
    ];

    protected function casts(): array
    {
        return [
            'type' => SanitationType::class,
            'gender_zone' => GenderZone::class,
            'condition_status' => SanitationCondition::class,
            'is_accessible_disability' => 'boolean',
            'has_running_water' => 'boolean',
            'has_soap' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $unit): void {
            if (empty($unit->qr_token)) {
                $unit->qr_token = (string) Str::uuid();
            }
        });
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }
}
