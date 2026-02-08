@extends('layout')

@section('content')
    <h3>Edit Peminjaman</h3>
    <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label>Nama Anggota</label>
            <select name="id_anggota" class="form-control">
                @foreach($anggota as $a)
                    <option value="{{ $a->id }}" {{ $peminjaman->id_anggota == $a->id ? 'selected' : '' }}>
                        {{ $a->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Judul Buku</label>
            <select name="id_buku" class="form-control">
                @foreach($buku as $b)
                    <option value="{{ $b->id }}" {{ $peminjaman->id_buku == $b->id ? 'selected' : '' }}>
                        {{ $b->judul }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="{{ $peminjaman->tanggal_pinjam }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" value="{{ $peminjaman->tanggal_kembali }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection