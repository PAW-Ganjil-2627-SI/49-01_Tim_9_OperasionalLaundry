<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    use HasFactory;

    protected $table = 'outlet';

    protected $fillable = [
        'user_id',
        'cabang',
        'alamat',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function staff()
    {
        return $this->hasMany(User::class, 'outlet_id');
    }

    public function mesinPeralatan()
    {
        return $this->hasMany(MesinPeralatan::class, 'outlet_id');
    }

    public function dataPelanggan()
    {
        return $this->hasMany(DataPelanggan::class, 'outlet_id');
    }

    public function layananTarif()
    {
        return $this->hasMany(LayananTarif::class, 'outlet_id');
    }
}