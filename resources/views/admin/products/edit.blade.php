@extends('admin.layout')

@section('title', 'Edit Produk — Admin Cemmils')

@section('content')
<div class="space-y-8 max-w-4xl">
    <div>
        <a href="{{ route('admin.products.index') }}" class="text-sm font-semibold text-stone-500 hover:text-stone-800">&larr; Kembali ke Produk</a>
        <h1 class="text-2xl font-extrabold text-stone-900 mt-1">Edit Produk: {{ $product->name }}</h1>
    </div>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-stone-200 p-6 space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Kategori</label>
                <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Deskripsi</label>
            <textarea name="description" rows="3" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="flex items-center gap-4">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-16 h-16 rounded-xl object-cover bg-amber-50">
            <div>
                <label class="block text-sm font-semibold mb-1">Ganti Foto (Opsional)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="text-sm">
            </div>
        </div>

        <div class="flex gap-6">
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} class="rounded border-stone-300">
                <span>Tampilkan di katalog</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }} class="rounded border-stone-300">
                <span>Produk unggulan</span>
            </label>
        </div>

        <button type="submit" class="px-5 py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white font-bold text-sm">
            Simpan Perubahan Produk
        </button>
    </form>

    {{-- Variants Management --}}
    <div class="bg-white rounded-2xl border border-stone-200 p-6 space-y-5">
        <h2 class="font-extrabold text-lg text-stone-900">Varian Rasa, Ukuran, Harga &amp; Stok</h2>

        <div class="space-y-3">
            @foreach ($product->variants as $variant)
                <div class="p-4 rounded-xl bg-stone-50 border border-stone-200 flex flex-wrap items-end gap-3">
                    <form method="POST" action="{{ route('admin.products.variants.update', [$product, $variant]) }}" class="flex-1 grid grid-cols-2 sm:grid-cols-5 gap-2 items-end">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-[11px] font-semibold text-stone-500">Rasa</label>
                            <input type="text" name="flavor" value="{{ $variant->flavor }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-stone-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-stone-500">Ukuran</label>
                            <input type="text" name="size_label" value="{{ $variant->size_label }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-stone-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-stone-500">Harga</label>
                            <input type="number" name="price" value="{{ $variant->price }}" min="500" required class="w-full px-2.5 py-1.5 rounded-lg border border-stone-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-stone-500">Stok</label>
                            <input type="number" name="stock" value="{{ $variant->stock }}" min="0" required class="w-full px-2.5 py-1.5 rounded-lg border border-stone-300 text-sm">
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="hidden" name="is_active" value="1">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold">Simpan</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('admin.products.variants.destroy', [$product, $variant]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 text-xs font-semibold hover:bg-rose-50">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.products.variants.store', $product) }}" class="pt-4 border-t border-stone-200">
            @csrf
            <h3 class="font-bold text-sm mb-3">Tambah Varian Baru</h3>
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 items-end">
                <input type="text" name="flavor" placeholder="Rasa" required class="px-3 py-2 rounded-xl border border-stone-300 text-sm">
                <input type="text" name="size_label" placeholder="Ukuran (100g)" required class="px-3 py-2 rounded-xl border border-stone-300 text-sm">
                <input type="number" name="price" placeholder="Harga" min="500" required class="px-3 py-2 rounded-xl border border-stone-300 text-sm">
                <input type="number" name="stock" placeholder="Stok" min="0" required class="px-3 py-2 rounded-xl border border-stone-300 text-sm">
                <button type="submit" class="px-4 py-2 rounded-xl bg-stone-900 text-white text-sm font-bold">+ Tambah</button>
            </div>
        </form>
    </div>
</div>
@endsection
