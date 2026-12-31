@extends('layouts.app')

@section('title', $product->name . ' — Cemmils')

@section('content')
<div class="max-w-5xl mx-auto px-4 pt-6 sm:pt-10">
    <a href="{{ route('home') }}#katalog" class="inline-flex items-center gap-1.5 text-sm font-semibold text-stone-600 hover:text-amber-700 mb-5">
        &larr; Kembali ke Katalog
    </a>

    <div class="bg-white rounded-3xl border border-stone-200/80 shadow-sm p-5 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="aspect-[5/4] rounded-2xl overflow-hidden bg-amber-50">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
        </div>

        <div class="flex flex-col">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-700">{{ $product->category->name }}</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">{{ $product->name }}</h1>
            <p class="text-sm text-stone-600 leading-relaxed mt-3">{{ $product->description }}</p>

            @if ($product->activeVariants->isEmpty())
                <div class="mt-6 p-4 rounded-xl bg-stone-100 text-stone-600 text-sm font-medium">
                    Belum ada varian tersedia untuk produk ini.
                </div>
            @else
                <form method="POST" action="{{ route('cart.add') }}" class="mt-6 space-y-5" id="add-to-cart-form">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-stone-800 mb-2">Pilih Varian Rasa &amp; Ukuran</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach ($product->activeVariants as $index => $variant)
                                <label class="cursor-pointer">
                                    <input type="radio"
                                           name="variant_id"
                                           value="{{ $variant->id }}"
                                           data-price="{{ $variant->price }}"
                                           data-stock="{{ $variant->stock }}"
                                           class="peer sr-only variant-radio"
                                           {{ $index === 0 ? 'checked' : '' }}
                                           {{ $variant->stock < 1 ? 'disabled' : '' }}>
                                    <div class="p-3 rounded-xl border border-stone-200 peer-checked:border-amber-500 peer-checked:bg-amber-50/70 peer-disabled:opacity-50 transition">
                                        <div class="font-bold text-sm text-stone-900">{{ $variant->flavor }}</div>
                                        <div class="flex items-center justify-between text-xs mt-1">
                                            <span class="text-stone-500">{{ $variant->size_label }} &bull; Stok: {{ $variant->stock }}</span>
                                            <span class="font-bold text-amber-700">Rp {{ number_format($variant->price, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center justify-between bg-amber-50/70 rounded-2xl p-4 border border-amber-100">
                        <div>
                            <span class="text-xs text-stone-500 block">Harga Varian</span>
                            <span id="selected-price" class="text-2xl font-extrabold text-amber-600">
                                Rp {{ number_format($product->activeVariants->first()->price, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-stone-500 block">Stok Tersedia</span>
                            <span id="selected-stock" class="font-bold text-stone-800">
                                {{ $product->activeVariants->first()->stock }} pcs
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-28">
                            <label for="quantity" class="sr-only">Jumlah</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ max(1, $product->activeVariants->first()->stock) }}"
                                   class="w-full px-3 py-3 rounded-xl border border-stone-300 text-center font-bold text-stone-900 focus:outline-none focus:ring-2 focus:ring-amber-400">
                        </div>
                        <button type="submit" id="submit-cart-btn"
                                class="flex-1 py-3.5 px-5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm sm:text-base transition shadow-sm disabled:opacity-50"
                                {{ $product->activeVariants->first()->stock < 1 ? 'disabled' : '' }}>
                            + Tambah ke Keranjang
                        </button>
                    </div>
                </form>
            @endif

            <div class="mt-5 pt-5 border-t border-stone-100">
                <a href="https://wa.me/{{ $globalWaNumber }}?text={{ rawurlencode('Halo Cemmils, saya mau tanya tentang ' . $product->name . '.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl border border-emerald-600 text-emerald-700 hover:bg-emerald-50 font-semibold text-sm transition">
                    Tanya Produk via WhatsApp
                </a>
            </div>
        </div>
    </div>

    @if ($relatedProducts->isNotEmpty())
        <div class="mt-12">
            <h2 class="text-xl font-extrabold text-stone-900 mb-4">Jajanan Lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach ($relatedProducts as $item)
                    <a href="{{ route('products.show', $item->slug) }}" class="bg-white rounded-2xl border border-stone-200 p-4 hover:shadow-md transition flex items-center gap-4">
                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-20 h-20 rounded-xl object-cover bg-amber-50 shrink-0">
                        <div>
                            <h3 class="font-bold text-sm text-stone-900">{{ $item->name }}</h3>
                            <span class="text-xs font-bold text-amber-600">Mulai Rp {{ number_format($item->min_price, 0, ',', '.') }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
document.querySelectorAll('.variant-radio').forEach((radio) => {
    radio.addEventListener('change', (e) => {
        const price = Number(e.target.dataset.price || 0);
        const stock = Number(e.target.dataset.stock || 0);
        document.getElementById('selected-price').textContent = 'Rp ' + price.toLocaleString('id-ID');
        document.getElementById('selected-stock').textContent = stock + ' pcs';
        const qtyInput = document.getElementById('quantity');
        qtyInput.max = Math.max(1, stock);
        if (Number(qtyInput.value) > stock) {
            qtyInput.value = Math.max(1, stock);
        }
        document.getElementById('submit-cart-btn').disabled = stock < 1;
    });
});
</script>
@endsection
