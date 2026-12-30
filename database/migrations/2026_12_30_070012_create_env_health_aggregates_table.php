<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('env_health_aggregates', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('building_id')->constrained('buildings')->cascadeOnDelete();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->date('period_start');
            $table->date('period_end');
            $table->decimal('avg_temp_c', 5, 2);
            $table->decimal('avg_rh_pct', 5, 2);
            $table->unsignedInteger('scabies_case_count_30d')->default(0);
            $table->unsignedInteger('skin_complaint_count_30d')->default(0);
            $table->foreignId('submitted_by')->constrained('users');
            $table->timestamps();

            $table->index(['building_id', 'period_end']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('env_health_aggregates');
    }
};
