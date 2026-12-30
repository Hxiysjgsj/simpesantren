<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BuildingDimension;
use App\Enums\FindingStatus;
use App\Enums\WorkOrderPriority;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Finding extends Model implements HasMedia
{
    use InteractsWithMedia, LogsActivity;

    protected $fillable = [
        'inspection_id',
        'building_id',
        'room_id',
        'sanitation_unit_id',
        'asset_component_id',
        'dimension',
        'title',
        'description',
        'likelihood',
        'impact',
        'risk_score',
        'is_life_safety_p1',
        'estimated_cost_rp',
        'status',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'dimension' => BuildingDimension::class,
            'status' => FindingStatus::class,
            'likelihood' => 'integer',
            'impact' => 'integer',
            'risk_score' => 'integer',
            'is_life_safety_p1' => 'boolean',
            'estimated_cost_rp' => 'integer',
            'resolved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $finding): void {
            $finding->risk_score = max(1, min(25, $finding->likelihood * $finding->impact));
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('finding_evidence')->useDisk('private');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'is_life_safety_p1', 'estimated_cost_rp', 'likelihood', 'impact'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(Inspection::class);
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function sanitationUnit(): BelongsTo
    {
        return $this->belongsTo(SanitationUnit::class);
    }

    public function assetComponent(): BelongsTo
    {
        return $this->belongsTo(AssetComponent::class);
    }

    public function workOrder(): HasOne
    {
        return $this->hasOne(WorkOrder::class);
    }

    public function suggestedPriority(): WorkOrderPriority
    {
        if ($this->is_life_safety_p1 || $this->risk_score >= 16) {
            return WorkOrderPriority::CRITICAL_P1;
        }
        if ($this->risk_score >= 10) {
            return WorkOrderPriority::HIGH;
        }
        if ($this->risk_score >= 5) {
            return WorkOrderPriority::MEDIUM;
        }

        return WorkOrderPriority::LOW;
    }
}
