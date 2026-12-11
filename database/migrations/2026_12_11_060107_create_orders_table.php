<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('outlet_id')->constrained('outlet')->cascadeOnDelete();
            $table->string('layanan_nama');
            $table->decimal('berat_kg', 8, 2)->default(1);
            $table->unsignedInteger('total_harga')->default(0);
            $table->string('status')->default('menunggu'); // menunggu, diproses, selesai, diambil
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order');
    }
};