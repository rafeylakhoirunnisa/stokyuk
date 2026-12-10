
@extends('layouts.app')

@section('title', 'Laporan Transaksi')
@section('page-title', 'Laporan Transaksi')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Laporan Transaksi 📋</h3>
    <p class="text-muted">
        Ringkasan seluruh aktivitas barang masuk dan keluar.
    </p>
</div>

<!-- Ringkasan Transaksi -->
<div class="row g-3 mb-4">

    <div class="col-md-6">
        <div class="content-card h-100">
            <p class="text-muted mb-1">Total Barang Masuk</p>
            <h3 class="fw-bold text-success">
                {{ number_format($totalBarangMasuk) }} pcs
            </h3>
            <i class="bi bi-box-arrow-in-down fs-3"
               style="color:#829B70;"></i>
        </div>
    </div>

    <div class="col-md-6">
        <div class="content-card h-100">
            <p class="text-muted mb-1">Total Barang Keluar</p>
            <h3 class="fw-bold text-danger">
                {{ number_format($totalBarangKeluar) }} pcs
            </h3>
            <i class="bi bi-box-arrow-up fs-3"
               style="color:#C58A45;"></i>
        </div>
    </div>

</div>

<!-- Tabel Laporan -->
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Riwayat Seluruh Transaksi</h5>

        <button onclick="window.print()"
                class="btn btn-matcha">
            <i class="bi bi-printer me-2"></i>
            Cetak Laporan
        </button>
    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead style="background:#F4F7EF;">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jenis Transaksi</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transaksi as $index => $t)

                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td class="fw-semibold">
                            {{ $t->stokBarang->nama_barang ?? '-' }}
                        </td>

                        <td>
                            @if($t->jenis_transaksi == 'masuk')
                                <span class="badge bg-success">
                                    Barang Masuk
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Barang Keluar
                                </span>
                            @endif
                        </td>

                        <td>{{ number_format($t->jumlah) }} pcs</td>

                        <td>
                            {{ $t->tanggal_transaksi->format('d-m-Y') }}
                        </td>

                        <td>{{ $t->keterangan ?? '-' }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6"
                            class="text-center text-muted py-4">
                            Belum ada transaksi barang.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
