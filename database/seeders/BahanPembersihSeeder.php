<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BahanPembersihSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('bahan_pembersih')->insert([
            [
                'nama_bahan' => 'Deterjen',
                'kategori' => 'Pembersih',
                'satuan' => 'Liter',
                'stok' => 50,
                'harga' => 25000,
                'keterangan' => 'Deterjen untuk mencuci',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_bahan' => 'Karbol',
                'kategori' => 'Disinfektan',
                'satuan' => 'Liter',
                'stok' => 30,
                'harga' => 20000,
                'keterangan' => 'Karbol untuk membersihkan lantai',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_bahan' => 'Pembersih Kaca',
                'kategori' => 'Pembersih',
                'satuan' => 'Botol',
                'stok' => 25,
                'harga' => 15000,
                'keterangan' => 'Cairan pembersih kaca',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_bahan' => 'Pemutih',
                'kategori' => 'Pemutih',
                'satuan' => 'Liter',
                'stok' => 20,
                'harga' => 18000,
                'keterangan' => 'Cairan pemutih pakaian',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_bahan' => 'Sabun Cuci Tangan',
                'kategori' => 'Sabun',
                'satuan' => 'Botol',
                'stok' => 40,
                'harga' => 12000,
                'keterangan' => 'Sabun untuk mencuci tangan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
