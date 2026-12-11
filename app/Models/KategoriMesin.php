<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriMesin extends Model
{
    use HasFactory;

    protected $table = 'kategori_mesin';

    protected $fillable = ['nama_kategori'];

    public function mesin()
    {
        return $this->hasMany(MesinPeralatan::class, 'kategori_id');
    }
}