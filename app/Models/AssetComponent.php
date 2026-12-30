<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AssetCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class AssetComponent extends Model
{
    protected $fillable = [
        'building_id',
        'room_id',
        'category',
        'name',
        'install_year',
        'expected_life_years',
        'qr_token',
    ];

    protected function casts(): array
    {
        return [
            'category' => AssetCategory::class,
            'install_year' => 'integer',
            'expected_life_years' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $asset): void {
            if (empty($asset->qr_token)) {
                $asset->qr_token = (string) Str::uuid();
            }
        });
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function remainingLifeYears(): int
    {
        $endYear = $this->install_year + $this->expected_life_years;

        return $endYear - (int) now()->format('Y');
    }
}
