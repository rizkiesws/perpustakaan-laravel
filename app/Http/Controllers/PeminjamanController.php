<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;    
use App\Models\Anggota; 
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        // with(['anggota', 'buku']) adalah cara Laravel melakukan JOIN tabel otomatis
        $peminjaman = Peminjaman::with(['anggota', 'buku'])->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        // Ambil data untuk dropdown
        $buku = Buku::all();
        $anggota = Anggota::all();
        
        return view('peminjaman.create', compact('buku', 'anggota'));
    }

    public function store(Request $request)
    {
        // 1. Validasi dulu inputannya
        $request->validate([
            'id_anggota' => 'required',
            'id_buku' => 'required',
            'tanggal_pinjam' => 'required',
            'tanggal_kembali' => 'required',
        ]);

        // 2. Ambil data buku berdasarkan ID yang dipilih
        $buku = Buku::find($request->id_buku);

        // 3. Cek apakah stok bukunya masih ada?
        if ($buku->stok > 0) {
            
            // A. Kurangi stok buku sebanyak 1
            $buku->decrement('stok'); 
            
            // B. Simpan data peminjaman
            Peminjaman::create($request->all());

            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil disimpan & Stok berkurang!');
        
        } else {
            // Kalau stok 0, tolak peminjaman
            return redirect()->back()->with('error', 'Stok buku habis! Tidak bisa dipinjam.');
        }
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::find($id);
        $buku = Buku::all();
        $anggota = Anggota::all();
        
        return view('peminjaman.edit', compact('peminjaman', 'buku', 'anggota'));
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::find($id);
        $peminjaman->update($request->all());
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diupdate');
    }

    public function destroy($id)
    {
        // 1. Cari data peminjaman yang mau dihapus
        $peminjaman = Peminjaman::find($id);

        // 2. Cari buku yang terkait dengan peminjaman ini
        $buku = Buku::find($peminjaman->id_buku);

        // 3. Kembalikan stok bukunya (+1)
        if ($buku) {
            $buku->increment('stok');
        }

        // 4. Hapus data peminjaman
        $peminjaman->delete();
        
        return redirect()->route('peminjaman.index')->with('success', 'Data dihapus & Stok buku dikembalikan');
    }
}