<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $guarded = [];

    // Relasi ke Model Anggota
    // (Peminjaman "milik" Anggota)
    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota');
    }

    // Relasi ke Model Buku
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku');
    }
}