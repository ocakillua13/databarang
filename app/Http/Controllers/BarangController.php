<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;

class BarangController extends Controller
{
    /**
     * Tampilkan daftar barang (dengan fitur pencarian)
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $barangs = Barang::with('kategori')
            ->when($search, function ($query, $search) {
                $query->where('kode_barang', 'like', "%{$search}%")
                      ->orWhere('nama_barang', 'like', "%{$search}%");
            })
            ->orderBy('kode_barang', 'asc')
            ->paginate(10);

        return view('barang.index', compact('barangs', 'search'));
    }

    /**
     * Form tambah barang
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('barang.create', compact('kategoris'));
    }

    /**
     * Simpan data barang baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang'  => 'required|string|max:10|unique:barangs,kode_barang',
            'nama_barang'  => 'required|string|max:100',
            'harga'        => 'required|numeric|min:0',
            'kategori_id'  => 'nullable|exists:kategori_barang,id',
        ]);

        Barang::create([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'harga'       => $request->harga,
            'kategori_id' => $request->kategori_id,
        ]);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Form edit barang
     */
    public function edit($kode_barang)
    {
        $barangs = Barang::findOrFail($kode_barang);
        $kategoris = Kategori::all();

        return view('barang.edit', compact('barangs', 'kategoris'));
    }

    /**
     * Update data barang
     */
    public function update(Request $request, $kode_barang)
    {
        $barangs = Barang::findOrFail($kode_barang);

        $request->validate([
            'nama_barang' => 'required|string|max:100',
            'harga'       => 'required|numeric|min:0',
            'kategori_id' => 'nullable|exists:kategori_barang,id',
        ]);

        $barangs->update([
            'nama_barang' => $request->nama_barang,
            'harga'       => $request->harga,
            'kategori_id' => $request->kategori_id,
        ]);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * Hapus barang
     */
    public function destroy($kode_barang)
    {
        $barangs = Barang::findOrFail($kode_barang);
        $barangs->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus!');
    }
}
