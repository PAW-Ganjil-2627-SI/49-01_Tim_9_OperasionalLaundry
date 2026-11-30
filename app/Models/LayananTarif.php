<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LayananTarif extends Model
{
    use HasFactory;

    // Menghubungkan ke nama tabel di database
    protected $table = 'layanan';

    // Menentukan primary key karena menggunakan string (bukan id angka otomatis)
    protected $primaryKey = 'id_layanan';
    public $incrementing = false;
    protected $keyType = 'string';

    // Kolom yang boleh diisi (mass assignable) sesuai struktur database kita
    protected $fillable = [
        'id_layanan',
        'kategori',
        'nama_layanan',
        'harga_reguler',
        'harga_express',
    ];
}