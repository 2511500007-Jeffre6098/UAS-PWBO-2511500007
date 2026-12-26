@extends('layouts.app')
@section('title', 'Daftar Buku')
@section('content')
<h3>{{ $judul }}</h3>
<table border="1" cellpadding="8" cellspacing="0">
    <thead>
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
        @foreach ($buku as $b)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $b['kode_buku'] }}</td>
            <td>{{ $b['judul'] }}</td>
            <td>{{ $b['nama_kategori'] }}</td>
            <td>{{ $b['tahun_terbit'] }}</td>
            <td>{{ $b['stok'] }}</td>
            <td>{{ $b['rak'] }}</td>

            <td>
                <a href="{{ route('buku.show', $b['kode_buku'])
}}">Detail</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection