@extends('layouts.app')

@section('title', 'Pesanan Saya — Cemmils')

@section('content')
<section class="py-5">
    <div class="container">
        <span class="slbl">Riwayat Transaksi</span>
        <h1 class="h2 fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Pesanan Saya</h1>

        @if ($orders->isEmpty())
            <div class="cemmils-card p-5 text-center">
                <h5 class="fw-bold">Belum ada pesanan</h5>
                <p class="text-muted small mb-4">Yuk pesan jajanan Cemmils favoritmu sekarang.</p>
                <a href="{{ route('home') }}#menu" class="btn-red text-decoration-none">Mulai Belanja</a>
            </div>
        @else
            <div class="d-flex flex-column gap-3">
                @foreach ($orders as $order)
                    <a href="{{ route('orders.show', $order) }}" class="text-decoration-none text-dark">
                        <div class="cemmils-card p-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <div>
                                    <span class="fw-bold">{{ $order->order_number }}</span>
                                    <small class="text-muted ms-2">{{ $order->created_at->format('d M Y, H:i') }}</small>
                                </div>
                                <span class="badge rounded-pill px-3 py-2 bg-light text-dark border">{{ $order->status_label }}</span>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                                <span class="text-muted">{{ $order->items->count() }} item &bull; {{ $order->payment_label }} &bull; {{ $order->delivery_label }}</span>
                                <span class="fw-bold fs-6" style="color:var(--primary);">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
