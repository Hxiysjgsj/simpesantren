<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slf_documents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('building_id')->constrained('buildings')->cascadeOnDelete();
            $table->string('doc_type', 40);
            $table->string('doc_number', 100);
            $table->date('issued_date');
            $table->date('expiry_date')->nullable();
            $table->string('reminder_status', 30)->default('ok');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('file_path')->nullable();
            $table->timestamps();

            $table->index(['building_id', 'doc_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slf_documents');
    }
};
