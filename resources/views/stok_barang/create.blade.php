
@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('page-title', 'Tambah Barang')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Tambah Barang 🌿</h3>
    <p class="text-muted">
        Tambahkan produk baru ke dalam persediaan toko.
    </p>
</div>

<div class="content-card" style="max-width: 750px;">

    <h5 class="fw-bold mb-4">
        <i class="bi bi-box-seam me-2"></i>
        Formulir Barang
    </h5>

    <form action="{{ route('stok_barang.store') }}" method="POST">
        @csrf

        {{-- Nama Barang --}}
        <div class="mb-3">
            <label class="form-label fw-bold">
                Nama Barang
            </label>

            <input type="text"
                   name="nama_barang"
                   class="form-control"
                   placeholder="Contoh: Laptop ASUS"
                   value="{{ old('nama_barang') }}"
                   required>

            @error('nama_barang')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Kategori Barang --}}
        <div class="mb-3">
            <label class="form-label fw-bold">
                Kategori Barang
            </label>

            <select name="kategori_id" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach($kategori as $item)
                    <option value="{{ $item->id }}"
                        {{ old('kategori_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_kategori }}
                    </option>
                @endforeach
            </select>

            @error('kategori_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Jumlah Stok --}}
        <div class="mb-3">
            <label class="form-label fw-bold">
                Jumlah Stok
            </label>

            <input type="number"
                   name="jumlah"
                   class="form-control"
                   placeholder="Masukkan jumlah barang"
                   value="{{ old('jumlah') }}"
                   min="0"
                   required>

            @error('jumlah')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Harga Barang --}}
        <div class="mb-3">
            <label class="form-label fw-bold">
                Harga Barang
            </label>

            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number"
                       name="harga"
                       class="form-control"
                       placeholder="Masukkan harga barang"
                       value="{{ old('harga') }}"
                       min="0"
                       required>
            </div>

            @error('harga')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Tanggal Masuk --}}
        <div class="mb-4">
            <label class="form-label fw-bold">
                Tanggal Masuk
            </label>

            <input type="date"
                   name="tanggal_masuk"
                   class="form-control"
                   value="{{ old('tanggal_masuk') }}">

            @error('tanggal_masuk')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-matcha">
                <i class="bi bi-save me-1"></i>
                Simpan Barang
            </button>

            <a href="{{ route('stok_barang.index') }}"
               class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection
