<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class StandardsConfig extends Model
{
    use LogsActivity;

    protected $table = 'standards_config';

    protected $fillable = [
        'code',
        'name',
        'toilet_ratio_male',
        'toilet_ratio_female',
        'water_min_lpd',
        'water_ideal_lpd',
        'water_max_lpd',
        'waste_min_lpd',
        'waste_max_lpd',
        'min_ventilation_pct',
        'temp_min_c',
        'temp_max_c',
        'rh_min_pct',
        'rh_max_pct',
        'fci_good_max',
        'fci_fair_max',
        'fci_poor_max',
        'risk_weights_json',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'toilet_ratio_male' => 'integer',
            'toilet_ratio_female' => 'integer',
            'water_min_lpd' => 'integer',
            'water_ideal_lpd' => 'integer',
            'water_max_lpd' => 'integer',
            'waste_min_lpd' => 'integer',
            'waste_max_lpd' => 'integer',
            'min_ventilation_pct' => 'float',
            'temp_min_c' => 'float',
            'temp_max_c' => 'float',
            'rh_min_pct' => 'float',
            'rh_max_pct' => 'float',
            'fci_good_max' => 'float',
            'fci_fair_max' => 'float',
            'fci_poor_max' => 'float',
            'risk_weights_json' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public static function currentActive(): self
    {
        return self::query()->where('is_active', true)->first()
            ?? self::query()->firstOrFail();
    }

    public static function activateProfile(self $profile): void
    {
        self::query()->where('id', '!=', $profile->id)->update(['is_active' => false]);
        $profile->update(['is_active' => true]);
    }
}
