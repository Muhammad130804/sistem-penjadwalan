<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tahun_ajar', function (Blueprint $table) {
            $table->id();
            $table->string('tahun', 20); // 2024/2025
            $table->enum('periode', ['Ganjil', 'Genap']); // Ganjil/Genap
            $table->boolean('is_active')->default(false); // Tahun ajaran aktif
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tahun_ajar');
    }
};
