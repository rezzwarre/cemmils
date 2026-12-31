<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Cemmils')</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen flex flex-col">
    <header class="bg-stone-900 text-white border-b border-stone-800">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="font-extrabold text-lg text-amber-400">Admin Cemmils</a>
                <nav class="flex items-center gap-1 sm:gap-2 text-sm font-medium">
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg hover:bg-stone-800 {{ request()->routeIs('admin.dashboard') ? 'bg-stone-800 text-amber-400' : 'text-stone-300' }}">Dashboard</a>
                    <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 rounded-lg hover:bg-stone-800 {{ request()->routeIs('admin.orders.*') ? 'bg-stone-800 text-amber-400' : 'text-stone-300' }}">Pesanan</a>
                    <a href="{{ route('admin.products.index') }}" class="px-3 py-1.5 rounded-lg hover:bg-stone-800 {{ request()->routeIs('admin.products.*') ? 'bg-stone-800 text-amber-400' : 'text-stone-300' }}">Produk</a>
                    <a href="{{ route('admin.categories.index') }}" class="px-3 py-1.5 rounded-lg hover:bg-stone-800 {{ request()->routeIs('admin.categories.*') ? 'bg-stone-800 text-amber-400' : 'text-stone-300' }}">Kategori</a>
                    <a href="{{ route('admin.settings.edit') }}" class="px-3 py-1.5 rounded-lg hover:bg-stone-800 {{ request()->routeIs('admin.settings.*') ? 'bg-stone-800 text-amber-400' : 'text-stone-300' }}">Pengaturan</a>
                </nav>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('home') }}" class="text-stone-300 hover:text-white hidden sm:inline">Lihat Toko</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-stone-800 hover:bg-rose-600 text-xs font-semibold transition">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    @if (session('success') || session('error') || $errors->any())
        <div class="max-w-7xl w-full mx-auto px-4 mt-4 space-y-2">
            @if (session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-8">
        @yield('content')
    </main>
</body>
</html>
