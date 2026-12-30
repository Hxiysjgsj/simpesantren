<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\WaterSource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WaterUtility extends Model
{
    protected $fillable = [
        'building_id',
        'recorded_date',
        'tank_capacity_l',
        'daily_supply_l',
        'water_source',
        'phys_color_ok',
        'phys_odor_ok',
        'phys_taste_ok',
        'ph_value',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'recorded_date' => 'date',
            'tank_capacity_l' => 'integer',
            'daily_supply_l' => 'integer',
            'water_source' => WaterSource::class,
            'phys_color_ok' => 'boolean',
            'phys_odor_ok' => 'boolean',
            'phys_taste_ok' => 'boolean',
            'ph_value' => 'float',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function isPhysicallyCompliant(): bool
    {
        $phOk = $this->ph_value === null || ($this->ph_value >= 6.5 && $this->ph_value <= 8.5);

        return $this->phys_color_ok && $this->phys_odor_ok && $this->phys_taste_ok && $phOk;
    }
}
