<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Index Perpustakaan')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('buku.index') }}">
                Daftar Buku
            </a>

            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('buku.index') }}">
                    Data Buku
                </a>

                <a class="nav-link" href="{{ route('buku.create') }}">
                    Tambah Buku
                </a>
            </div>

            @auth
            <div class="navbar-nav ms-auto align-items-center">
                <span class="navbar-text me-3">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    
                </form>
                
            </div>
            @endauth

            @auth
            <div class="navbar-nav ms-auto align-items-center">
                <span class="navbar-text me-3">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Logout
                    </button>
                </form>
            </div>
            @endauth

        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <footer class="container mt-4 mb-4">
        <hr>
        <small class="text-muted">
            &copy; 2026 UAS Pemrograman Web Berorientasi Objek — Laravel 13
        </small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>