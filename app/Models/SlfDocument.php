<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SlfDocType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class SlfDocument extends Model
{
    use LogsActivity;

    protected $fillable = [
        'building_id',
        'doc_type',
        'doc_number',
        'issued_date',
        'expiry_date',
        'reminder_status',
        'verified_by',
        'file_path',
    ];

    protected function casts(): array
    {
        return [
            'doc_type' => SlfDocType::class,
            'issued_date' => 'date',
            'expiry_date' => 'date',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['building_id', 'doc_type', 'doc_number', 'expiry_date', 'reminder_status', 'verified_by'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
