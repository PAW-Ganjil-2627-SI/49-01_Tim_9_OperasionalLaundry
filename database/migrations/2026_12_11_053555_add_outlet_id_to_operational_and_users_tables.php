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

        $targets = [
            'mesin_peralatan' => null,
            'data_pelanggan'  => 'id',
            'layanan_tarif'   => null,
        ];

        foreach ($targets as $tableName => $afterColumn) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($afterColumn) {
                    $col = $table->foreignId('outlet_id')
                        ->nullable();

                    if ($afterColumn && Schema::hasColumn($table->getTable(), $afterColumn)) {
                        $col->after($afterColumn);
                    }

                    $col->constrained('outlet')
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

        foreach (['mesin_peralatan', 'data_pelanggan', 'layanan_tarif'] as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropConstrainedForeignId('outlet_id');
                });
            }
        }
    }
};