<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('public_reports', function (Blueprint $table): void {
            $table->id();
            $table->string('tracking_code', 16)->unique();
            $table->foreignId('building_id')->constrained('buildings')->cascadeOnDelete();
            $table->foreignId('sanitation_unit_id')->nullable()->constrained('sanitation_units')->nullOnDelete();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->string('category', 40);
            $table->text('description');
            $table->string('status', 30)->default('received');
            $table->foreignId('finding_id')->nullable()->constrained('findings')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('public_reports');
    }
};
