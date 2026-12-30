<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Room extends Model
{
    protected $fillable = [
        'building_id',
        'code',
        'name',
        'floor_area_m2',
        'ventilation_area_m2',
        'occupants_count',
        'qr_token',
    ];

    protected function casts(): array
    {
        return [
            'floor_area_m2' => 'float',
            'ventilation_area_m2' => 'float',
            'occupants_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $room): void {
            if (empty($room->qr_token)) {
                $room->qr_token = (string) Str::uuid();
            }
        });
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function assetComponents(): HasMany
    {
        return $this->hasMany(AssetComponent::class);
    }

    public function ventilationPct(): float
    {
        if ($this->floor_area_m2 <= 0) {
            return 0.0;
        }

        return round(($this->ventilation_area_m2 / $this->floor_area_m2) * 100, 2);
    }

    public function areaPerOccupant(): float
    {
        if ($this->occupants_count <= 0) {
            return 0.0;
        }

        return round($this->floor_area_m2 / $this->occupants_count, 2);
    }
}
