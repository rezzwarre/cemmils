@extends('layouts.app')

@section('title', $product->name . ' — Cemmils')

@section('content')
<section class="py-5">
    <div class="container">
        <a href="{{ route('home') }}#menu" class="d-inline-flex align-items-center gap-2 text-decoration-none fw-semibold mb-4" style="color:var(--primary);">
            <i class="fas fa-arrow-left"></i> Kembali ke Katalog
        </a>

        <div class="cemmils-card p-4 p-lg-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="rounded-4 overflow-hidden bg-light" style="aspect-ratio: 5/4;">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover">
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="mcat mb-1">{{ $product->category->name }}</div>
                    <h1 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif;">{{ $product->name }}</h1>
                    <p class="text-muted mb-4">{{ $product->description }}</p>

                    @if ($product->activeVariants->isEmpty())
                        <div class="alert alert-warning rounded-4">Belum ada varian tersedia untuk produk ini.</div>
                    @else
                        <form method="POST" action="{{ route('cart.add') }}" class="space-y-4">
                            @csrf
                            <div class="mb-4">
                                <label class="flbl mb-2 d-block">Pilih Varian Rasa &amp; Ukuran</label>
                                <div class="row g-2">
                                    @foreach ($product->activeVariants as $index => $variant)
                                        <div class="col-sm-6">
                                            <input type="radio"
                                                   class="btn-check variant-radio"
                                                   name="variant_id"
                                                   id="variant-{{ $variant->id }}"
                                                   value="{{ $variant->id }}"
                                                   data-price="{{ $variant->price }}"
                                                   data-stock="{{ $variant->stock }}"
                                                   {{ $index === 0 ? 'checked' : '' }}
                                                   {{ $variant->stock < 1 ? 'disabled' : '' }}>
                                            <label class="btn btn-outline-danger w-100 text-start rounded-3 p-3" for="variant-{{ $variant->id }}">
                                                <div class="fw-bold">{{ $variant->flavor }}</div>
                                                <div class="d-flex justify-content-between small mt-1">
                                                    <span>{{ $variant->size_label }} &bull; Stok: {{ $variant->stock }}</span>
                                                    <span class="fw-bold">Rp {{ number_format($variant->price, 0, ',', '.') }}</span>
                                                </div>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="p-3 rounded-4 bg-light border d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <small class="text-muted d-block">Harga Varian</small>
                                    <span id="selected-price" class="fs-4 fw-bold" style="color:var(--primary);">
                                        Rp {{ number_format($product->activeVariants->first()->price, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted d-block">Stok Tersedia</small>
                                    <span id="selected-stock" class="fw-bold">{{ $product->activeVariants->first()->stock }} pcs</span>
                                </div>
                            </div>

                            <div class="d-flex gap-3 align-items-center">
                                <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ max(1, $product->activeVariants->first()->stock) }}"
                                       class="fctrl text-center fw-bold" style="width: 95px;">
                                <button type="submit" id="submit-cart-btn" class="btn-red border-0 flex-grow-1 justify-content-center"
                                        {{ $product->activeVariants->first()->stock < 1 ? 'disabled' : '' }}>
                                    <i class="fas fa-shopping-bag"></i> Tambah ke Keranjang
                                </button>
                            </div>
                        </form>
                    @endif

                    <hr class="my-4">
                    <a href="https://wa.me/{{ $globalWaNumber }}?text={{ rawurlencode('Halo Cemmils, saya mau tanya tentang ' . $product->name . '.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="btn btn-outline-success w-100 rounded-pill py-2 fw-semibold">
                        <i class="fab fa-whatsapp me-2"></i>Tanya Produk via WhatsApp
                    </a>
                </div>
            </div>
        </div>

        @if ($relatedProducts->isNotEmpty())
            <div class="mt-5">
                <h3 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Jajanan Lainnya</h3>
                <div class="row g-4">
                    @foreach ($relatedProducts as $item)
                        <div class="col-md-4">
                            <a href="{{ route('products.show', $item->slug) }}" class="text-decoration-none">
                                <div class="cemmils-card p-3 d-flex align-items-center gap-3">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="rounded-3 object-fit-cover" style="width:76px;height:76px;">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $item->name }}</div>
                                        <div class="fw-bold small" style="color:var(--primary);">Mulai Rp {{ number_format($item->min_price, 0, ',', '.') }}</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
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
@endpush
