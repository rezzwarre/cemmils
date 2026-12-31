@extends('admin.layout')

@section('title', 'Kelola Kategori — Admin Cemmils')

@section('content')
<div class="space-y-6 max-w-5xl">
    <div>
        <h1 class="text-2xl font-extrabold text-stone-900">Kelola Kategori</h1>
        <p class="text-sm text-stone-500">Tambah, ubah urutan, atau hapus kategori produk Cemmils.</p>
    </div>

    {{-- Form Tambah Kategori --}}
    <form method="POST" action="{{ route('admin.categories.store') }}" class="bg-white rounded-2xl border border-stone-200 p-5 space-y-4">
        @csrf
        <h2 class="font-bold text-base text-stone-900">Tambah Kategori Baru</h2>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2">
                <label for="name" class="block text-xs font-semibold text-stone-600 mb-1">Nama Kategori</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Misal: Makaroni Bantet"
                       class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
            <div>
                <label for="sort_order" class="block text-xs font-semibold text-stone-600 mb-1">Urutan Tampil</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                       class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition">
                    + Tambah
                </button>
            </div>
        </div>
        <div>
            <label for="description" class="block text-xs font-semibold text-stone-600 mb-1">Deskripsi Singkat (Opsional)</label>
            <input id="description" type="text" name="description" value="{{ old('description') }}" placeholder="Deskripsi kategori..."
                   class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
        </div>
    </form>

    {{-- Daftar Kategori --}}
    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-stone-200 bg-stone-50">
            <h2 class="font-bold text-sm text-stone-800">Daftar Kategori ({{ $categories->count() }})</h2>
        </div>

        <div class="divide-y divide-stone-100">
            @forelse ($categories as $category)
                <div class="p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center gap-3">
                    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex-1 grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center">
                        @csrf
                        @method('PUT')
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-semibold text-stone-400 sm:hidden">Nama</label>
                            <input type="text" name="name" value="{{ $category->name }}" required
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm font-semibold">
                        </div>
                        <div class="sm:col-span-5">
                            <label class="block text-[11px] font-semibold text-stone-400 sm:hidden">Deskripsi</label>
                            <input type="text" name="description" value="{{ $category->description }}" placeholder="Deskripsi..."
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-semibold text-stone-400 sm:hidden">Urutan</label>
                            <input type="number" name="sort_order" value="{{ $category->sort_order }}" min="0"
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm">
                        </div>
                        <div class="sm:col-span-2 flex items-center justify-between sm:justify-end gap-2">
                            <span class="text-xs text-stone-500 whitespace-nowrap">{{ $category->products_count }} produk</span>
                            <button type="submit" class="px-3 py-2 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-xs font-bold transition">
                                Simpan
                            </button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="shrink-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                @if ($category->products_count > 0) disabled title="Kategori masih memiliki produk" @endif
                                class="px-3 py-2 rounded-xl border border-rose-200 text-rose-600 text-xs font-bold hover:bg-rose-50 disabled:opacity-40 disabled:cursor-not-allowed transition">
                            Hapus
                        </button>
                    </form>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-stone-400">Belum ada kategori.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
