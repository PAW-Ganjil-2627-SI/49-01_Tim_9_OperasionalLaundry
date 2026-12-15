<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'supplier';
    protected $primaryKey = 'id_supplier';

    protected $fillable = [
        'outlet_id',
        'nama_supplier',
        'alamat',
        'no_telepon',
    ];

    public function outlet()
    {
        return $this->belongsTo(Outlet::class, 'outlet_id');
    }

    public function bahanPembersih()
    {
        return $this->hasMany(BahanPembersih::class, 'id_supplier', 'id_supplier');
    }
}
