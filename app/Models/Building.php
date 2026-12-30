<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BuildingTypology;
use App\Enums\GenderZone;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Building extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'typology',
        'gender_zone',
        'floors_count',
        'year_built',
        'crv_amount_rp',
        'total_santri',
        'qr_token',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'typology' => BuildingTypology::class,
            'gender_zone' => GenderZone::class,
            'floors_count' => 'integer',
            'year_built' => 'integer',
            'crv_amount_rp' => 'integer',
            'total_santri' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $building): void {
            if (empty($building->qr_token)) {
                $building->qr_token = (string) Str::uuid();
            }
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['code', 'name', 'typology', 'gender_zone', 'crv_amount_rp', 'total_santri', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function sanitationUnits(): HasMany
    {
        return $this->hasMany(SanitationUnit::class);
    }

    public function assetComponents(): HasMany
    {
        return $this->hasMany(AssetComponent::class);
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(Inspection::class);
    }

    public function findings(): HasMany
    {
        return $this->hasMany(Finding::class);
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function waterUtilities(): HasMany
    {
        return $this->hasMany(WaterUtility::class);
    }

    public function envHealthAggregates(): HasMany
    {
        return $this->hasMany(EnvHealthAggregate::class);
    }

    public function slfDocuments(): HasMany
    {
        return $this->hasMany(SlfDocument::class);
    }

    public function publicReports(): HasMany
    {
        return $this->hasMany(PublicReport::class);
    }
}
