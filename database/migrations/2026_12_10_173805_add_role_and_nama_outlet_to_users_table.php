<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', [
                    'founder',
                    'owner',
                    'staff',
                    'customer',
                ])->default('customer')->after('email');
            }

            if (!Schema::hasColumn('users', 'nama_outlet')) {
                $table->string('nama_outlet', 100)->nullable()->after('role');
            }

            if (!Schema::hasColumn('users', 'modul')) {
                $table->enum('modul', [
                    'modul_a',
                    'modul_b',
                    'modul_c',
                ])->nullable()->after('nama_outlet');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = array_filter(['modul', 'nama_outlet', 'role'], fn ($col) => Schema::hasColumn('users', $col));
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
