<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Reservasi Ruang Kampus')</title>
</head>
<body>
<header>
    <h1>Reservasi Ruang Kampus</h1>
    @auth
        <nav aria-label="Navigasi utama">
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <a href="{{ route('permintaan.index') }}">Daftar Permintaan</a>
            @can('create', App\Models\Permintaan::class)
                <a href="{{ route('permintaan.create') }}">Buat Permintaan</a>
            @endcan
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </nav>
    @endauth
</header>
<main>
    @if (session('sukses'))
        <p role="status">{{ session('sukses') }}</p>
    @endif

    @yield('konten')
</main>
</body>
</html>
