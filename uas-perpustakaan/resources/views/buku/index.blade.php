@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')

<h3>{{ $judul }}</h3>

@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row mb-3">
    <div class="col-md-6">
        <form method="GET" action="{{ route('buku.index') }}" class="d-flex" role="search">

            <input type="text" name="search" value="{{ $search }}"
                class="form-control me-2" placeholder="Cari kode buku, kategori, atau judul...">

            <button type="submit" class="btn btn-primary">Cari</button>

            @if ($search)
                <a href="{{ route('buku.index') }}" class="btn btn-secondary ms-2">Reset</a>
            @endif

        </form>
    </div>

    <div class="col-md-6 text-end">
        <a href="{{ route('buku.create') }}" class="btn btn-success">+ Tambah Buku</a>
    </div>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kode Buku</th>
            <th>Judul Buku</th>
            <th>Kategori</th>
            <th>Tahun Terbit</th>
            <th>Stok</th>
            <th>Rak</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($buku as $b)
            <tr>
                <td>{{ $buku->firstItem() + $loop->index }}</td>
                <td>{{ $b['kode_buku'] }}</td>
                <td>{{ $b['judul'] }}</td>
                <td>{{ $b->kategori->nama_kategori }}</td>
                <td>{{ $b['tahun_terbit'] }}</td>
                <td>{{ $b['stok'] }}</td>
                <td>{{ $b['rak'] }}</td>

                <td>
                    <a href="{{ route('buku.show', $b->id) }}" class="btn btn-sm btn-info">Detail</a>
                    <a href="{{ route('buku.edit', $b->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form method="POST" action="{{ route('buku.destroy', $b->id) }}"
                        class="d-inline" onsubmit="return confirm('Hapus {{ $b->judul }}?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="8" class="text-center">
                    {{ $search ? 'Data buku tidak ditemukan.' : 'Belum ada data buku.' }}
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $buku->links('pagination::simple-bootstrap-5') }}

@endsection