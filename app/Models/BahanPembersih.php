<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanPembersih extends Model
{
    use HasFactory;

    // Nama tabel database
    protected $table = 'bahan_pembersih';

    // Primary key
    protected $primaryKey = 'id_bahan';

    // Kolom yang boleh diisi
    protected $fillable = [
        'outlet_id',
        'nama_bahan',
        'kategori',
        'merek',
        'stok',
        'satuan',
        'id_supplier',
    ];

    // Mengatur tipe data
    protected $casts = [
        'stok' => 'integer',
    ];

    // Relasi dengan tabel Supplier
    public function supplier()
    {
        return $this->belongsTo(
            Supplier::class,
            'id_supplier',
            'id_supplier'
        );
    }

    // Relasi dengan tabel Outlet
    public function outlet()
    {
        return $this->belongsTo(Outlet::class, 'outlet_id');
    }
}
