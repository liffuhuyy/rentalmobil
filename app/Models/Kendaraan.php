<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $table = 'kendaraan';

    protected $fillable = [
        'merek',
        'nama_kendaraan',
        'id_kategori',
        'status',
        'foto',
        'deskripsi'
    ];

    // Relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function harga()
    {
        return $this->hasOne(Harga::class, 'id_kendaraan');
    }
}
