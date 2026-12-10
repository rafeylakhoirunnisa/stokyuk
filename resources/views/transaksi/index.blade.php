
@extends('layouts.app')

@section('title', 'Transaksi Barang')
@section('page-title', 'Barang Masuk/Keluar')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Transaksi Barang 📦</h3>
        <p class="text-muted mb-0">
            Riwayat barang masuk dan barang keluar.
        </p>
    </div>

    <a href="{{ route('transaksi.create') }}" class="btn btn-matcha">
        <i class="bi bi-plus-circle me-2"></i>
        Tambah Transaksi
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="content-card">

    <h5 class="fw-bold mb-3">Riwayat Transaksi</h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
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

                        <td>{{ number_format($t->jumlah) }}</td>

                        <td>
                            {{ $t->tanggal_transaksi->format('d-m-Y') }}
                        </td>

                        <td>{{ $t->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada transaksi barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
