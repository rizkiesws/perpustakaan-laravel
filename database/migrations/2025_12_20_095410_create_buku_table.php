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
    Schema::create('buku', function (Blueprint $table) {
        $table->id(); // Ini otomatis jadi Primary Key (id)
        $table->string('judul');
        $table->string('pengarang');
        $table->string('penerbit')->nullable(); // nullable artinya boleh kosong
        $table->integer('tahun_terbit')->nullable();
        $table->integer('stok');
        $table->timestamps(); // Otomatis buat kolom created_at & updated_at
    });
}
};
