@extends('layouts.app')

@section('title', 'Pesanan ' . $order->order_number . ' — Cemmils')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <a href="{{ route('orders.index') }}" class="text-decoration-none small fw-semibold" style="color:var(--primary);">&larr; Semua Pesanan</a>
                <h1 class="h2 fw-bold mt-1 mb-0" style="font-family: 'Playfair Display', serif;">{{ $order->order_number }}</h1>
                <small class="text-muted">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }}</small>
            </div>
            <span class="badge rounded-pill px-4 py-2 fs-6 bg-warning-subtle text-dark border">{{ $order->status_label }}</span>
        </div>

        <div class="row g-4">
            <div class="col-lg-8 d-flex flex-column gap-4">
                {{-- Pembayaran --}}
                @if ($order->payment_method === \App\Models\Order::PAYMENT_TRANSFER)
                    <div class="cemmils-card p-4">
                        <h5 class="fw-bold mb-3">Pembayaran Transfer</h5>
                        <div class="alert alert-warning rounded-4 small">
                            <p class="mb-2">Unggah bukti transfer agar admin bisa mengonfirmasi pembayaranmu. Pastikan alamat tujuan sudah benar. Ada kendala atau perubahan? Tulis di kolom catatan pesanan supaya admin bisa memperbarui statusnya.</p>
                            @if ($order->payment_deadline && $order->status === \App\Models\Order::STATUS_AWAITING_PAYMENT)
                                <strong class="d-block">Batas bayar: {{ $order->payment_deadline->format('d M Y, H:i') }} WIB</strong>
                            @endif
                        </div>

                        <div class="p-3 rounded-4 bg-light border mb-3 small">
                            <div class="fw-bold mb-1">Rekening / E-Wallet Tujuan:</div>
                            <pre class="mb-2" style="white-space:pre-wrap;font-family:inherit;">{{ $bankAccounts }}</pre>
                            <div class="fw-bold fs-6 pt-2 border-top" style="color:var(--primary);">
                                Total Transfer: Rp {{ number_format($order->total, 0, ',', '.') }}
                            </div>
                        </div>

                        @if ($order->latestPayment && $order->latestPayment->status === \App\Models\Payment::STATUS_REJECTED)
                            <div class="alert alert-danger rounded-4 small">
                                <strong>Bukti sebelumnya ditolak:</strong> {{ $order->latestPayment->rejection_reason }}
                                <span class="d-block mt-1">Silakan unggah ulang bukti transfer yang jelas.</span>
                            </div>
                        @endif

                        @if ($order->canUploadProof())
                            <form method="POST" action="{{ route('orders.upload-proof', $order) }}" enctype="multipart/form-data" class="mb-3">
                                @csrf
                                <label for="proof" class="flbl">{{ $order->status === \App\Models\Order::STATUS_PROOF_REJECTED ? 'Unggah Ulang Bukti Transfer' : 'Unggah Bukti Transfer' }}</label>
                                <input id="proof" type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" required class="form-control mb-1">
                                <small class="text-muted d-block mb-3">Format JPG, PNG, atau PDF. Maksimal 5 MB.</small>
                                <button type="submit" class="btn-red border-0">Kirim Bukti Pembayaran</button>
                            </form>
                        @endif

                        @if ($order->payments->isNotEmpty())
                            <div class="pt-3 border-top">
                                <div class="small fw-bold text-muted mb-2">Riwayat Unggahan Bukti</div>
                                <div class="d-flex flex-column gap-2">
                                    @foreach ($order->payments as $payment)
                                        <div class="p-2 px-3 rounded-3 bg-light d-flex justify-content-between align-items-center small">
                                            <div>
                                                <div class="fw-semibold">{{ $payment->proof_original_name }}</div>
                                                <span class="text-muted">{{ $payment->created_at->format('d M Y, H:i') }} &bull; {{ strtoupper($payment->status) }}</span>
                                            </div>
                                            <a href="{{ route('orders.proof.show', [$order, $payment]) }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill">Lihat File</a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="cemmils-card p-4">
                        <h5 class="fw-bold mb-2">Pembayaran COD / Bayar di Tempat</h5>
                        <p class="text-muted small mb-0">Siapkan uang pas sebesar <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong> saat pesanan diterima atau diambil.</p>
                    </div>
                @endif

                {{-- Konfirmasi Diterima --}}
                @if ($order->status === \App\Models\Order::STATUS_READY_OR_DELIVERING)
                    <div class="alert alert-primary rounded-4 d-flex flex-wrap justify-content-between align-items-center gap-3 p-4">
                        <div>
                            <h6 class="fw-bold mb-1">Pesanan sudah sampai / kamu terima?</h6>
                            <small>Klik tombol konfirmasi jika pesanan sudah diterima dengan baik.</small>
                        </div>
                        <form method="POST" action="{{ route('orders.confirm-received', $order) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Pesanan Sudah Diterima</button>
                        </form>
                    </div>
                @endif

                {{-- Daftar Produk --}}
                <div class="cemmils-card p-4">
                    <h5 class="fw-bold mb-3">Daftar Produk</h5>
                    <div class="divide-y">
                        @foreach ($order->items as $item)
                            <div class="py-2 border-bottom d-flex justify-content-between align-items-center small">
                                <div>
                                    <div class="fw-bold">{{ $item->product_name }}</div>
                                    <span class="text-muted">{{ $item->variant_label }} &bull; {{ $item->quantity }} &times; Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                </div>
                                <div class="fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                            </div>
                        @endforeach
                    </div>
                    <div class="pt-3 small d-flex flex-column gap-1">
                        <div class="d-flex justify-content-between text-muted"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                        <div class="d-flex justify-content-between text-muted"><span>Ongkir</span><span>{{ $order->shipping_fee > 0 ? 'Rp ' . number_format($order->shipping_fee, 0, ',', '.') : 'Gratis' }}</span></div>
                        <div class="d-flex justify-content-between fw-bold fs-6 pt-2"><span>Total</span><span style="color:var(--primary);">Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
                    </div>
                </div>

                {{-- Catatan --}}
                <div class="cemmils-card p-4">
                    <h5 class="fw-bold mb-3">Catatan &amp; Kendala Pesanan</h5>
                    <div class="d-flex flex-column gap-2 mb-3">
                        @forelse ($order->notes as $note)
                            <div class="p-3 rounded-3 small {{ $note->sender_role === 'admin' ? 'bg-warning-subtle ms-4' : 'bg-light me-4' }}">
                                <div class="d-flex justify-content-between text-muted mb-1" style="font-size:.75rem;">
                                    <strong>{{ $note->sender_role === 'admin' ? 'Admin Cemmils' : 'Kamu' }}</strong>
                                    <span>{{ $note->created_at->format('d M, H:i') }}</span>
                                </div>
                                <p class="mb-0">{{ $note->message }}</p>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">Belum ada catatan. Tulis di bawah jika ada koreksi alamat atau kendala.</p>
                        @endforelse
                    </div>
                    <form method="POST" action="{{ route('orders.notes.store', $order) }}" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="message" required placeholder="Tulis pesan / koreksi alamat..." class="fctrl">
                        <button type="submit" class="btn btn-dark rounded-pill px-4 fw-semibold">Kirim</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-4 d-flex flex-column gap-4">
                <div class="cemmils-card p-4 small">
                    <h6 class="fw-bold mb-3">Info Pengiriman</h6>
                    <div class="mb-2"><span class="text-muted d-block">Penerima</span><strong>{{ $order->recipient_name }} ({{ $order->recipient_phone }})</strong></div>
                    <div class="mb-2"><span class="text-muted d-block">Metode Terima</span><strong>{{ $order->delivery_label }}</strong></div>
                    @if ($order->delivery_method === \App\Models\Order::DELIVERY_DELIVERY)
                        <div class="mb-3"><span class="text-muted d-block">Alamat Tujuan</span>{{ $order->shipping_address }}</div>
                    @else
                        <div class="mb-3"><span class="text-muted d-block">Lokasi Ambil</span>{{ $storeAddress }}</div>
                    @endif

                    <a href="https://wa.me/{{ $globalWaNumber }}?text={{ rawurlencode('Halo Cemmils, saya mau cek pembayaran pesanan ' . $order->order_number . '.') }}"
                       target="_blank" rel="noopener noreferrer" class="btn btn-success w-100 rounded-pill fw-semibold">
                        <i class="fab fa-whatsapp me-1"></i> Tanya Status Pembayaran
                    </a>
                </div>

                <div class="cemmils-card p-4">
                    <h6 class="fw-bold mb-3">Riwayat Status</h6>
                    <ul class="list-unstyled small border-start border-2 border-warning ps-3 mb-0 d-flex flex-column gap-3">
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
    </div>
</section>
@endsection
