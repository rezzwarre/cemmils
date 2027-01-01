<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cemmils — Jajanan Kekinian Renyah & Nagih')</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet"/>
    <link href="{{ asset('ui_pelanggan/sarab/css/bootstrap.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('ui_pelanggan/sarab/css/aos.css') }}" rel="stylesheet"/>
    <link href="{{ asset('ui_pelanggan/sarab/css/swiper-bundle.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('ui_pelanggan/sarab/css/all.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('ui_pelanggan/sarab/css/magnific-popup.css') }}" rel="stylesheet"/>
    <link href="{{ asset('ui_pelanggan/sarab/css/style.css') }}" rel="stylesheet"/>
    <style>
        .wa-float-btn {
            position: fixed;
            bottom: 82px;
            right: 22px;
            z-index: 990;
            background: #16a34a;
            color: #fff !important;
            border-radius: 50px;
            padding: 11px 18px;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 10px 25px rgba(22, 163, 74, 0.35);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: transform 0.2s ease;
        }
        .wa-float-btn:hover { transform: translateY(-2px); color: #fff; }
        .cemmils-card {
            background: #fff;
            border-radius: 20px;
            border: 1px solid #f1ece4;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        }
        .badge-status {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 600;
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- TOP BAR --}}
    <div id="topbar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="top-contact d-flex flex-wrap">
                    <span><i class="fas fa-phone-alt"></i>+{{ $globalWaNumber }}</span>
                    <span><i class="fas fa-truck"></i>Antar Wilayah Terdekat &amp; Ambil di Tempat</span>
                    <span><i class="fas fa-wallet"></i>Transfer &amp; COD</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="ttag"><i class="fas fa-fire me-1"></i>Jajanan Kekinian Fresh!</span>
                    <div class="tsoc">
                        <a href="https://wa.me/{{ $globalWaNumber }}?text={{ rawurlencode('Halo Cemmils, saya mau bertanya.') }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg" id="nav">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <div class="blogo">
                    <div class="bico"><i class="fas fa-cookie-bite"></i></div>
                    <div>
                        <div class="bname">Cem<span>mils</span></div>
                        <div class="bsub">Jajanan Kekinian</div>
                    </div>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu" aria-label="Toggle navigation">
                <i class="fas fa-bars" style="color:var(--primary);font-size:1.35rem;"></i>
            </button>

            <div class="collapse navbar-collapse" id="navmenu">
                <ul class="navbar-nav mx-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#menu">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}">
                            Keranjang
                            @if ($globalCartCount > 0)
                                <span class="badge rounded-pill bg-danger ms-1">{{ $globalCartCount }}</span>
                            @endif
                        </a>
                    </li>

                    @auth
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">Panel Admin</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">Pesanan Saya</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link border-0 bg-transparent text-danger">Keluar</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Daftar</a>
                        </li>
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <button id="navSearchBtn" type="button" title="Cari Produk"><i class="fas fa-search"></i></button>
                    <a href="{{ route('cart.index') }}" class="nav-link nav-cta">
                        <i class="fas fa-shopping-bag me-1"></i>Keranjang ({{ $globalCartCount }})
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- SEARCH OVERLAY POPUP --}}
    <div id="searchOv">
        <button class="sovclose" id="searchClose" type="button"><i class="fas fa-times"></i></button>
        <div class="sovbox">
            <h4>Lagi pengen ngemil apa hari ini?</h4>
            <form method="GET" action="{{ route('home') }}#menu" class="sovinput">
                <input type="text" name="q" id="searchInput" value="{{ request('q') }}" placeholder="Cari keripik pisang, ubi, tempe, basreng..." autocomplete="off"/>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
            <div class="sovtrend">
                <p><i class="fas fa-fire me-1" style="color:var(--secondary);"></i>Pencarian Populer</p>
                <a href="{{ route('home', ['q' => 'Pisang']) }}#menu" class="ttag text-decoration-none">Keripik Pisang</a>
                <a href="{{ route('home', ['q' => 'Ubi']) }}#menu" class="ttag text-decoration-none">Keripik Ubi</a>
                <a href="{{ route('home', ['q' => 'Tempe']) }}#menu" class="ttag text-decoration-none">Keripik Tempe</a>
                <a href="{{ route('home', ['q' => 'Basreng']) }}#menu" class="ttag text-decoration-none">Basreng</a>
            </div>
        </div>
    </div>

    {{-- FLASH MESSAGES --}}
    @if (session('success') || session('error') || session('status') || $errors->any())
        <div class="container mt-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('status'))
                <div class="alert alert-info alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                    <i class="fas fa-info-circle me-2"></i>{{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger rounded-4 shadow-sm" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="mt-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="fnm">Cem<span>mils</span></div>
                    <p class="fdesc">Toko online jajanan kekinian: keripik pisang lumer, keripik ubi crispy, keripik tempe daun jeruk, dan basreng kriuk. Pesan mudah dari ponsel!</p>
                    <div class="fsoc">
                        <a href="https://wa.me/{{ $globalWaNumber }}?text={{ rawurlencode('Halo Cemmils, saya mau bertanya.') }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="ftit">Navigasi Cepat</div>
                    <ul class="flinks ps-0">
                        <li><a href="{{ route('home') }}"><i class="fas fa-chevron-right"></i>Beranda</a></li>
                        <li><a href="{{ route('home') }}#menu"><i class="fas fa-chevron-right"></i>Katalog Produk</a></li>
                        <li><a href="{{ route('cart.index') }}"><i class="fas fa-chevron-right"></i>Keranjang</a></li>
                        @auth
                            <li><a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('orders.index') }}"><i class="fas fa-chevron-right"></i>{{ auth()->user()->isAdmin() ? 'Panel Admin' : 'Pesanan Saya' }}</a></li>
                        @else
                            <li><a href="{{ route('login') }}"><i class="fas fa-chevron-right"></i>Masuk Pelanggan</a></li>
                            <li><a href="{{ route('register') }}"><i class="fas fa-chevron-right"></i>Daftar Akun</a></li>
                        @endauth
                    </ul>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="ftit">Layanan &amp; Bantuan</div>
                    <div class="fci">
                        <div class="fciico"><i class="fab fa-whatsapp"></i></div>
                        <div class="fciinfo"><strong>WhatsApp Admin</strong>+{{ $globalWaNumber }}</div>
                    </div>
                    <div class="fci">
                        <div class="fciico"><i class="fas fa-truck"></i></div>
                        <div class="fciinfo"><strong>Pengiriman</strong>Antar wilayah terdekat &amp; ambil di tempat</div>
                    </div>
                    <div class="fci">
                        <div class="fciico"><i class="fas fa-credit-card"></i></div>
                        <div class="fciinfo"><strong>Pembayaran</strong>Transfer (unggah bukti) &amp; COD</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="fbot">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <p>&copy; {{ date('Y') }} <span>Cemmils</span>. Jajanan Kekinian.</p>
                    <div><a href="{{ route('home') }}">Beranda</a><a href="{{ route('home') }}#menu">Katalog</a></div>
                </div>
            </div>
        </div>
    </footer>

    {{-- Floating WhatsApp Button --}}
    <a href="https://wa.me/{{ $globalWaNumber }}?text={{ rawurlencode('Halo Cemmils, saya mau bertanya.') }}"
       target="_blank" rel="noopener noreferrer" class="wa-float-btn" aria-label="Chat Admin WhatsApp">
        <i class="fab fa-whatsapp fs-5"></i>
        <span class="d-none d-sm-inline">Chat Admin</span>
    </a>

    {{-- Back to top --}}
    <button id="btt" type="button" onclick="window.scrollTo({top:0,behavior:'smooth'})"><i class="fas fa-chevron-up"></i></button>

    <script src="{{ asset('ui_pelanggan/sarab/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('ui_pelanggan/sarab/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('ui_pelanggan/sarab/js/aos.js') }}"></script>
    <script src="{{ asset('ui_pelanggan/sarab/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('ui_pelanggan/sarab/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('ui_pelanggan/sarab/js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
