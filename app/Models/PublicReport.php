<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PublicReportCategory;
use App\Enums\PublicReportStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PublicReport extends Model
{
    protected $fillable = [
        'tracking_code',
        'building_id',
        'sanitation_unit_id',
        'room_id',
        'category',
        'description',
        'status',
        'finding_id',
    ];

    protected function casts(): array
    {
        return [
            'category' => PublicReportCategory::class,
            'status' => PublicReportStatus::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $report): void {
            if (empty($report->tracking_code)) {
                $report->tracking_code = strtoupper(substr((string) Str::ulid(), -10));
            }
        });
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function sanitationUnit(): BelongsTo
    {
        return $this->belongsTo(SanitationUnit::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function finding(): BelongsTo
    {
        return $this->belongsTo(Finding::class);
    }
}
