@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')

    <h3>{{ $judul }}</h3>

    <table class="table table-bordered">
         <tr>
            <th>Kategori</th>
            <td>{{ $buku->kategori->nama_kategori }}</td>
        </tr>
        <tr>
            <th width="180">Kode Buku</th>
            <td>{{ $buku->kode_buku }}</td>
        </tr>
        <tr>
            <th>Judul</th>
            <td>{{ $buku->judul }}</td>
        </tr>
        <tr>
            <th>Tahun Terbit</th>
            <td>{{ $buku->tahun_terbit }}</td>
        </tr>
        <tr>
            <th>Stok</th>
            <td>{{ $buku->stok }}</td>
        </tr>
        <tr>
            <th>Rak</th>
            <td>{{ $buku->rak ?? '-' }}</td>
        </tr>
    </table>

    <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>

@endsection