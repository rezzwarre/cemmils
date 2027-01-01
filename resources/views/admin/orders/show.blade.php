@extends('admin.layout')

@section('title', 'Kelola Pesanan ' . $order->order_number . ' — Admin Cemmils')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('admin.orders.index') }}" class="text-decoration-none small">&larr; Semua Pesanan</a>
        <h1 class="page-title mt-1">{{ $order->order_number }}</h1>
        <p class="page-subtitle">{{ $order->created_at->format('d M Y, H:i') }} &bull; {{ $order->payment_label }} &bull; {{ $order->delivery_label }}</p>
    </div>
    <span class="badge bg-warning-subtle text-dark border fs-6 px-3 py-2">{{ $order->status_label }}</span>
</div>

<div class="row g-4">
    <div class="col-lg-8 d-flex flex-column gap-4">
        {{-- Verifikasi & Aksi Status --}}
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Verifikasi &amp; Aksi Status</h5>

            @if ($order->payment_method === \App\Models\Order::PAYMENT_TRANSFER && $order->payments->isNotEmpty())
                <div class="mb-3">
                    <div class="small fw-bold text-muted text-uppercase mb-2">Bukti Pembayaran Pelanggan</div>
                    <div class="d-flex flex-column gap-2">
                        @foreach ($order->payments as $payment)
                            <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center gap-3 small">
                                <div>
                                    <div class="fw-semibold">{{ $payment->proof_original_name }}</div>
                                    <div class="text-muted">{{ $payment->created_at->format('d M Y, H:i') }} &bull; Status: {{ strtoupper($payment->status) }}</div>
                                    @if ($payment->rejection_reason)
                                        <div class="text-danger mt-1">Alasan tolak: {{ $payment->rejection_reason }}</div>
                                    @endif
                                </div>
                                <a href="{{ route('orders.proof.show', [$order, $payment]) }}" target="_blank" class="btn btn-sm btn-dark flex-shrink-0">Lihat Bukti</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="d-flex flex-wrap gap-2 mb-3">
                @if ($order->status === \App\Models\Order::STATUS_AWAITING_CONFIRMATION)
                    <form method="POST" action="{{ route('admin.orders.approve-payment', $order) }}">
                        @csrf
                        <button type="submit" class="btn btn-success fw-semibold">
                            {{ $order->payment_method === \App\Models\Order::PAYMENT_COD ? 'Konfirmasi Pesanan COD (Diproses)' : 'Terima Pembayaran (Diproses)' }}
                        </button>
                    </form>
                @endif

                @if ($order->status === \App\Models\Order::STATUS_PROCESSING)
                    <form method="POST" action="{{ route('admin.orders.ready', $order) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary fw-semibold">
                            {{ $order->delivery_method === \App\Models\Order::DELIVERY_PICKUP ? 'Tandai Siap Diambil' : 'Tandai Sedang Diantar' }}
                        </button>
                    </form>
                @endif
            </div>

            @if ($order->payment_method === \App\Models\Order::PAYMENT_TRANSFER && $order->status === \App\Models\Order::STATUS_AWAITING_CONFIRMATION)
                <form method="POST" action="{{ route('admin.orders.reject-payment', $order) }}" class="pt-3 border-top d-flex flex-column flex-sm-row gap-2 mb-3">
                    @csrf
                    <input type="text" name="rejection_reason" required placeholder="Alasan penolakan (misal: nominal kurang / foto buram)" class="form-control">
                    <button type="submit" class="btn btn-danger flex-shrink-0">Tolak Bukti</button>
                </form>
            @endif

            @if (! in_array($order->status, [\App\Models\Order::STATUS_COMPLETED, \App\Models\Order::STATUS_CANCELLED], true))
                <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" class="pt-3 border-top d-flex flex-column flex-sm-row gap-2">
                    @csrf
                    <input type="text" name="cancel_reason" placeholder="Alasan pembatalan (opsional)" class="form-control">
                    <button type="submit" class="btn btn-outline-danger flex-shrink-0">Batalkan Pesanan</button>
                </form>
            @endif
        </div>

        {{-- Item Pesanan --}}
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Item Pesanan</h5>
            @foreach ($order->items as $item)
                <div class="py-2 border-bottom d-flex justify-content-between small">
                    <div>
                        <div class="fw-bold">{{ $item->product_name }}</div>
                        <span class="text-muted">{{ $item->variant_label }} &times; {{ $item->quantity }}</span>
                    </div>
                    <div class="fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                </div>
            @endforeach
            <div class="pt-3 small d-flex flex-column gap-1">
                <div class="d-flex justify-content-between text-muted"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                <div class="d-flex justify-content-between text-muted"><span>Ongkir</span><span>Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</span></div>
                <div class="d-flex justify-content-between fw-bold fs-6 pt-2"><span>Total</span><span class="text-success">Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
            </div>
        </div>

        {{-- Catatan --}}
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Catatan Pelanggan &amp; Balasan</h5>
            <div class="d-flex flex-column gap-2 mb-3">
                @forelse ($order->notes as $note)
                    <div class="p-3 rounded-3 small {{ $note->sender_role === 'admin' ? 'bg-warning-subtle ms-4' : 'bg-light me-4' }}">
                        <div class="d-flex justify-content-between text-muted mb-1" style="font-size:.75rem;">
                            <strong>{{ $note->sender_role === 'admin' ? 'Admin' : $order->recipient_name }}</strong>
                            <span>{{ $note->created_at->format('d M, H:i') }}</span>
                        </div>
                        <p class="mb-0">{{ $note->message }}</p>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada catatan.</p>
                @endforelse
            </div>
            <form method="POST" action="{{ route('admin.orders.reply-note', $order) }}" class="d-flex gap-2">
                @csrf
                <input type="text" name="message" required placeholder="Balas catatan pelanggan..." class="form-control">
                <button type="submit" class="btn btn-dark">Kirim</button>
            </form>
        </div>
    </div>

    <div class="col-lg-4 d-flex flex-column gap-4">
        <div class="card p-4 small">
            <h6 class="fw-bold mb-3">Data Pelanggan &amp; Alamat</h6>
            <div class="mb-3">
                <span class="text-muted d-block">Penerima</span>
                <strong>{{ $order->recipient_name }} ({{ $order->recipient_phone }})</strong>
            </div>
            @if ($order->delivery_method === \App\Models\Order::DELIVERY_DELIVERY)
                <div>
                    <span class="text-muted d-block mb-1">Alamat Pengiriman</span>
                    @if ($order->canChangeAddress())
                        <form method="POST" action="{{ route('admin.orders.update-address', $order) }}" class="d-flex flex-column gap-2">
                            @csrf
                            @method('PATCH')
                            <textarea name="shipping_address" rows="3" required class="form-control form-control-sm">{{ $order->shipping_address }}</textarea>
                            <button type="submit" class="btn btn-sm btn-dark">Perbarui Alamat</button>
                        </form>
                    @else
                        <p class="mb-0">{{ $order->shipping_address }}</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="card p-4">
            <h6 class="fw-bold mb-3">Log Status</h6>
            <ul class="list-unstyled small border-start border-2 border-success ps-3 mb-0 d-flex flex-column gap-3">
                @foreach ($order->statusHistories as $history)
                    <li>
                        <div class="fw-bold">{{ $history->status_label }}</div>
                        @if ($history->note)
                            <div class="text-muted">{{ $history->note }}</div>
                        @endif
                        <div class="text-muted" style="font-size:.72rem;">{{ $history->created_at->format('d M Y, H:i') }} &bull; {{ ucfirst($history->actor_role) }}</div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
