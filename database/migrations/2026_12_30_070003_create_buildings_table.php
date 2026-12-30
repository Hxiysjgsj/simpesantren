<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buildings', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name');
            $table->string('typology', 30);
            $table->string('gender_zone', 2);
            $table->unsignedSmallInteger('floors_count')->default(1);
            $table->unsignedSmallInteger('year_built');
            $table->unsignedBigInteger('crv_amount_rp');
            $table->unsignedInteger('total_santri')->default(0);
            $table->uuid('qr_token')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buildings');
    }
};
