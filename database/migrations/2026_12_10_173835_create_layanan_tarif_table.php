<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_tarif', function (Blueprint $table) {
            $table->string('id_layanan', 10)->primary();
            $table->foreignId('jenis_layanan_id')
                ->constrained('jenis_layanan')
                ->cascadeOnDelete();
            $table->string('nama_layanan', 50)->nullable();
            $table->integer('harga_reguler')->nullable();
            $table->integer('harga_express')->nullable();
            $table->timestamps();
        });
    }
};