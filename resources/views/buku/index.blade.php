@extends('layout')

@section('content')
    <h3>Data Buku</h3>
    <a href="{{ route('buku.create') }}" class="btn btn-success mb-3">[+] Tambah Buku</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($buku as $key => $row)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $row->judul }}</td>
                <td>{{ $row->pengarang }}</td>
                <td>{{ $row->penerbit }}</td>
                <td>{{ $row->tahun_terbit }}</td>
                <td>{{ $row->stok }}</td>
                <td>
                    <a href="{{ route('buku.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('buku.destroy', $row->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Hapus buku ini?')" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection