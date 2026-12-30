<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standards_config', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name');
            $table->unsignedInteger('toilet_ratio_male')->default(40);
            $table->unsignedInteger('toilet_ratio_female')->default(25);
            $table->unsignedInteger('water_min_lpd')->default(100);
            $table->unsignedInteger('water_ideal_lpd')->default(120);
            $table->unsignedInteger('water_max_lpd')->default(150);
            $table->unsignedInteger('waste_min_lpd')->default(80);
            $table->unsignedInteger('waste_max_lpd')->default(120);
            $table->decimal('min_ventilation_pct', 5, 2)->default(10.00);
            $table->decimal('temp_min_c', 5, 2)->default(18.00);
            $table->decimal('temp_max_c', 5, 2)->default(30.00);
            $table->decimal('rh_min_pct', 5, 2)->default(40.00);
            $table->decimal('rh_max_pct', 5, 2)->default(60.00);
            $table->decimal('fci_good_max', 5, 2)->default(5.00);
            $table->decimal('fci_fair_max', 5, 2)->default(10.00);
            $table->decimal('fci_poor_max', 5, 2)->default(30.00);
            $table->json('risk_weights_json');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standards_config');
    }
};
