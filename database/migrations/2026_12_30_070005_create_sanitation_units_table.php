<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sanitation_units', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('building_id')->constrained('buildings')->cascadeOnDelete();
            $table->string('code', 40);
            $table->string('type', 30);
            $table->string('gender_zone', 2);
            $table->boolean('is_accessible_disability')->default(false);
            $table->boolean('has_running_water')->default(true);
            $table->boolean('has_soap')->default(true);
            $table->string('condition_status', 30)->default('active');
            $table->uuid('qr_token')->unique();
            $table->timestamps();

            $table->unique(['building_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sanitation_units');
    }
};
