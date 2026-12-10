<?php

namespace App\Http\Controllers;

use App\Models\StokBarang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class StokBarangController extends Controller
{
   public function index(Request $request)
{
    $query = StokBarang::with('kategori');

    // Pencarian berdasarkan nama barang
    if ($request->filled('search')) {
        $query->where('nama_barang', 'like', '%' . $request->search . '%');
    }

    // Filter berdasarkan kategori
    if ($request->filled('kategori_id')) {
        $query->where('kategori_id', $request->kategori_id);
    }

    $barang = $query->get();
    $kategori = Kategori::all();

    return view('stok_barang.index', compact(
        'barang',
        'kategori'
    ));
}

    public function create()
    {
        $kategori = Kategori::all();

        return view('stok_barang.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_barang' => 'required',
            'jumlah' => 'required|integer',
            'harga' => 'required|numeric',
            'tanggal_masuk' => 'nullable|date',
            'kategori_id' => 'required|exists:kategoris,id',
        ]);

        StokBarang::create($data);

        return redirect()->route('stok_barang.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = StokBarang::findOrFail($id);
        $kategori = Kategori::all();

        return view('stok_barang.edit', compact('barang', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $barang = StokBarang::findOrFail($id);

        $data = $request->validate([
            'nama_barang' => 'required',
            'jumlah' => 'required|integer',
            'harga' => 'required|numeric',
            'tanggal_masuk' => 'nullable|date',
            'kategori_id' => 'required|exists:kategoris,id',
        ]);

        $barang->update($data);

        return redirect()->route('stok_barang.index')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $barang = StokBarang::findOrFail($id);
        $barang->delete();

        return redirect()->route('stok_barang.index')
            ->with('success', 'Barang berhasil dihapus!');
    }
}
