@extends('admin.layout')

@section('title', 'Tambah Produk — Admin Cemmils')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('admin.products.index') }}" class="text-decoration-none small">&larr; Kembali ke Produk</a>
        <h1 class="page-title mt-1">Tambah Produk Baru</h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="card p-4">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="category_id" required class="form-select">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="description" rows="3" required class="form-control">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Foto Produk (Opsional, JPG/PNG/WEBP maks 3 MB)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control">
            </div>

            <div class="d-flex gap-4 mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" checked>
                    <label class="form-check-label" for="is_active">Tampilkan di katalog</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured">
                    <label class="form-check-label" for="is_featured">Produk unggulan</label>
                </div>
            </div>

            <hr>
            <h5 class="fw-bold mb-3">Varian Pertama</h5>
            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Rasa</label>
                    <input type="text" name="flavor" value="{{ old('flavor') }}" required placeholder="Cokelat Lumer" class="form-control">
                </div>
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Ukuran / Berat</label>
                    <input type="text" name="size_label" value="{{ old('size_label') }}" required placeholder="100g" class="form-control">
                </div>
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', 15000) }}" min="500" required class="form-control">
                </div>
                <div class="col-sm-6">
                    <label class="form-label small fw-semibold">Stok Awal</label>
                    <input type="number" name="stock" value="{{ old('stock', 20) }}" min="0" required class="form-control">
                </div>
            </div>

            <div>
                <button type="submit" class="btn btn-dark px-4">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>
@endsection
