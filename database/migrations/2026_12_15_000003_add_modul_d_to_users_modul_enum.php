
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN modul
            ENUM('modul_a', 'modul_b', 'modul_c', 'modul_d')
            NOT NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN modul
            ENUM('modul_a', 'modul_b', 'modul_c')
            NOT NULL
        ");
    }
};
