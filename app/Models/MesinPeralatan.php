<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MesinPeralatan extends Model
{
    use HasFactory;

    protected $table = 'mesin_peralatan';

    protected $fillable = [
        'outlet_id',
        'kategori_id',
        'kode',
        'merek',
        'kapasitas',
        'status',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriMesin::class, 'kategori_id');
    }

    public function outlet()
    {
        return $this->belongsTo(Outlet::class, 'outlet_id');
    }
}