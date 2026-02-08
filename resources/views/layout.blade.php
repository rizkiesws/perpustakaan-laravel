<!DOCTYPE html>
<html>
<head>
    <title>Sistem Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Perpustakaan</a>
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="{{ route('buku.index') }}">Data Buku</a>
                <a class="nav-link" href="{{ route('anggota.index') }}">Data Anggota</a>
                <a class="nav-link" href="{{ route('peminjaman.index') }}">Transaksi Peminjaman</a>
            </div>
            
            <div class="d-flex align-items-center">
                <span class="text-white me-3">Halo, {{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                {{ $message }}
            </div>
        @endif

        @yield('content')
        @if ($message = Session::get('error'))
    <div class="alert alert-danger">
        {{ $message }}
    </div>
        @endif
    </div>

</body>
</html>