@extends('layouts.app')

@section('title', 'Cemmils — Jajanan Kekinian Renyah & Nagih')

@section('content')
{{-- HERO --}}
<section id="hero">
    <div class="hs hs1"></div>
    <div class="hs hs2"></div>
    <div class="hbgtxt">SNACK</div>
    <div class="container">
        <div class="row align-items-center g-5" style="min-height:82vh;">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="hbadge">
                    <div class="hbi"><i class="fas fa-star"></i></div>
                    <span>Jajanan Kekinian &bull; Renyah &amp; Nagih</span>
                </div>
                <h1 class="htitle">Ngemil Seru Bareng <span class="hl">Cemmils</span><br/>Setiap Hari</h1>
                <p class="hdesc">Nikmati keripik pisang lumer, keripik ubi crispy, keripik tempe daun jeruk, hingga basreng kriuk. Pesan mudah dari HP, bayar lewat Transfer atau COD!</p>
                <div class="d-flex flex-wrap gap-3 mb-2">
                    <a href="#menu" class="btn-red"><i class="fas fa-cookie-bite"></i>Jelajahi Katalog</a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-outline-light rounded-pill px-4 py-3 fw-semibold">
                            <i class="fas fa-user-plus me-2"></i>Daftar Pelanggan
                        </a>
                    @else
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-light rounded-pill px-4 py-3 fw-semibold">
                            <i class="fas fa-receipt me-2"></i>Pesanan Saya
                        </a>
                    @endguest
                </div>
                <div class="hstats d-flex gap-3 flex-wrap mt-4">
                    <div class="hstat"><span class="snum">{{ $categories->count() }}</span><small>Kategori Snack</small></div>
                    <div class="sdiv"></div>
                    <div class="hstat"><span class="snum">{{ $products->count() }}<em>+</em></span><small>Produk Pilihan</small></div>
                    <div class="sdiv"></div>
                    <div class="hstat"><span class="snum">24<em>jam</em></span><small>Verifikasi Bayar</small></div>
                    <div class="sdiv"></div>
                    <div class="hstat"><span class="snum">COD</span><small>&amp; Transfer</small></div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <div class="row g-3">
                    @foreach ($featuredProducts->take(4) as $featured)
                        <div class="col-6">
                            <a href="{{ route('products.show', $featured->slug) }}" class="text-decoration-none">
                                <div class="mcard h-100">
                                    <div class="mimg" style="height: 165px;">
                                        <img src="{{ $featured->image_url }}" alt="{{ $featured->name }}">
                                        <div class="mbdg hot"><i class="fas fa-star"></i> Favorit</div>
                                    </div>
                                    <div class="mbody p-3">
                                        <div class="mcat">{{ $featured->category->name }}</div>
                                        <div class="mtit fs-6 text-truncate">{{ $featured->name }}</div>
                                        <div class="mfoot mt-2 pt-2 border-top">
                                            <div class="mprice fs-6">Rp {{ number_format($featured->min_price, 0, ',', '.') }}</div>
                                            <span class="madd"><i class="fas fa-arrow-right"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- KEUNGGULAN --}}
<section id="about" class="py-5">
    <div class="container py-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="astack">
                    <div class="aexp"><span class="anum">100%</span><small>Renyah &amp;<br/>Fresh</small></div>
                    <div class="amain"><img src="{{ asset('ui_pelanggan/sarab/img/about1.jpg') }}" alt="Cemmils Snack"/></div>
                    <div class="asm"><img src="{{ asset('ui_pelanggan/sarab/img/about2.jpg') }}" alt="Jajanan Cemmils"/></div>
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <span class="slbl">Kenapa Cemmils?</span>
                <h2 class="stitle text-start">Camilan Kekinian yang<br/><span>Praktis Dipesan</span></h2>
                <div class="sline lft"></div>
                <p class="sdesc mb-4">Cemmils hadir untuk kamu yang suka ngemil tanpa ribet. Pilih varian rasa favoritmu, tentukan cara terima, dan pantau status pesanan langsung dari website.</p>
                <div class="mb-4">
                    <div class="fti">
                        <div class="ftico r"><i class="fas fa-shipping-fast"></i></div>
                        <div>
                            <h6>Diantar Wilayah Terdekat atau Ambil di Tempat</h6>
                            <p>Ongkir flat Rp {{ number_format($shippingFee, 0, ',', '.') }} untuk wilayah terdekat, dan gratis ongkir jika ambil langsung di {{ $storeAddress }}.</p>
                        </div>
                    </div>
                    <div class="fti">
                        <div class="ftico y"><i class="fas fa-receipt"></i></div>
                        <div>
                            <h6>Transfer atau COD</h6>
                            <p>Unggah bukti transfer langsung di website (JPG/PNG/PDF) atau pilih bayar di tempat saat pesanan diterima.</p>
                        </div>
                    </div>
                    <div class="fti">
                        <div class="ftico g"><i class="fab fa-whatsapp"></i></div>
                        <div>
                            <h6>Terhubung dengan WhatsApp Admin</h6>
                            <p>Butuh tanya varian rasa atau cek pembayaran? Klik tombol WhatsApp dengan pesan otomatis.</p>
                        </div>
                    </div>
                </div>
                <a href="#menu" class="btn-red"><i class="fas fa-book-open"></i>Lihat Semua Produk</a>
            </div>
        </div>
    </div>
</section>

{{-- KATALOG & PENCARIAN --}}
<section id="menu">
    <div class="container">
        <div class="text-center mb-4" data-aos="fade-up">
            <span class="slbl">Pilihan Camilan</span>
            <h2 class="stitle">Katalog <span>Cemmils</span></h2>
            <div class="sline"></div>
        </div>

        {{-- Search Bar --}}
        <div class="row justify-content-center mb-4">
            <div class="col-md-7 col-lg-5">
                <form method="GET" action="{{ route('home') }}#menu" class="d-flex gap-2">
                    @if ($categorySlug !== '')
                        <input type="hidden" name="category" value="{{ $categorySlug }}">
                    @endif
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama produk..."
                           class="form-control rounded-pill px-4 py-2 border-secondary-subtle">
                    <button type="submit" class="btn-red py-2 px-4 border-0">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </form>
            </div>
        </div>

        {{-- Category Filter Buttons --}}
        <div class="text-center mb-5" data-aos="fade-up">
            <a href="{{ route('home', array_filter(['q' => $search])) }}#menu"
               class="filtbtn text-decoration-none d-inline-block {{ $categorySlug === '' ? 'active' : '' }}">
                Semua
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('home', array_filter(['category' => $category->slug, 'q' => $search])) }}#menu"
                   class="filtbtn text-decoration-none d-inline-block {{ $categorySlug === $category->slug ? 'active' : '' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        @if ($products->isEmpty())
            <div class="cemmils-card p-5 text-center">
                <h5 class="fw-bold mb-2">Produk tidak ditemukan</h5>
                <p class="text-muted mb-3">Coba kata kunci lain atau tampilkan semua kategori.</p>
                <a href="{{ route('home') }}#menu" class="btn-red text-decoration-none">Reset Filter</a>
            </div>
        @else
            <div class="row g-4" id="mgrid">
                @foreach ($products as $product)
                    <div class="col-sm-6 col-lg-3 mwrap" data-aos="fade-up">
                        <div class="mcard h-100 d-flex flex-column">
                            <div class="mimg">
                                <a href="{{ route('products.show', $product->slug) }}">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                </a>
                                @if ($product->total_stock <= 0)
                                    <div class="mbdg" style="background:#334155;">Stok Habis</div>
                                @elseif ($product->is_featured)
                                    <div class="mbdg hot"><i class="fas fa-star"></i> Best Seller</div>
                                @endif
                            </div>
                            <div class="mbody d-flex flex-column flex-grow-1">
                                <div class="mcat">{{ $product->category->name }}</div>
                                <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                                    <div class="mtit">{{ $product->name }}</div>
                                </a>
                                <div class="mdesc">{{ \Illuminate\Support\Str::limit($product->description, 85) }}</div>
                                <div class="mfoot mt-auto pt-3">
                                    <div>
                                        <small class="text-muted d-block" style="font-size:.72rem;">Mulai dari</small>
                                        <div class="mprice">Rp {{ number_format($product->min_price, 0, ',', '.') }}</div>
                                    </div>
                                    <a href="{{ route('products.show', $product->slug) }}" class="madd text-decoration-none" title="Pilih Varian">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
