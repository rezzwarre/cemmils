@extends('layouts.app')

@section('title', 'Keranjang Belanja — Cemmils')

@section('content')
<div class="max-w-4xl mx-auto px-4 pt-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mb-6">Keranjang Belanja</h1>

    @if (empty($items))
        <div class="bg-white rounded-3xl border border-stone-200 p-10 text-center">
            <p class="font-bold text-stone-800 text-lg">Keranjang kamu masih kosong</p>
            <p class="text-sm text-stone-500 mt-1">Yuk pilih jajanan Cemmils favoritmu dulu!</p>
            <a href="{{ route('home') }}#katalog" class="inline-block mt-5 px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition">
                Lihat Katalog
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-3">
                @foreach ($items as $item)
                    <div class="bg-white rounded-2xl border border-stone-200 p-4 flex items-center gap-4">
                        <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}" class="w-20 h-20 rounded-xl object-cover bg-amber-50 shrink-0">
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('products.show', $item['product']->slug) }}" class="font-bold text-stone-900 hover:text-amber-600 line-clamp-1">
                                {{ $item['product']->name }}
                            </a>
                            <p class="text-xs text-stone-500 mt-0.5">{{ $item['variant']->label }} &bull; Rp {{ number_format($item['variant']->price, 0, ',', '.') }}</p>
                            <div class="flex items-center gap-3 mt-3">
                                <form method="POST" action="{{ route('cart.update', $item['variant']->id) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['variant']->stock }}"
                                           class="w-16 px-2.5 py-1.5 rounded-lg border border-stone-300 text-center text-sm font-bold">
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-semibold">
                                        Ubah
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('cart.remove', $item['variant']->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="font-extrabold text-stone-900 text-sm sm:text-base">
                                Rp {{ number_format($item['line_total'], 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white rounded-2xl border border-stone-200 p-5 h-fit space-y-4">
                <h2 class="font-extrabold text-lg text-stone-900">Ringkasan</h2>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-stone-500">Subtotal Produk</span>
                    <span class="font-bold text-stone-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <p class="text-xs text-stone-500">Ongkir dihitung saat checkout (gratis jika ambil di tempat).</p>
                <a href="{{ route('checkout.show') }}" class="block w-full text-center py-3.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition shadow-sm">
                    Lanjut ke Checkout
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
