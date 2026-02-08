@extends('layout')

@section('content')
    <h3>Data Peminjaman</h3>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-success mb-3">[+] Tambah Peminjaman</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman as $key => $row)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $row->anggota->nama }}</td>
                <td>{{ $row->buku->judul }}</td>
                <td>{{ $row->tanggal_pinjam }}</td>
                <td>{{ $row->tanggal_kembali }}</td>
                <td>
                    <a href="{{ route('peminjaman.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('peminjaman.destroy', $row->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Hapus data ini?')" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection