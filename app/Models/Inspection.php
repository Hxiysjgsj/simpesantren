<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\InspectionCycleType;
use App\Enums\InspectionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Inspection extends Model implements HasMedia
{
    use InteractsWithMedia, LogsActivity;

    protected $fillable = [
        'building_id',
        'inspector_id',
        'inspection_date',
        'cycle_type',
        'safety_score',
        'health_score',
        'comfort_score',
        'accessibility_score',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'inspection_date' => 'date',
            'cycle_type' => InspectionCycleType::class,
            'status' => InspectionStatus::class,
            'safety_score' => 'float',
            'health_score' => 'float',
            'comfort_score' => 'float',
            'accessibility_score' => 'float',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('inspection_evidence')->useDisk('private');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['building_id', 'inspection_date', 'cycle_type', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }

    public function findings(): HasMany
    {
        return $this->hasMany(Finding::class);
    }

    public function averageDimensionScore(): float
    {
        return round(($this->safety_score + $this->health_score + $this->comfort_score + $this->accessibility_score) / 4, 2);
    }
}
