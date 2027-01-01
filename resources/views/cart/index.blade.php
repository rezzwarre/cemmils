@extends('layouts.app')

@section('title', 'Keranjang Belanja — Cemmils')

@section('content')
<section class="py-5">
    <div class="container">
        <span class="slbl">Belanjaan Kamu</span>
        <h1 class="h2 fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Keranjang Belanja</h1>

        @if (empty($items))
            <div class="cemmils-card p-5 text-center">
                <i class="fas fa-shopping-bag fs-1 text-muted mb-3 d-block"></i>
                <h5 class="fw-bold">Keranjang kamu masih kosong</h5>
                <p class="text-muted small mb-4">Yuk pilih jajanan Cemmils favoritmu dulu!</p>
                <a href="{{ route('home') }}#menu" class="btn-red text-decoration-none">Lihat Katalog</a>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="d-flex flex-column gap-3">
                        @foreach ($items as $item)
                            <div class="cemmils-card p-3 p-sm-4 d-flex align-items-center gap-3">
                                <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}"
                                     class="rounded-3 object-fit-cover flex-shrink-0" style="width:82px;height:82px;">
                                <div class="flex-grow-1 min-w-0">
                                    <a href="{{ route('products.show', $item['product']->slug) }}" class="fw-bold text-dark text-decoration-none d-block text-truncate">
                                        {{ $item['product']->name }}
                                    </a>
                                    <small class="text-muted d-block">{{ $item['variant']->label }} &bull; Rp {{ number_format($item['variant']->price, 0, ',', '.') }}</small>

                                    <div class="d-flex align-items-center gap-3 mt-2">
                                        <form method="POST" action="{{ route('cart.update', $item['variant']->id) }}" class="d-flex align-items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['variant']->stock }}"
                                                   class="form-control form-control-sm text-center fw-bold" style="width:68px;">
                                            <button type="submit" class="btn btn-sm btn-outline-dark rounded-pill px-3">Ubah</button>
                                        </form>
                                        <form method="POST" action="{{ route('cart.remove', $item['variant']->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none p-0 fw-semibold">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                                <div class="text-end fw-bold" style="color:var(--primary);">
                                    Rp {{ number_format($item['line_total'], 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="cemmils-card p-4">
                        <h5 class="fw-bold mb-3">Ringkasan</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal Produk</span>
                            <span class="fw-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <p class="small text-muted mb-4">Ongkir dihitung saat checkout (gratis jika ambil di tempat).</p>
                        <a href="{{ route('checkout.show') }}" class="btn-red w-100 justify-content-center text-decoration-none">
                            Lanjut ke Checkout
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
