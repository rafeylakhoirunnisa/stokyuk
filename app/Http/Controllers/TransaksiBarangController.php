<?php
namespace App\Http\Controllers;

use App\Models\TransaksiBarang;
use App\Models\StokBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiBarangController extends Controller
{
    public function index()
    {
        $transaksi = TransaksiBarang::with('stokBarang')
            ->latest()
            ->get();

        return view('transaksi.index', compact('transaksi'));
    }
    public function laporan()
{
    $transaksi = TransaksiBarang::with('stokBarang')
        ->latest()
        ->get();

    $totalBarangMasuk = TransaksiBarang::where('jenis_transaksi', 'masuk')
        ->sum('jumlah');

    $totalBarangKeluar = TransaksiBarang::where('jenis_transaksi', 'keluar')
        ->sum('jumlah');

    return view('transaksi.laporan', compact(
        'transaksi',
        'totalBarangMasuk',
        'totalBarangKeluar'
    ));
}
    public function create()
    {
        $barang = StokBarang::all();

        return view('transaksi.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'stok_barang_id' => 'required|exists:stok_barang,id',
            'jenis_transaksi' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'tanggal_transaksi' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $pesan = '';

        DB::transaction(function () use ($data, &$pesan) {
            $barang = StokBarang::whereKey($data['stok_barang_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($data['jenis_transaksi'] === 'masuk') {
                $barang->increment('jumlah', $data['jumlah']);
                $pesan = 'Transaksi barang masuk berhasil disimpan!';
            } else {
               if ($barang->jumlah < $data['jumlah']) {
    throw \Illuminate\Validation\ValidationException::withMessages([
        'jumlah' => 'Stok barang tidak mencukupi!',
    ]);
}

                $barang->decrement('jumlah', $data['jumlah']);
                $pesan = 'Transaksi barang keluar berhasil disimpan!';
            }

            TransaksiBarang::create($data);
        });

        return redirect()->route('transaksi.index')
            ->with('success', $pesan);
    }
}
