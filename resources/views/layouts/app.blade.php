<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cemmils — Jajanan Kekinian Renyah & Nagih')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="bg-amber-50/40 text-stone-800 min-h-screen flex flex-col antialiased">
    {{-- Top Navigation --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-amber-100 shadow-xs">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <span class="w-9 h-9 rounded-xl bg-amber-500 text-white font-extrabold flex items-center justify-center text-lg shadow-sm">C</span>
                <div class="leading-tight">
                    <span class="font-extrabold text-lg tracking-tight text-stone-900 block">Cemmils</span>
                    <span class="text-[11px] text-amber-700 font-medium hidden sm:block">Jajanan Kekinian</span>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3 text-sm font-medium">
                <a href="{{ route('home') }}#katalog" class="px-2.5 py-1.5 rounded-lg text-stone-600 hover:text-amber-700 hover:bg-amber-50 hidden sm:inline-block">Katalog</a>

                <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-amber-50 text-amber-900 hover:bg-amber-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="hidden sm:inline">Keranjang</span>
                    @if ($globalCartCount > 0)
                        <span class="inline-flex items-center justify-center min-w-5 h-5 px-1.5 text-xs font-bold text-white bg-amber-600 rounded-full">{{ $globalCartCount }}</span>
                    @endif
                </a>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-xl bg-stone-900 text-white hover:bg-stone-800 transition text-xs sm:text-sm font-semibold">
                            Panel Admin
                        </a>
                    @else
                        <a href="{{ route('orders.index') }}" class="px-3 py-2 rounded-xl text-stone-700 hover:bg-stone-100 transition">
                            Pesanan Saya
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded-xl text-stone-500 hover:text-rose-600 hover:bg-rose-50 transition">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 rounded-xl text-stone-700 hover:bg-stone-100 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="px-3.5 py-2 rounded-xl bg-amber-500 text-white font-semibold hover:bg-amber-600 transition shadow-xs">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if (session('success') || session('error') || session('status') || $errors->any())
        <div class="max-w-6xl w-full mx-auto px-4 mt-4 space-y-2">
            @if (session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('status'))
                <div class="p-3.5 rounded-xl bg-sky-50 border border-sky-200 text-sky-800 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif
            @if (session('error'))
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-stone-900 text-stone-300 mt-16">
        <div class="max-w-6xl mx-auto px-4 py-10 grid grid-cols-1 sm:grid-cols-3 gap-8 text-sm">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-8 h-8 rounded-lg bg-amber-500 text-white font-extrabold flex items-center justify-center">C</span>
                    <span class="font-bold text-white text-base">Cemmils</span>
                </div>
                <p class="text-stone-400 leading-relaxed">Jajanan kekinian renyah dan nagih: keripik pisang, keripik ubi, keripik tempe, dan basreng daun jeruk.</p>
            </div>
            <div>
                <h3 class="font-semibold text-white mb-2">Layanan Pelanggan</h3>
                <ul class="space-y-1.5 text-stone-400">
                    <li>Antar wilayah terdekat &amp; ambil di tempat</li>
                    <li>Pembayaran Transfer &amp; COD</li>
                    <li>Konfirmasi bukti bayar maks. 1×24 jam</li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold text-white mb-2">Butuh Bantuan?</h3>
                <p class="text-stone-400 mb-3">Tanya produk atau status pesanan langsung lewat WhatsApp admin.</p>
                <a href="https://wa.me/{{ $globalWaNumber }}?text={{ rawurlencode('Halo Cemmils, saya mau bertanya.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition">
                    Chat Admin WhatsApp
                </a>
            </div>
        </div>
        <div class="border-t border-stone-800 text-center py-4 text-xs text-stone-500">
            &copy; {{ date('Y') }} Cemmils. Semua hak dilindungi.
        </div>
    </footer>

    {{-- Floating WhatsApp Button (All Pages) --}}
    <a href="https://wa.me/{{ $globalWaNumber }}?text={{ rawurlencode('Halo Cemmils, saya mau bertanya.') }}"
       target="_blank" rel="noopener noreferrer"
       aria-label="Chat admin lewat WhatsApp"
       class="fixed bottom-5 right-5 z-50 inline-flex items-center gap-2 px-4 py-3 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm shadow-lg transition hover:scale-105">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.031-1.313-5.016-4.375-5.172-4.578-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.531c.281-.313.609-.391.813-.391.203 0 .406 0 .578.016.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.297.5-.156.172-.313.391-.453.531-.156.156-.313.328-.141.641.172.313.781 1.281 1.672 2.078 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.766-.891.969-1.203.203-.313.406-.266.688-.156.281.109 1.781.844 2.094 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438z"/>
        </svg>
        <span class="hidden sm:inline">Chat Admin</span>
    </a>
</body>
</html>
