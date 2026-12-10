
@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')

<div class="card border-0 shadow-sm p-4"
     style="border-radius: 15px;">

    <h4 class="fw-bold mb-4">Tambah Kategori Barang</h4>

    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Nama Kategori
            </label>

            <input type="text"
                   name="nama_kategori"
                   class="form-control"
                   placeholder="Contoh: Minuman"
                   value="{{ old('nama_kategori') }}"
                   required>

            @error('nama_kategori')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Deskripsi
            </label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="4"
                      placeholder="Masukkan deskripsi kategori">{{ old('deskripsi') }}</textarea>

            @error('deskripsi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit"
                    class="btn text-white"
                    style="background-color: #6F865F;">
                <i class="bi bi-save"></i> Simpan Kategori
            </button>

            <a href="{{ route('kategori.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection
