
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StokBarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TransaksiBarangController;
use App\Models\StokBarang;
use App\Models\Kategori;
use App\Models\TransaksiBarang;

// Route Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Route yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', function () {

        $barang = StokBarang::with('kategori')->get();

        $totalKategori = Kategori::count();

        $totalBarangMasuk = TransaksiBarang::where('jenis_transaksi', 'masuk')
            ->sum('jumlah');

        $totalBarangKeluar = TransaksiBarang::where('jenis_transaksi', 'keluar')
            ->sum('jumlah');

        $stokPerKategori = $barang
            ->groupBy(function ($item) {
                return $item->kategori->nama_kategori ?? 'Tanpa Kategori';
            })
            ->map(function ($items) {
                return $items->sum('jumlah');
            });

        return view('dashboard', compact(
            'barang',
            'totalKategori',
            'stokPerKategori',
            'totalBarangMasuk',
            'totalBarangKeluar'
        ));

    })->name('dashboard');

    Route::resource('stok_barang', StokBarangController::class);

    Route::resource('kategori', KategoriController::class);

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    // Route Transaksi Barang
    Route::get('/transaksi', [TransaksiBarangController::class, 'index'])
        ->name('transaksi.index');

    Route::get('/laporan-transaksi', [TransaksiBarangController::class, 'laporan'])
        ->name('transaksi.laporan');

    Route::get('/transaksi/create', [TransaksiBarangController::class, 'create'])
        ->name('transaksi.create');

    Route::post('/transaksi', [TransaksiBarangController::class, 'store'])
        ->name('transaksi.store');

});
