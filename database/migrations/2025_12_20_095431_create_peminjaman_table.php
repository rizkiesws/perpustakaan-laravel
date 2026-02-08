<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('peminjaman', function (Blueprint $table) {
        $table->id();
        // Relasi ke tabel anggota (id_anggota)
        $table->foreignId('id_anggota')->constrained('anggota')->onDelete('cascade');
        // Relasi ke tabel buku (id_buku)
        $table->foreignId('id_buku')->constrained('buku')->onDelete('cascade');
        
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali');
        $table->timestamps();
    });
}
};
