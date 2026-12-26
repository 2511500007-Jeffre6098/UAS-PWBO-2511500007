<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Index Perpustakaan')</title>
</head>

<body>
    <header>
        <h2>Index Perpustakaan</h2>
        <nav>
            <a href="{{ route('buku.index') }}">Daftar Buku</a>
        </nav>
    </header>

    <hr>

    <main>
        @yield('content')
    </main>

    <hr>
    <footer>
        <small>&copy; 2026 UAS Pemrograman Web Berorientasi Objek</small>
    </footer>
</body>

</html>