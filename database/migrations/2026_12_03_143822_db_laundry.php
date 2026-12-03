<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->enum('role', ['admin', 'pelanggan'])->default('pelanggan');
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('password_resets')) {
            Schema::create('password_resets', function (Blueprint $table) {
                $table->string('email')->index();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        if (!Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        if (!Schema::hasTable('failed_jobs')) {
            Schema::create('failed_jobs', function (Blueprint $table) {
                $table->id();
                $table->string('uuid')->unique();
                $table->text('connection');
                $table->text('queue');
                $table->longText('payload');
                $table->longText('exception');
                $table->timestamp('failed_at')->useCurrent();
            });
        }

        if (!Schema::hasTable('personal_access_tokens')) {
            Schema::create('personal_access_tokens', function (Blueprint $table) {
                $table->id();
                $table->morphs('tokenable');
                $table->string('name');
                $table->string('token', 64)->unique();
                $table->text('abilities')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('kategori_mesins')) {
            Schema::create('kategori_mesins', function (Blueprint $table) {
                $table->id();
                $table->string('nama_kategori', 50);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('mesins')) {
            Schema::create('mesins', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kategori_id')
                    ->constrained('kategori_mesins')
                    ->cascadeOnDelete();
                $table->string('kode', 100);
                $table->string('merek', 100);
                $table->integer('kapasitas');
                $table->enum('status', ['Ready', 'Sedang Digunakan', 'Maintenance'])->default('Ready');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pelanggan')) {
            Schema::create('pelanggan', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100);
                $table->string('no_telp', 20);
                $table->text('alamat')->nullable();
                $table->text('catatan_khusus')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('layanan')) {
            Schema::create('layanan', function (Blueprint $table) {
                $table->string('id_layanan', 10)->primary();
                $table->string('kategori', 20)->nullable();
                $table->string('nama_layanan', 50)->nullable();
                $table->integer('harga_reguler')->nullable();
                $table->integer('harga_express')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
        Schema::dropIfExists('pelanggan');
        Schema::dropIfExists('mesins');
        Schema::dropIfExists('kategori_mesins');
        Schema::dropIfExists('personal_access_tokens');
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('password_resets');
        Schema::dropIfExists('users');
    }
};