<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('findings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('inspection_id')->nullable()->constrained('inspections')->nullOnDelete();
            $table->foreignId('building_id')->constrained('buildings')->cascadeOnDelete();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->foreignId('sanitation_unit_id')->nullable()->constrained('sanitation_units')->nullOnDelete();
            $table->foreignId('asset_component_id')->nullable()->constrained('asset_components')->nullOnDelete();
            $table->string('dimension', 30);
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('likelihood')->default(1);
            $table->unsignedTinyInteger('impact')->default(1);
            $table->unsignedTinyInteger('risk_score')->default(1);
            $table->boolean('is_life_safety_p1')->default(false);
            $table->unsignedBigInteger('estimated_cost_rp')->default(0);
            $table->string('status', 30)->default('open');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['building_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('findings');
    }
};
