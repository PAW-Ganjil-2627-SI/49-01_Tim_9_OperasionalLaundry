<?php

namespace Database\Seeders;

use App\Models\KategoriMesin;
use Illuminate\Database\Seeder;

class KategoriMesinSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = ['Mesin Cuci', 'Mesin Pengering', 'Setrika Uap'];

        foreach ($kategori as $nama) {
            KategoriMesin::create(['nama_kategori' => $nama]);
        }
    }
}