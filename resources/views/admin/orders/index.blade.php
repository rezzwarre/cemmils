@extends('admin.layout')

@section('title', 'Kelola Pesanan — Admin Cemmils')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-stone-900">Kelola Pesanan</h1>
        <p class="text-sm text-stone-500">Saring pesanan per status, verifikasi bukti bayar, dan perbarui pengiriman.</p>
    </div>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $search }}" placeholder="No. pesanan / nama..." class="px-3.5 py-2 rounded-xl border border-stone-300 bg-white text-sm">
        <select name="status" class="px-3.5 py-2 rounded-xl border border-stone-300 bg-white text-sm">
            <option value="">Semua Status</option>
            @foreach ($statuses as $key => $label)
                <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-stone-900 text-white text-sm font-bold">Filter</button>
    </form>
</div>

<div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 text-xs text-stone-500 border-b border-stone-200">
                <tr>
                    <th class="px-4 py-3">No. Pesanan</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Metode</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($orders as $order)
                    <tr>
                        <td class="px-4 py-3 font-bold text-stone-900">
                            {{ $order->order_number }}
                            <span class="block text-xs font-normal text-stone-400">{{ $order->created_at->format('d M Y, H:i') }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-semibold">{{ $order->recipient_name }}</div>
                            <div class="text-xs text-stone-500">{{ $order->recipient_phone }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <div class="font-semibold">{{ strtoupper($order->payment_method) }}</div>
                            <div class="text-stone-500">{{ $order->delivery_label }}</div>
                        </td>
                        <td class="px-4 py-3 font-bold text-amber-600">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="inline-block px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold">
                                Kelola
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-stone-400">Tidak ada pesanan ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection
