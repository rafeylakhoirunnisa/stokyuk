
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Dashboard 🌿</h3>
    <p class="text-muted">
        Ringkasan informasi persediaan barang toko kamu.
    </p>
</div>

<!-- Kartu Statistik -->
<div class="row g-3">

    <div class="col-md-4 col-lg">
        <div class="content-card h-100">
            <p class="text-muted mb-1">Total Jenis Barang</p>
            <h3 class="fw-bold mb-0">{{ $barang->count() }}</h3>
            <i class="bi bi-box-seam fs-3"
               style="color:#829B70;"></i>
        </div>
    </div>

    <div class="col-md-4 col-lg">
        <div class="content-card h-100">
            <p class="text-muted mb-1">Total Kategori</p>
            <h3 class="fw-bold mb-0">{{ $totalKategori }}</h3>
            <i class="bi bi-tags fs-3"
               style="color:#829B70;"></i>
        </div>
    </div>

    <div class="col-md-4 col-lg">
        <div class="content-card h-100">
            <p class="text-muted mb-1">Total Stok Barang</p>
            <h3 class="fw-bold mb-0">{{ $barang->sum('jumlah') }}</h3>
            <i class="bi bi-layers fs-3"
               style="color:#829B70;"></i>
        </div>
    </div>

    <div class="col-md-6 col-lg">
        <div class="content-card h-100">
            <p class="text-muted mb-1">Nilai Persediaan</p>
            <h5 class="fw-bold mb-0">
                Rp {{ number_format($barang->sum(function ($item) {
                    return $item->jumlah * $item->harga;
                }), 0, ',', '.') }}
            </h5>
            <i class="bi bi-wallet2 fs-3"
               style="color:#A17B39;"></i>
        </div>
    </div>

    <div class="col-md-6 col-lg">
        <div class="content-card h-100">
            <p class="text-muted mb-1">Stok Menipis</p>
            <h3 class="fw-bold mb-0">
                {{ $barang->where('jumlah', '<=', 5)->count() }}
            </h3>
            <i class="bi bi-exclamation-triangle fs-3"
               style="color:#C58A45;"></i>
            <small class="text-muted">Stok 5 atau kurang</small>
        </div>
    </div>

</div>

<!-- Kartu Ringkasan Transaksi -->
<div class="row g-3 mt-1">

    <div class="col-md-6">
        <div class="content-card h-100">
            <p class="text-muted mb-1">Total Barang Masuk</p>
            <h3 class="fw-bold mb-0 text-success">
                {{ number_format($totalBarangMasuk) }} pcs
            </h3>
            <i class="bi bi-box-arrow-in-down fs-3"
               style="color:#829B70;"></i>
        </div>
    </div>

    <div class="col-md-6">
        <div class="content-card h-100">
            <p class="text-muted mb-1">Total Barang Keluar</p>
            <h3 class="fw-bold mb-0 text-danger">
                {{ number_format($totalBarangKeluar) }} pcs
            </h3>
            <i class="bi bi-box-arrow-up fs-3"
               style="color:#C58A45;"></i>
        </div>
    </div>

</div>

<!-- Grafik Stok Berdasarkan Kategori -->
<div class="content-card mt-4">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-bar-chart-line me-2"></i>
        Grafik Stok Berdasarkan Kategori
    </h5>

    @if($stokPerKategori->isNotEmpty())
        <div style="height:320px;">
            <canvas id="stokChart"></canvas>
        </div>
    @else
        <p class="text-muted text-center py-5 mb-0">
            Belum ada data kategori untuk ditampilkan.
        </p>
    @endif

</div>

<!-- Daftar Barang Terbaru -->
<div class="content-card mt-4">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-clock-history me-2"></i>
        Barang Terbaru
    </h5>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead style="background:#F4F7EF;">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Tanggal Masuk</th>
                </tr>
            </thead>

            <tbody>

                @forelse($barang->sortByDesc('created_at')->take(5) as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-bold">
                            {{ $item->nama_barang }}
                        </td>

                        <td>
                            <span class="badge rounded-pill"
                                  style="background:#DCE8D5;color:#34452D;">
                                {{ $item->kategori->nama_kategori ?? '-' }}
                            </span>
                        </td>

                        <td>{{ $item->jumlah }} pcs</td>

                        <td>
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </td>

                        <td>{{ $item->tanggal_masuk ?? '-' }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center py-4">
                            Belum ada data barang.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- Grafik Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@if($stokPerKategori->isNotEmpty())
<script>
    const ctx = document.getElementById('stokChart');

    new Chart(ctx, {
        type: 'bar',

        data: {
            labels: @json($stokPerKategori->keys()->values()),

            datasets: [{
                label: 'Jumlah Stok',
                data: @json($stokPerKategori->values()),
                backgroundColor: '#A9BE9A',
                borderRadius: 8,
                maxBarThickness: 65
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>
@endif

@endsection
