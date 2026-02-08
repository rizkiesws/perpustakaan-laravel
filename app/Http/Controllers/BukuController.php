<?php

namespace App\Http\Controllers;

use App\Models\Buku; 
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // 1. Tampilkan semua data buku
    public function index()
    {
        $buku = Buku::all();
        return view('buku.index', compact('buku'));
    }

    // 2. Tampilkan form tambah buku
    public function create()
    {
        return view('buku.create');
    }

    // 3. Proses simpan data buku baru ke database
    public function store(Request $request)
    {
        // Simpan semua data dari form
        Buku::create($request->all());
        
        // Balik ke halaman list buku
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    // 4. Tampilkan form edit buku
    public function edit($id)
    {
        $buku = Buku::find($id);
        return view('buku.edit', compact('buku'));
    }

    // 5. Proses update perubahan data buku
    public function update(Request $request, $id)
    {
        $buku = Buku::find($id);
        $buku->update($request->all());
        
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diupdate');
    }

    // 6. Proses hapus buku
    public function destroy($id)
    {
        $buku = Buku::find($id);
        $buku->delete();
        
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
    }
}