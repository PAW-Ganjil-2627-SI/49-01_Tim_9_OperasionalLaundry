<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesin_peralatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')
                ->constrained('kategori_mesin')
                ->cascadeOnDelete();
            $table->string('kode', 100);
            $table->string('merek', 100);
            $table->integer('kapasitas');
            $table->enum('status', ['Ready', 'Sedang Digunakan', 'Maintenance'])->default('Ready');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesin_peralatan');
    }
};