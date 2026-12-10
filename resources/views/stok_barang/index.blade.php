
@extends('layouts.app')

@section('title', 'Data Barang')
@section('page-title', 'Data Barang')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data Stok Barang 🌿</h3>
        <p class="text-muted mb-0">
            Kelola semua persediaan barang toko kamu.
        </p>
    </div>

    <a href="{{ route('stok_barang.create') }}"
       class="btn btn-matcha">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Barang
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}

        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Kartu Informasi -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Jenis Barang</p>
                    <h3 class="fw-bold mb-0">
                        {{ $barang->count() }}
                    </h3>
                </div>

                <div class="rounded-3 p-3"
                     style="background:#DCE8D5;color:#514B40;">
                    <i class="bi bi-box-seam fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Stok Barang</p>
                    <h3 class="fw-bold mb-0">
                        {{ $barang->sum('jumlah') }}
                    </h3>
                </div>

                <div class="rounded-3 p-3"
                     style="background:#E8EEDB;color:#607A50;">
                    <i class="bi bi-layers fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Nilai Stok</p>
                    <h3 class="fw-bold mb-0" style="font-size:22px;">
                        Rp {{ number_format($barang->sum(function($b) {
                            return $b->jumlah * $b->harga;
                        }), 0, ',', '.') }}
                    </h3>
                </div>

                <div class="rounded-3 p-3"
                     style="background:#FFF0D4;color:#A17B39;">
                    <i class="bi bi-wallet2 fs-3"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Pencarian dan Filter -->
<div class="content-card mb-4">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-search me-2"></i>
        Cari dan Filter Barang
    </h5>

    <form action="{{ route('stok_barang.index') }}" method="GET">

        <div class="row g-3">

            <div class="col-md-5">
                <label class="form-label fw-semibold">
                    Nama Barang
                </label>

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama barang..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">
                    Kategori Barang
                </label>

                <select name="kategori_id" class="form-select">
                    <option value="">Semua Kategori</option>

                    @foreach($kategori as $item)
                        <option value="{{ $item->id }}"
                            {{ request('kategori_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kategori }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end gap-2">

                <button type="submit" class="btn btn-matcha">
                    <i class="bi bi-search me-1"></i>
                    Cari
                </button>

                <a href="{{ route('stok_barang.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>

            </div>

        </div>

    </form>

</div>

<!-- Tabel Barang -->
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Daftar Barang</h5>

        <span class="badge rounded-pill"
              style="background:#DCE8D5;color:#34452D;">
            {{ $barang->count() }} Data
        </span>
    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead style="background:#F4F7EF;">
                <tr>
                    <th>ID</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Tanggal Masuk</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($barang as $b)

                <tr>
                    <td>{{ $b->id }}</td>

                    <td class="fw-bold">
                        {{ $b->nama_barang }}
                    </td>

                    <td>
                        <span class="badge rounded-pill"
                              style="background:#DCE8D5;color:#34452D;">
                            {{ $b->kategori->nama_kategori ?? '-' }}
                        </span>
                    </td>

                    <td>
                        <span class="badge rounded-pill"
                              style="background:#E8EEDB;color:#526B43;">
                            {{ $b->jumlah }} pcs
                        </span>
                    </td>

                    <td>
                        Rp {{ number_format($b->harga, 0, ',', '.') }}
                    </td>

                    <td>{{ $b->tanggal_masuk ?? '-' }}</td>

                    <td class="text-center">

                        <a href="{{ route('stok_barang.edit', $b->id) }}"
                           class="btn btn-sm btn-outline-success">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>

                        <form action="{{ route('stok_barang.destroy', $b->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Yakin ingin menghapus barang ini?')">

                                <i class="bi bi-trash"></i> Hapus

                            </button>

                        </form>

                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="bi bi-box-seam fs-1 text-muted"></i>
                        <p class="text-muted mt-2 mb-0">
                            Barang tidak ditemukan.
                        </p>
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
