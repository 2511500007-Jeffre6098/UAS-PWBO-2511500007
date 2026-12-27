<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Buku;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $buku = Buku::with('kategori')
            ->when($search, function ($query, $search) {
                $query->where('kode_buku', 'like', "%{$search}%")
                    ->orWhere('judul', 'like', "%{$search}%")
                    ->orWhereHas('kategori', function ($query) use ($search) {
                        $query->where('nama_kategori', 'like', "%{$search}%");
                    });
            })
            ->orderBy('kode_buku')
            ->paginate(10)
            ->withQueryString(); // agar ?search= terbawa saat pindah halaman

        return view('buku.index', [
            'judul' => 'Data Buku',
            'buku' => $buku,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('buku.create', [
            'judul' => 'Tambah Buku',
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request)
    {

        $request->merge([ // Update atau Menambahkan Data ketika method store sedang dijalankan
            'kode_buku' => $request->kode_buku ?: strtoupper( // Kalau sudah punya nilai pakai nilai itu kalau isinya null generate
                Str::random(5) . '-' . // Generate angka atau huruf secara random
                    Str::random(4) . '-' .
                    Str::random(4) . '-' .
                    Str::random(4)
            )
        ]);

        $validated = $request->validate([
            'kode_buku' => 'required|string|max:20|unique:buku,kode_buku',
            'judul' => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategori,id',
            'tahun_terbit' => 'required|integer|digits:4|min:2000|max:2026',
            'stok' => 'required|integer|min:0|max:9999',
            'rak' => 'nullable|string',
        ], [
            'kode_buku.unique' => 'kode sudah terdaftar, gunakan kode lain.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
        ]);

        Buku::create($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function show(Buku $buku)
    {
        $buku->load('kategori');

        return view('buku.show', [
            'judul' => 'Detail Buku',
            'buku' => $buku,
        ]);
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', [
            'judul' => 'Ubah Buku',
            'buku' => $buku->load('kategori'),
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, Buku $buku)
    {

        $validated = $request->validate([
            'kode_buku' => 'required|string|max:20|unique:buku,kode_buku,' . $buku->id,
            'judul' => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategori,id',
            'tahun_terbit' => 'required|integer|digits:4|min:2000|max:2026',
            'stok' => 'required|integer|min:0|max:9999',
            'rak' => 'nullable|string',
        ], [
            'kode_buku.unique' => 'kode sudah terdaftar, gunakan kode lain.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
        ]);

        $buku->update($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $judul = $buku->judul;
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', "Data buku {$judul} berhasil dihapus.");
    }
}
