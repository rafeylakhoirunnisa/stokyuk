
@extends('layouts.app')

@section('title', 'Tambah Transaksi')
@section('page-title', 'Tambah Transaksi Barang')

@section('content')

<div class="content-card">

    <div class="mb-4">
        <h4 class="fw-bold">Tambah Transaksi 📦</h4>
        <p class="text-muted mb-0">
            Catat barang masuk atau barang keluar.
        </p>
    </div>

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <!-- Pilih Barang -->
        <div class="mb-3">
            <label class="form-label fw-bold">Nama Barang</label>

            <select name="stok_barang_id" class="form-select" required>
                <option value="">-- Pilih Barang --</option>

                @foreach($barang as $item)
                    <option value="{{ $item->id }}"
                        {{ old('stok_barang_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_barang }} (Stok: {{ $item->jumlah }})
                    </option>
                @endforeach
            </select>

            @error('stok_barang_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Jenis Transaksi -->
        <div class="mb-3">
            <label class="form-label fw-bold">Jenis Transaksi</label>

            <select name="jenis_transaksi" class="form-select" required>
                <option value="">-- Pilih Jenis Transaksi --</option>
                <option value="masuk" {{ old('jenis_transaksi') == 'masuk' ? 'selected' : '' }}>
                    Barang Masuk
                </option>
                <option value="keluar" {{ old('jenis_transaksi') == 'keluar' ? 'selected' : '' }}>
                    Barang Keluar
                </option>
            </select>

            @error('jenis_transaksi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Jumlah -->
        <div class="mb-3">
            <label class="form-label fw-bold">Jumlah Barang</label>

            <input type="number"
                   name="jumlah"
                   class="form-control"
                   min="1"
                   value="{{ old('jumlah') }}"
                   placeholder="Masukkan jumlah barang"
                   required>

           
            @error('jumlah')
    <small class="text-danger">{{ $message }}</small>
@enderror
        </div>

        <!-- Tanggal -->
        <div class="mb-3">
            <label class="form-label fw-bold">Tanggal Transaksi</label>

            <input type="date"
                   name="tanggal_transaksi"
                   class="form-control"
                   value="{{ old('tanggal_transaksi', date('Y-m-d')) }}"
                   required>

            @error('tanggal_transaksi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Keterangan -->
        <div class="mb-4">
            <label class="form-label fw-bold">Keterangan</label>

            <textarea name="keterangan"
                      class="form-control"
                      rows="3"
                      placeholder="Masukkan keterangan (opsional)">{{ old('keterangan') }}</textarea>

            @error('keterangan')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Tombol -->
        <div class="d-flex gap-2">

            <button type="submit" class="btn btn-matcha">
                <i class="bi bi-save me-2"></i>
                Simpan Transaksi
            </button>

            <a href="{{ route('transaksi.index') }}"
               class="btn btn-outline-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection
