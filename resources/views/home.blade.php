@extends('layouts.app')

@section('title', 'Cemmils — Toko Jajanan Kekinian Online')

@section('content')
{{-- Hero Landing Section --}}
<section class="bg-gradient-to-br from-amber-500 via-amber-400 to-orange-400 text-stone-950">
    <div class="max-w-6xl mx-auto px-4 py-12 sm:py-16 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <div class="space-y-5">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/85 text-amber-900 text-xs font-bold tracking-wide uppercase">
                Snack Kekinian &bull; Renyah &amp; Nagih
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight tracking-tight text-stone-950">
                Ngemil Makin Seru Bareng <span class="underline decoration-white/80 decoration-4">Cemmils</span>
            </h1>
            <p class="text-base sm:text-lg text-stone-900/90 leading-relaxed max-w-xl">
                Keripik pisang lumer, keripik ubi crispy, keripik tempe daun jeruk, sampai basreng kriuk. Pesan langsung dari HP, bayar pakai transfer atau COD!
            </p>
            <div class="flex flex-wrap gap-3 pt-1">
                <a href="#katalog" class="px-6 py-3.5 rounded-2xl bg-stone-900 text-white font-bold text-sm sm:text-base hover:bg-stone-800 transition shadow-md">
                    Lihat Katalog Jajanan
                </a>
                @guest
                    <a href="{{ route('register') }}" class="px-6 py-3.5 rounded-2xl bg-white text-stone-900 font-bold text-sm sm:text-base hover:bg-amber-50 transition shadow-sm">
                        Daftar Pelanggan
                    </a>
                @else
                    <a href="{{ route('orders.index') }}" class="px-6 py-3.5 rounded-2xl bg-white text-stone-900 font-bold text-sm sm:text-base hover:bg-amber-50 transition shadow-sm">
                        Cek Pesanan Saya
                    </a>
                @endguest
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:gap-4">
            @foreach ($featuredProducts->take(4) as $featured)
                <a href="{{ route('products.show', $featured->slug) }}"
                   class="group bg-white/95 rounded-2xl p-3 shadow-md hover:shadow-xl transition flex flex-col">
                    <div class="aspect-[5/4] rounded-xl overflow-hidden bg-amber-50 mb-2.5">
                        <img src="{{ $featured->image_url }}" alt="{{ $featured->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    </div>
                    <span class="text-[11px] font-semibold text-amber-700">{{ $featured->category->name }}</span>
                    <h2 class="font-bold text-sm text-stone-900 line-clamp-1">{{ $featured->name }}</h2>
                    <span class="text-xs font-extrabold text-amber-600 mt-auto pt-1">
                        Mulai Rp {{ number_format($featured->min_price, 0, ',', '.') }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Value Props --}}
<section class="max-w-6xl mx-auto px-4 -mt-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-amber-100">
        <div class="flex items-start gap-3">
            <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 font-bold flex items-center justify-center shrink-0">1</span>
            <div>
                <h3 class="font-bold text-sm text-stone-900">Pesan Cepat dari HP</h3>
                <p class="text-xs text-stone-500 mt-0.5">Pilih varian rasa, masuk keranjang, dan checkout dalam hitungan detik.</p>
            </div>
        </div>
        <div class="flex items-start gap-3">
            <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 font-bold flex items-center justify-center shrink-0">2</span>
            <div>
                <h3 class="font-bold text-sm text-stone-900">Diantar atau Ambil Sendiri</h3>
                <p class="text-xs text-stone-500 mt-0.5">Ongkir flat Rp {{ number_format($shippingFee, 0, ',', '.') }} wilayah terdekat, gratis ongkir jika ambil di {{ $storeAddress }}.</p>
            </div>
        </div>
        <div class="flex items-start gap-3">
            <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 font-bold flex items-center justify-center shrink-0">3</span>
            <div>
                <h3 class="font-bold text-sm text-stone-900">Transfer atau COD</h3>
                <p class="text-xs text-stone-500 mt-0.5">Unggah bukti transfer langsung di website atau bayar saat pesanan tiba.</p>
            </div>
        </div>
    </div>
</section>

{{-- Catalog Section --}}
<section id="katalog" class="max-w-6xl mx-auto px-4 pt-10 sm:pt-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900">Katalog Jajanan Cemmils</h2>
            <p class="text-sm text-stone-500 mt-1">Pilih camilan favoritmu, tersedia berbagai varian rasa &amp; ukuran.</p>
        </div>

        <form method="GET" action="{{ route('home') }}#katalog" class="flex gap-2 w-full sm:w-auto">
            @if ($categorySlug !== '')
                <input type="hidden" name="category" value="{{ $categorySlug }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama produk..."
                   class="w-full sm:w-64 px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm transition">
                Cari
            </button>
        </form>
    </div>

    {{-- Category Filter Pills --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-3 mb-6">
        <a href="{{ route('home', array_filter(['q' => $search])) }}#katalog"
           class="px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $categorySlug === '' ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 border border-stone-200 hover:bg-amber-50' }}">
            Semua Kategori
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('home', array_filter(['category' => $category->slug, 'q' => $search])) }}#katalog"
               class="px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition {{ $categorySlug === $category->slug ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 border border-stone-200 hover:bg-amber-50' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    {{-- Product Grid --}}
    @if ($products->isEmpty())
        <div class="bg-white rounded-2xl border border-stone-200 p-10 text-center">
            <p class="font-semibold text-stone-700">Produk tidak ditemukan.</p>
            <p class="text-sm text-stone-500 mt-1">Coba kata kunci lain atau pilih kategori semua.</p>
            <a href="{{ route('home') }}#katalog" class="inline-block mt-4 px-4 py-2 rounded-xl bg-amber-500 text-white text-sm font-semibold">Reset Filter</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($products as $product)
                <a href="{{ route('products.show', $product->slug) }}"
                   class="group bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col">
                    <div class="aspect-[5/4] bg-amber-50 overflow-hidden relative">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @if ($product->total_stock <= 0)
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-stone-900/80 text-white text-xs font-semibold">Stok Habis</span>
                        @endif
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <span class="text-xs font-semibold text-amber-700">{{ $product->category->name }}</span>
                        <h3 class="font-bold text-base text-stone-900 mt-0.5 group-hover:text-amber-600 transition">{{ $product->name }}</h3>
                        <p class="text-xs text-stone-500 line-clamp-2 mt-1.5">{{ $product->description }}</p>
                        <div class="mt-auto pt-4 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-stone-400 block">Mulai dari</span>
                                <span class="font-extrabold text-amber-600 text-base">Rp {{ number_format($product->min_price, 0, ',', '.') }}</span>
                            </div>
                            <span class="px-3 py-1.5 rounded-xl bg-amber-50 text-amber-800 text-xs font-bold group-hover:bg-amber-500 group-hover:text-white transition">
                                Pilih Varian
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>
@endsection
