<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class EnvHealthAggregate extends Model
{
    use LogsActivity;

    protected $fillable = [
        'building_id',
        'room_id',
        'period_start',
        'period_end',
        'avg_temp_c',
        'avg_rh_pct',
        'scabies_case_count_30d',
        'skin_complaint_count_30d',
        'submitted_by',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'avg_temp_c' => 'float',
            'avg_rh_pct' => 'float',
            'scabies_case_count_30d' => 'integer',
            'skin_complaint_count_30d' => 'integer',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['building_id', 'room_id', 'avg_temp_c', 'avg_rh_pct', 'scabies_case_count_30d', 'skin_complaint_count_30d'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
