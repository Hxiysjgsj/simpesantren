<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspections', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('building_id')->constrained('buildings')->cascadeOnDelete();
            $table->foreignId('inspector_id')->constrained('users');
            $table->date('inspection_date');
            $table->string('cycle_type', 30);
            $table->decimal('safety_score', 5, 2)->default(0);
            $table->decimal('health_score', 5, 2)->default(0);
            $table->decimal('comfort_score', 5, 2)->default(0);
            $table->decimal('accessibility_score', 5, 2)->default(0);
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};
