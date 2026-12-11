<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('outlet_id')
                ->nullable()
                ->after('modul')
                ->constrained('outlet')
                ->nullOnDelete();
        });

        foreach (['mesin-peralatan', 'data_pelanggan', 'layanan_tarif'] as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreignId('outlet_id')
                        ->nullable()
                        ->after('id')
                        ->constrained('outlet')
                        ->cascadeOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('outlet_id');
        });

        foreach (['mesin-peralatan', 'data_pelanggan', 'layanan_tarif'] as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropConstrainedForeignId('outlet_id');
                });
            }
        }
    }
};