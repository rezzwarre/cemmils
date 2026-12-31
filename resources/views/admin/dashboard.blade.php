@extends('admin.layout')

@section('title', 'Dashboard Admin — Cemmils')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-stone-900">Dashboard &amp; Laporan Penjualan</h1>
        <p class="text-sm text-stone-500">Ringkasan operasional toko Cemmils.</p>
    </div>
    <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
        <select name="period" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-stone-300 bg-white text-sm font-semibold">
            <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Hari Ini</option>
            <option value="week" {{ $period === 'week' ? 'selected' : '' }}>7 Hari Terakhir</option>
            <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Bulan Ini</option>
            <option value="all" {{ $period === 'all' ? 'selected' : '' }}>Semua Waktu</option>
        </select>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl border border-stone-200 p-5">
        <span class="text-xs font-semibold text-stone-500">Perlu Konfirmasi</span>
        <div class="text-3xl font-extrabold text-sky-600 mt-1">{{ $pendingConfirmationCount }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-stone-200 p-5">
        <span class="text-xs font-semibold text-stone-500">Sedang Diproses</span>
        <div class="text-3xl font-extrabold text-blue-600 mt-1">{{ $processingCount }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-stone-200 p-5">
        <span class="text-xs font-semibold text-stone-500">Penjualan Selesai ({{ $completedOrdersCount }} order)</span>
        <div class="text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-stone-200 p-5">
        <span class="text-xs font-semibold text-stone-500">Produk Aktif</span>
        <div class="text-3xl font-extrabold text-amber-600 mt-1">{{ $activeProductsCount }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-stone-200 p-5">
        <h2 class="font-extrabold text-base text-stone-900 mb-4">Produk Terlaris (Pesanan Selesai)</h2>
        @if ($topProducts->isEmpty())
            <p class="text-sm text-stone-400">Belum ada penjualan selesai pada periode ini.</p>
        @else
            <ul class="space-y-3 text-sm">
                @foreach ($topProducts as $item)
                    <li class="flex items-center justify-between border-b border-stone-100 pb-2">
                        <div>
                            <div class="font-bold text-stone-800">{{ $item->product_name }}</div>
                            <div class="text-xs text-stone-500">{{ $item->total_qty }} pcs terjual</div>
                        </div>
                        <span class="font-bold text-emerald-700">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200 p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-extrabold text-base text-stone-900">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-amber-700 hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-stone-500 border-b border-stone-200">
                    <tr>
                        <th class="py-2">No. Pesanan</th>
                        <th class="py-2">Pelanggan</th>
                        <th class="py-2">Total</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($recentOrders as $order)
                        <tr>
                            <td class="py-2.5 font-bold">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-amber-700 hover:underline">{{ $order->order_number }}</a>
                            </td>
                            <td class="py-2.5">{{ $order->recipient_name }}</td>
                            <td class="py-2.5 font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="py-2.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
