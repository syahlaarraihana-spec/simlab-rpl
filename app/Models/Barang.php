<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{public function peminjamans()
{
    return $this->hasMany(Peminjaman::class);
}
    protected $fillable = [
        'kategori_id', 'kode_barang', 'nama_barang',
        'spesifikasi', 'stok', 'kondisi', 'status',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}