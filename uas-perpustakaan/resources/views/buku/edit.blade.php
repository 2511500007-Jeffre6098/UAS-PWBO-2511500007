@extends('layouts.app')

@section('title', 'Ubah Buku')

@section('content')
<h3>{{ $judul }} — {{ $buku->nim }}</h3>

<form method="POST" action="{{ route('buku.update', $buku->id)}}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Kode Buku</label>
        <input type="text" name="kode_buku" value="{{ old('kode_buku', $buku->kode_buku) }}" class="form-control @error('kode_buku') is-invalid @enderror">
        @error('kode_buku')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}" class="form-control @error('judul') is-invalid @enderror">
        @error('judul')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategori as $k)
            <option value="{{ $k->id }}" {{ old('kategori_id', $buku->kategori_id) == $k->id ? 'selected' : '' }}>
                {{ $k->nama_kategori }}
            </option>
            @endforeach
        </select>
        @error('kategori_id')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" value="{{old('tahun_terbit', $buku->tahun_terbit) }}"
                class="form-control @error('tahun_terbit') is-invalid @enderror">
            @error('tahun_terbit')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Jumlah Stok</label>
            <input type="number" name="stok" value="{{ old('stok', $buku->stok) }}"
                class="form-control @error('stok') is-invalid @enderror" min="0" max="9999">
            @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Rak</label>
        <textarea name="rak" class="form-control @error('rak') is-invalid @enderror" rows="3">{{ old('rak', $buku->rak) }}</textarea>
        @error('rak')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Perbarui</button>
    <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection