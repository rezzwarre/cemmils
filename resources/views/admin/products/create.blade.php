@extends('admin.layout')

@section('title', 'Tambah Produk — Admin Cemmils')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.products.index') }}" class="text-sm font-semibold text-stone-500 hover:text-stone-800">&larr; Kembali ke Produk</a>
    <h1 class="text-2xl font-extrabold text-stone-900 mt-1 mb-6">Tambah Produk Baru</h1>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-stone-200 p-6 space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-semibold mb-1">Kategori</label>
            <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Deskripsi</label>
            <textarea name="description" rows="3" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Foto Produk (Opsional, JPG/PNG/WEBP maks 3 MB)</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="text-sm">
        </div>

        <div class="flex gap-6">
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-stone-300">
                <span>Tampilkan di katalog</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_featured" value="1" class="rounded border-stone-300">
                <span>Produk unggulan</span>
            </label>
        </div>

        <div class="pt-4 border-t border-stone-200">
            <h2 class="font-bold text-base mb-3">Varian Pertama</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">Rasa</label>
                    <input type="text" name="flavor" value="{{ old('flavor') }}" required placeholder="Cokelat Lumer" class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Ukuran / Berat</label>
                    <input type="text" name="size_label" value="{{ old('size_label') }}" required placeholder="100g" class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', 15000) }}" min="500" required class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Stok Awal</label>
                    <input type="number" name="stock" value="{{ old('stock', 20) }}" min="0" required class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm">
                </div>
            </div>
        </div>

        <button type="submit" class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm">
            Simpan Produk
        </button>
    </form>
</div>
@endsection
