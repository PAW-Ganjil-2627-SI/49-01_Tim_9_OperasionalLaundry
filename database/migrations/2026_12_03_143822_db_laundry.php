<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $addTimestampIfMissing = function (string $table): void {
            if (!Schema::hasColumn($table, 'created_at')) {
                Schema::table($table, fn (Blueprint $t) => $t->timestamp('created_at')->nullable());
            }
            if (!Schema::hasColumn($table, 'updated_at')) {
                Schema::table($table, fn (Blueprint $t) => $t->timestamp('updated_at')->nullable());
            }
        };

        // 1. Kolom role di tabel users
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', [
                    'owner',
                    'pelanggan',
                    'modul_a',
                    'modul_b',
                    'modul_c',
                    'modul_d',
                ])->default('pelanggan')->after('email');
            });
        }

        // 2. Tabel kategori_mesin & kolom-kolomnya
        if (!Schema::hasTable('kategori_mesin')) {
            Schema::create('kategori_mesin', function (Blueprint $table) {
                $table->id();
                $table->string('nama_kategori', 50);
                $table->timestamps();
            });
        } else {
            if (!Schema::hasColumn('kategori_mesin', 'id')) {
                Schema::table('kategori_mesin', fn (Blueprint $table) => $table->id());
            }
            if (!Schema::hasColumn('kategori_mesin', 'nama_kategori')) {
                Schema::table('kategori_mesin', fn (Blueprint $table) => $table->string('nama_kategori', 50));
            }
            $addTimestampIfMissing('kategori_mesin');
        }

        // 3. Tabel mesin & kolom-kolomnya
        if (!Schema::hasTable('mesin')) {
            Schema::create('mesin', function (Blueprint $table) {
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
        } else {
            if (!Schema::hasColumn('mesin', 'id')) {
                Schema::table('mesin', fn (Blueprint $table) => $table->id());
            }
            if (!Schema::hasColumn('mesin', 'kategori_id')) {
                Schema::table('mesin', function (Blueprint $table) {
                    $table->foreignId('kategori_id')
                        ->nullable()
                        ->constrained('kategori_mesin')
                        ->cascadeOnDelete();
                });
            }
            if (!Schema::hasColumn('mesin', 'kode')) {
                Schema::table('mesin', fn (Blueprint $table) => $table->string('kode', 100));
            }
            if (!Schema::hasColumn('mesin', 'merek')) {
                Schema::table('mesin', fn (Blueprint $table) => $table->string('merek', 100));
            }
            if (!Schema::hasColumn('mesin', 'kapasitas')) {
                Schema::table('mesin', fn (Blueprint $table) => $table->integer('kapasitas'));
            }
            if (!Schema::hasColumn('mesin', 'status')) {
                Schema::table('mesin', fn (Blueprint $table) => $table->enum('status', ['Ready', 'Sedang Digunakan', 'Maintenance'])->default('Ready'));
            }
            $addTimestampIfMissing('mesin');
        }

        // 4. Tabel pelanggan & kolom-kolomnya
        if (!Schema::hasTable('pelanggan')) {
            Schema::create('pelanggan', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100);
                $table->string('no_telp', 20);
                $table->text('alamat')->nullable();
                $table->text('catatan_khusus')->nullable();
                $table->timestamps();
            });
        } else {
            if (!Schema::hasColumn('pelanggan', 'id')) {
                Schema::table('pelanggan', fn (Blueprint $table) => $table->id());
            }
            if (!Schema::hasColumn('pelanggan', 'nama')) {
                Schema::table('pelanggan', fn (Blueprint $table) => $table->string('nama', 100));
            }
            if (!Schema::hasColumn('pelanggan', 'no_telp')) {
                Schema::table('pelanggan', fn (Blueprint $table) => $table->string('no_telp', 20));
            }
            if (!Schema::hasColumn('pelanggan', 'alamat')) {
                Schema::table('pelanggan', fn (Blueprint $table) => $table->text('alamat')->nullable());
            }
            if (!Schema::hasColumn('pelanggan', 'catatan_khusus')) {
                Schema::table('pelanggan', fn (Blueprint $table) => $table->text('catatan_khusus')->nullable());
            }
            $addTimestampIfMissing('pelanggan');
        }

        // 5. Tabel layanan & kolom-kolomnya
        if (!Schema::hasTable('layanan')) {
            Schema::create('layanan', function (Blueprint $table) {
                $table->string('id_layanan', 10)->primary();
                $table->string('kategori', 20)->nullable();
                $table->string('nama_layanan', 50)->nullable();
                $table->integer('harga_reguler')->nullable();
                $table->integer('harga_express')->nullable();
                $table->timestamps();
            });
        } else {
            if (!Schema::hasColumn('layanan', 'id_layanan')) {
                Schema::table('layanan', fn (Blueprint $table) => $table->string('id_layanan', 10)->primary());
            }
            if (!Schema::hasColumn('layanan', 'kategori')) {
                Schema::table('layanan', fn (Blueprint $table) => $table->string('kategori', 20)->nullable());
            }
            if (!Schema::hasColumn('layanan', 'nama_layanan')) {
                Schema::table('layanan', fn (Blueprint $table) => $table->string('nama_layanan', 50)->nullable());
            }
            if (!Schema::hasColumn('layanan', 'harga_reguler')) {
                Schema::table('layanan', fn (Blueprint $table) => $table->integer('harga_reguler')->nullable());
            }
            if (!Schema::hasColumn('layanan', 'harga_express')) {
                Schema::table('layanan', fn (Blueprint $table) => $table->integer('harga_express')->nullable());
            }
            $addTimestampIfMissing('layanan');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
        Schema::dropIfExists('pelanggan');
        Schema::dropIfExists('mesin');
        Schema::dropIfExists('kategori_mesin');

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};