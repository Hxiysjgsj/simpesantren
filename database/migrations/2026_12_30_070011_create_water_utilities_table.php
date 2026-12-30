<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('water_utilities', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('building_id')->constrained('buildings')->cascadeOnDelete();
            $table->date('recorded_date');
            $table->unsignedInteger('tank_capacity_l');
            $table->unsignedInteger('daily_supply_l');
            $table->string('water_source', 30);
            $table->boolean('phys_color_ok')->default(true);
            $table->boolean('phys_odor_ok')->default(true);
            $table->boolean('phys_taste_ok')->default(true);
            $table->decimal('ph_value', 4, 2)->nullable();
            $table->foreignId('recorded_by')->constrained('users');
            $table->timestamps();

            $table->index(['building_id', 'recorded_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('water_utilities');
    }
};
