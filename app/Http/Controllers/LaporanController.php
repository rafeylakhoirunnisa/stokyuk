<?php

namespace App\Http\Controllers;

use App\Models\StokBarang;
use App\Models\Kategori;

class LaporanController extends Controller
{
    public function index()
    {
        $barang = StokBarang::with('kategori')->get();

        $totalJenisBarang = $barang->count();

        $totalStok = $barang->sum('jumlah');

        $totalNilaiStok = $barang->sum(function ($item) {
            return $item->jumlah * $item->harga;
        });

        $totalKategori = Kategori::count();

        return view('laporan.index', compact(
            'barang',
            'totalJenisBarang',
            'totalStok',
            'totalNilaiStok',
            'totalKategori'
        ));
    }
}
