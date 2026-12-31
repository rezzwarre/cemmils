@extends('layouts.app')

@section('title', 'Pesanan Saya — Cemmils')

@section('content')
<div class="max-w-4xl mx-auto px-4 pt-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mb-6">Riwayat Pesanan Saya</h1>

    @if ($orders->isEmpty())
        <div class="bg-white rounded-3xl border border-stone-200 p-10 text-center">
            <p class="font-bold text-stone-800 text-lg">Belum ada pesanan</p>
            <p class="text-sm text-stone-500 mt-1">Yuk pesan jajanan Cemmils favoritmu sekarang.</p>
            <a href="{{ route('home') }}#katalog" class="inline-block mt-5 px-6 py-3 rounded-xl bg-amber-500 text-white font-bold text-sm">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($orders as $order)
                <a href="{{ route('orders.show', $order) }}" class="block bg-white rounded-2xl border border-stone-200 p-5 hover:shadow-md transition">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-extrabold text-stone-900">{{ $order->order_number }}</span>
                            <span class="text-xs text-stone-400 ml-2">{{ $order->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">
                            {{ $order->status_label }}
                        </span>
                    </div>
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-sm">
                        <span class="text-stone-600">
                            {{ $order->items->count() }} item &bull; {{ $order->payment_label }} &bull; {{ $order->delivery_label }}
                        </span>
                        <span class="font-extrabold text-amber-600 text-base">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
