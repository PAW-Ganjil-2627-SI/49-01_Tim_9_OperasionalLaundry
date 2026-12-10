<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', [
                'founder',
                'owner',
                'staff',
                'customer',
            ])->default('customer')->after('email');

            $table->string('nama_outlet', 100)->nullable()->after('role');

            $table->enum('modul', [
                'modul_a',
                'modul_b',
                'modul_c',
                'modul_d',
            ])->nullable()->after('nama_outlet');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['modul', 'nama_outlet', 'role']);
        });
    }
};