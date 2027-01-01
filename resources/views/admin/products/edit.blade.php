@extends('admin.layout')

@section('title', 'Edit Produk — Admin Cemmils')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('admin.products.index') }}" class="text-decoration-none small">&larr; Kembali ke Produk</a>
        <h1 class="page-title mt-1">Edit Produk: {{ $product->name }}</h1>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-10">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="card p-4 mb-4">
            @csrf
            @method('PUT')
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="category_id" required class="form-select">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="description" rows="3" required class="form-control">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="d-flex align-items-center gap-3 mb-3">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded-3 object-fit-cover" style="width:64px;height:64px;">
                <div>
                    <label class="form-label fw-semibold mb-1">Ganti Foto (Opsional)</label>
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                </div>
            </div>

            <div class="d-flex gap-4 mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ $product->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Tampilkan di katalog</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" {{ $product->is_featured ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_featured">Produk unggulan</label>
                </div>
            </div>

            <div>
                <button type="submit" class="btn btn-dark px-4">Simpan Perubahan Produk</button>
            </div>
        </form>

        <div class="card p-4">
            <h5 class="fw-bold mb-3">Varian Rasa, Ukuran, Harga &amp; Stok</h5>

            <div class="d-flex flex-column gap-3 mb-4">
                @foreach ($product->variants as $variant)
                    <div class="p-3 rounded-3 bg-light border d-flex flex-wrap align-items-end gap-2">
                        <form method="POST" action="{{ route('admin.products.variants.update', [$product, $variant]) }}" class="row g-2 flex-grow-1 align-items-end">
                            @csrf
                            @method('PUT')
                            <div class="col-6 col-md-3">
                                <label class="form-label small mb-1">Rasa</label>
                                <input type="text" name="flavor" value="{{ $variant->flavor }}" required class="form-control form-control-sm">
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label small mb-1">Ukuran</label>
                                <input type="text" name="size_label" value="{{ $variant->size_label }}" required class="form-control form-control-sm">
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label small mb-1">Harga</label>
                                <input type="number" name="price" value="{{ $variant->price }}" min="500" required class="form-control form-control-sm">
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label small mb-1">Stok</label>
                                <input type="number" name="stock" value="{{ $variant->stock }}" min="0" required class="form-control form-control-sm">
                            </div>
                            <div class="col-md-2">
                                <input type="hidden" name="is_active" value="1">
                                <button type="submit" class="btn btn-sm btn-dark w-100">Simpan</button>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('admin.products.variants.destroy', [$product, $variant]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <hr>
            <form method="POST" action="{{ route('admin.products.variants.store', $product) }}">
                @csrf
                <h6 class="fw-bold mb-3">Tambah Varian Baru</h6>
                <div class="row g-2 align-items-end">
                    <div class="col-6 col-md-3"><input type="text" name="flavor" placeholder="Rasa" required class="form-control form-control-sm"></div>
                    <div class="col-6 col-md-2"><input type="text" name="size_label" placeholder="Ukuran (100g)" required class="form-control form-control-sm"></div>
                    <div class="col-6 col-md-3"><input type="number" name="price" placeholder="Harga" min="500" required class="form-control form-control-sm"></div>
                    <div class="col-6 col-md-2"><input type="number" name="stock" placeholder="Stok" min="0" required class="form-control form-control-sm"></div>
                    <div class="col-md-2"><button type="submit" class="btn btn-sm btn-success w-100">+ Tambah</button></div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
