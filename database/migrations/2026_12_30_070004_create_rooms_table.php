<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('building_id')->constrained('buildings')->cascadeOnDelete();
            $table->string('code', 40);
            $table->string('name');
            $table->decimal('floor_area_m2', 8, 2);
            $table->decimal('ventilation_area_m2', 8, 2);
            $table->unsignedInteger('occupants_count')->default(0);
            $table->uuid('qr_token')->unique();
            $table->timestamps();

            $table->unique(['building_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
