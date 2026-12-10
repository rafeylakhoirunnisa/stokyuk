
@extends('layouts.app')

@section('title', 'Edit Barang')
@section('page-title', 'Edit Barang')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Edit Barang ✏️</h3>
    <p class="text-muted">
        Perbarui informasi dan persediaan barang kamu.
    </p>
</div>

<div class="content-card" style="max-width: 750px;">

    <h5 class="fw-bold mb-4">
        <i class="bi bi-pencil-square me-2"></i>
        Formulir Edit Barang
    </h5>

    <form action="{{ route('stok_barang.update', $barang->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-bold">Nama Barang</label>

            <input type="text"
                   name="nama_barang"
                   class="form-control"
                   value="{{ old('nama_barang', $barang->nama_barang) }}"
                   required>
        </div>
        <div class="mb-3">
    <label class="form-label fw-bold">
        Kategori Barang
    </label>

    <select name="kategori_id" class="form-select" required>
        <option value="">-- Pilih Kategori --</option>

        @foreach($kategori as $item)
            <option value="{{ $item->id }}"
                {{ old('kategori_id', $barang->kategori_id) == $item->id ? 'selected' : '' }}>
                {{ $item->nama_kategori }}
            </option>
        @endforeach
    </select>

    @error('kategori_id')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

        <div class="mb-3">
            <label class="form-label fw-bold">Jumlah Stok</label>

            <input type="number"
                   name="jumlah"
                   class="form-control"
                   value="{{ old('jumlah', $barang->jumlah) }}"
                   min="0"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Harga Barang</label>

            <div class="input-group">
                <span class="input-group-text">Rp</span>

                <input type="number"
                       name="harga"
                       class="form-control"
                       value="{{ old('harga', $barang->harga) }}"
                       min="0"
                       required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Tanggal Masuk</label>

            <input type="date"
                   name="tanggal_masuk"
                   class="form-control"
                   value="{{ old('tanggal_masuk', $barang->tanggal_masuk) }}">
        </div>

        <div class="d-flex gap-2">

            <button type="submit" class="btn btn-matcha">
                <i class="bi bi-save me-1"></i>
                Simpan Perubahan
            </button>

            <a href="{{ route('stok_barang.index') }}"
               class="btn btn-outline-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection
