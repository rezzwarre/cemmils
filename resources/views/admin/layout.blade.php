<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Cemmils')</title>

    <link rel="icon" type="image/png" href="{{ asset('ui_admin/assets/images/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('ui_admin/assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('ui_admin/assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('ui_admin/assets/libs/apexcharts/apexcharts.css') }}">
    <link rel="stylesheet" href="{{ asset('ui_admin/assets/libs/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('ui_admin/assets/css/main.css') }}">
    @stack('styles')
</head>
<body>
    {{-- Sidebar --}}
    <div class="sidebar-wrapper" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <i class="bi bi-asterisk"></i>
            <span>Cemmils Admin</span>
        </a>

        <div class="flex-grow-1 overflow-y-auto">
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Menu</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Toko</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.orders.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                            <i class="bi bi-receipt-cutoff"></i>
                            <span>Pesanan</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.products.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                            <i class="bi bi-box-seam"></i>
                            <span>Produk</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.categories.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i>
                            <span>Kategori</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.settings.edit') }}" class="sidebar-menu-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                            <i class="bi bi-gear"></i>
                            <span>Pengaturan</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Toko Publik</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('home') }}" class="sidebar-menu-link">
                            <i class="bi bi-shop"></i>
                            <span>Lihat Website</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="sidebar-profile">
            <img src="{{ asset('ui_admin/assets/images/avatar.png') }}" alt="Administrator" class="sidebar-profile-img">
            <div class="sidebar-profile-info">
                <div class="sidebar-profile-name">{{ auth()->user()->name ?? 'Admin Cemmils' }}</div>
                <div class="sidebar-profile-email">{{ auth()->user()->email ?? '' }}</div>
            </div>
        </div>
    </div>

    {{-- Main Wrapper --}}
    <div class="main-wrapper">
        <header class="navbar-custom">
            <div class="navbar-left">
                <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
                        id="desktop-sidebar-toggle" type="button" aria-label="Minimize Sidebar">
                    <i class="bi bi-chevron-bar-left"></i>
                </button>
                <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" type="button" aria-label="Toggle Navigation">
                    <i class="bi bi-list"></i>
                </button>

                <div class="dropdown ms-2">
                    <button class="btn-quick-action dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-plus-lg"></i>
                        <span>Aksi Cepat</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-quick-action">
                        <li class="dropdown-header">Pintasan Admin</li>
                        <li><a class="dropdown-item" href="{{ route('admin.products.create') }}"><i class="bi bi-box-seam"></i> Tambah Produk</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.categories.index') }}"><i class="bi bi-tags"></i> Kelola Kategori</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.orders.index') }}"><i class="bi bi-receipt"></i> Kelola Pesanan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('admin.settings.edit') }}"><i class="bi bi-gear"></i> Pengaturan Toko</a></li>
                    </ul>
                </div>
            </div>

            <div class="navbar-search-wrapper d-none d-md-flex">
                <form method="GET" action="{{ route('admin.orders.index') }}" class="d-flex w-100 align-items-center">
                    <input type="text" name="q" class="navbar-search-input" placeholder="Cari nomor pesanan atau pelanggan...">
                    <button class="navbar-search-btn" type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
                </form>
            </div>

            <div class="navbar-actions">
                <div class="dropdown ms-2">
                    <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ asset('ui_admin/assets/images/avatar.png') }}" alt="Profile" class="navbar-profile-img">
                        <span class="navbar-profile-name d-none d-md-inline">{{ auth()->user()->name ?? 'Administrator' }}</span>
                        <i class="bi bi-chevron-down navbar-profile-caret"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile">
                        <li class="dropdown-header">Halo, Admin!</li>
                        <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-shop"></i> Lihat Toko</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.settings.edit') }}"><i class="bi bi-gear"></i> Pengaturan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        @if (session('success') || session('error') || $errors->any())
            <div class="mb-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')

        <footer class="footer-custom">
            <div class="footer-left">
                <span class="footer-logo"><i class="bi bi-asterisk"></i> Cemmils Admin</span>
                <span class="footer-separator">|</span>
                <span class="footer-copy">&copy; {{ date('Y') }} Cemmils Toko Jajanan Kekinian</span>
            </div>
            <div class="footer-right">
                <ul class="footer-links">
                    <li><a href="{{ route('admin.dashboard') }}" class="footer-link">Dashboard</a></li>
                    <li><a href="{{ route('admin.orders.index') }}" class="footer-link">Pesanan</a></li>
                    <li><a href="{{ route('admin.products.index') }}" class="footer-link">Produk</a></li>
                </ul>
            </div>
        </footer>
    </div>

    <script src="{{ asset('ui_admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('ui_admin/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('ui_admin/assets/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script>
        document.getElementById('sidebar-toggle')?.addEventListener('click', () => {
            document.getElementById('sidebar')?.classList.toggle('show');
        });
        document.getElementById('desktop-sidebar-toggle')?.addEventListener('click', () => {
            document.body.classList.toggle('sidebar-collapsed');
        });
    </script>
    @stack('scripts')
</body>
</html>
