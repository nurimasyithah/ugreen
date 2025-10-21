@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<div class="card shadow-sm" style="border-radius: 12px;">
    <div class="card-header" style="background: #2d6a4f; color: white;">
        <h5 class="mb-0">Tambah Produk Baru</h5>
        <p style="font-size: 14px;">Lengkapi informasi produk dengan detail yang akurat</p>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="nama_produk" class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" placeholder="Masukkan nama produk" required>
            </div>

            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select name="kategori" class="form-control" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Minyak">Minyak</option>
                    <option value="Ekstrak">Ekstrak</option>
                    <option value="Herbal">Herbal</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="harga" class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="0" required>
            </div>

            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" value="0" required>
            </div>

            <div class="mb-3">
                <label for="satuan" class="form-label">Satuan</label>
                <input type="text" name="satuan" class="form-control" placeholder="Kilogram(kg)" required>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi Produk</label>
                <textarea name="deskripsi" class="form-control" placeholder="Deskripsi detail produk..." rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Produk</label>
                <input type="file" name="gambar" class="form-control">
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-success">Simpan Produk</button>
                <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
