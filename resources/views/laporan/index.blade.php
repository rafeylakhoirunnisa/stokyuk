
@extends('layouts.app')

@section('title', 'Laporan Stok Barang')
@section('page-title', 'Laporan Stok Barang')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Laporan Stok Barang 📊</h3>
        <p class="text-muted mb-0">
            Ringkasan seluruh persediaan barang Stockify.
        </p>
    </div>

    <button onclick="window.print()" class="btn btn-matcha">
        <i class="bi bi-printer me-2"></i>
        Cetak Laporan
    </button>
</div>

<!-- Ringkasan -->
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="content-card h-100">
            <p class="text-muted mb-2">Total Jenis Barang</p>
            <h3 class="fw-bold">{{ $totalJenisBarang }}</h3>
            <i class="bi bi-box-seam text-success"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="content-card h-100">
            <p class="text-muted mb-2">Total Kategori</p>
            <h3 class="fw-bold">{{ $totalKategori }}</h3>
            <i class="bi bi-tags text-success"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="content-card h-100">
            <p class="text-muted mb-2">Total Stok Barang</p>
            <h3 class="fw-bold">{{ number_format($totalStok) }}</h3>
            <i class="bi bi-archive text-success"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="content-card h-100">
            <p class="text-muted mb-2">Nilai Persediaan</p>
            <h3 class="fw-bold">
                Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}
            </h3>
            <i class="bi bi-cash-stack text-success"></i>
        </div>
    </div>

</div>

<!-- Tabel Laporan -->
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Daftar Persediaan Barang</h5>

        <span class="text-muted">
            Tanggal: {{ date('d-m-Y') }}
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Jumlah Stok</th>
                    <th>Harga Satuan</th>
                    <th>Total Nilai</th>
                    <th>Tanggal Masuk</th>
                </tr>
            </thead>

            <tbody>
                @forelse($barang as $index => $b)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td class="fw-semibold">
                            {{ $b->nama_barang }}
                        </td>

                        <td>
                            {{ $b->kategori->nama_kategori ?? '-' }}
                        </td>

                        <td>{{ number_format($b->jumlah) }}</td>

                        <td>
                            Rp {{ number_format($b->harga, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($b->jumlah * $b->harga, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $b->tanggal_masuk ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada data barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
