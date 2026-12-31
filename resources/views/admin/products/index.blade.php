@extends('admin.layout')

@section('title', 'Kelola Produk — Admin Cemmils')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-stone-900">Kelola Produk</h1>
        <p class="text-sm text-stone-500">Tambah, ubah, atau sembunyikan produk dan stok varian.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition">
        + Tambah Produk
    </a>
</div>

<div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 text-xs text-stone-500 border-b border-stone-200">
                <tr>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Varian &amp; Stok</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($products as $product)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-xl object-cover bg-amber-50 shrink-0">
                                <div>
                                    <div class="font-bold text-stone-900">{{ $product->name }}</div>
                                    @if ($product->is_featured)
                                        <span class="text-[11px] font-semibold text-amber-700">Unggulan</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-stone-600">{{ $product->category->name }}</td>
                        <td class="px-4 py-3">
                            <span class="font-semibold">{{ $product->variants->count() }} varian</span>
                            <span class="text-xs text-stone-500 block">Total stok: {{ $product->variants->sum('stock') }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @if ($product->is_active)
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">Tampil</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full bg-stone-200 text-stone-700 text-xs font-bold">Disembunyikan</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="inline-block px-3 py-1.5 rounded-lg bg-stone-900 text-white text-xs font-semibold">Edit &amp; Varian</a>
                            <form method="POST" action="{{ route('admin.products.toggle', $product) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-stone-300 text-xs font-semibold hover:bg-stone-50">
                                    {{ $product->is_active ? 'Sembunyikan' : 'Tampilkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
