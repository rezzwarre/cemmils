@extends('layouts.app')

@section('title', 'Pesanan ' . $order->order_number . ' — Cemmils')

@section('content')
<div class="max-w-5xl mx-auto px-4 pt-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-stone-500 hover:text-amber-700">&larr; Semua Pesanan</a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">{{ $order->order_number }}</h1>
            <p class="text-xs text-stone-500 mt-0.5">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-4 py-1.5 rounded-full text-sm font-bold border {{ $order->status_badge_class }}">
                {{ $order->status_label }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            {{-- Payment & Upload Proof Section --}}
            @if ($order->payment_method === \App\Models\Order::PAYMENT_TRANSFER)
                <div class="bg-white rounded-2xl border border-stone-200 p-5 space-y-4">
                    <h2 class="font-extrabold text-lg text-stone-900">Pembayaran Transfer</h2>

                    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-sm text-amber-950 space-y-2">
                        <p class="leading-relaxed">
                            Unggah bukti transfer agar admin bisa mengonfirmasi pembayaranmu. Pastikan alamat tujuan sudah benar. Ada kendala atau perubahan? Tulis di kolom catatan pesanan supaya admin bisa memperbarui statusnya.
                        </p>
                        @if ($order->payment_deadline && $order->status === \App\Models\Order::STATUS_AWAITING_PAYMENT)
                            <p class="font-bold text-amber-800">
                                Batas bayar: {{ $order->payment_deadline->format('d M Y, H:i') }} WIB
                            </p>
                        @endif
                    </div>

                    <div class="p-4 rounded-xl bg-stone-50 border border-stone-200 text-sm">
                        <div class="font-bold text-stone-800 mb-1">Rekening / E-Wallet Tujuan:</div>
                        <pre class="whitespace-pre-wrap font-sans text-stone-700 leading-relaxed">{{ $bankAccounts }}</pre>
                        <div class="mt-2 pt-2 border-t border-stone-200 font-extrabold text-base text-amber-600">
                            Total Transfer: Rp {{ number_format($order->total, 0, ',', '.') }}
                        </div>
                    </div>

                    @if ($order->latestPayment && $order->latestPayment->status === \App\Models\Payment::STATUS_REJECTED)
                        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800">
                            <strong>Bukti sebelumnya ditolak:</strong> {{ $order->latestPayment->rejection_reason }}
                            <span class="block mt-1 text-xs">Silakan unggah ulang bukti transfer yang jelas.</span>
                        </div>
                    @endif

                    @if ($order->canUploadProof())
                        <form method="POST" action="{{ route('orders.upload-proof', $order) }}" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div>
                                <label for="proof" class="block text-sm font-semibold text-stone-700 mb-1">
                                    {{ $order->status === \App\Models\Order::STATUS_PROOF_REJECTED ? 'Unggah Ulang Bukti Transfer' : 'Unggah Bukti Transfer' }}
                                </label>
                                <input id="proof" type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" required
                                       class="block w-full text-sm text-stone-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-800 hover:file:bg-amber-100">
                                <span class="text-xs text-stone-400">Format JPG, PNG, atau PDF. Maksimal 5 MB.</span>
                            </div>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition">
                                Kirim Bukti Pembayaran
                            </button>
                        </form>
                    @endif

                    @if ($order->payments->isNotEmpty())
                        <div class="pt-3 border-t border-stone-100">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-2">Riwayat Unggahan Bukti</h3>
                            <ul class="space-y-2 text-sm">
                                @foreach ($order->payments as $payment)
                                    <li class="flex items-center justify-between p-2.5 rounded-xl bg-stone-50">
                                        <div>
                                            <span class="font-medium text-stone-800">{{ $payment->proof_original_name }}</span>
                                            <span class="text-xs text-stone-400 block">{{ $payment->created_at->format('d M Y, H:i') }} &bull; {{ strtoupper($payment->status) }}</span>
                                        </div>
                                        <a href="{{ route('orders.proof.show', [$order, $payment]) }}" target="_blank"
                                           class="px-3 py-1.5 rounded-lg bg-white border border-stone-200 text-xs font-semibold text-stone-700 hover:bg-stone-100">
                                            Lihat File
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @else
                <div class="bg-white rounded-2xl border border-stone-200 p-5">
                    <h2 class="font-extrabold text-lg text-stone-900">Pembayaran COD / Bayar di Tempat</h2>
                    <p class="text-sm text-stone-600 mt-1">Siapkan uang pas sebesar <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong> saat pesanan diterima atau diambil.</p>
                </div>
            @endif

            {{-- Confirm Received Action --}}
            @if ($order->status === \App\Models\Order::STATUS_READY_OR_DELIVERING)
                <div class="bg-indigo-50 border border-indigo-200 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-indigo-950">Pesanan sudah sampai / kamu terima?</h3>
                        <p class="text-xs text-indigo-800 mt-0.5">Klik tombol konfirmasi jika pesanan sudah diterima dengan baik.</p>
                    </div>
                    <form method="POST" action="{{ route('orders.confirm-received', $order) }}">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm transition shrink-0">
                            Pesanan Sudah Diterima
                        </button>
                    </form>
                </div>
            @endif

            {{-- Items --}}
            <div class="bg-white rounded-2xl border border-stone-200 p-5">
                <h2 class="font-extrabold text-lg text-stone-900 mb-4">Daftar Produk</h2>
                <div class="divide-y divide-stone-100">
                    @foreach ($order->items as $item)
                        <div class="py-3 flex items-center justify-between gap-3 text-sm">
                            <div>
                                <div class="font-bold text-stone-900">{{ $item->product_name }}</div>
                                <div class="text-xs text-stone-500">{{ $item->variant_label }} &bull; {{ $item->quantity }} &times; Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                            </div>
                            <div class="font-bold text-stone-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="pt-3 mt-3 border-t border-stone-200 space-y-1.5 text-sm">
                    <div class="flex justify-between text-stone-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <span>Ongkir</span>
                        <span>{{ $order->shipping_fee > 0 ? 'Rp ' . number_format($order->shipping_fee, 0, ',', '.') : 'Gratis' }}</span>
                    </div>
                    <div class="flex justify-between font-extrabold text-base text-stone-900 pt-1">
                        <span>Total</span>
                        <span class="text-amber-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Notes & Issues --}}
            <div class="bg-white rounded-2xl border border-stone-200 p-5 space-y-4">
                <h2 class="font-extrabold text-lg text-stone-900">Catatan &amp; Kendala Pesanan</h2>
                <div class="space-y-2.5 max-h-72 overflow-y-auto">
                    @forelse ($order->notes as $note)
                        <div class="p-3 rounded-xl text-sm {{ $note->sender_role === 'admin' ? 'bg-amber-50 border border-amber-200 ml-4' : 'bg-stone-100 mr-4' }}">
                            <div class="flex items-center justify-between text-xs text-stone-500 mb-1">
                                <span class="font-bold {{ $note->sender_role === 'admin' ? 'text-amber-800' : 'text-stone-700' }}">
                                    {{ $note->sender_role === 'admin' ? 'Admin Cemmils' : 'Kamu' }}
                                </span>
                                <span>{{ $note->created_at->format('d M, H:i') }}</span>
                            </div>
                            <p class="text-stone-800">{{ $note->message }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-stone-400">Belum ada catatan. Tulis di bawah jika ada koreksi alamat atau kendala.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('orders.notes.store', $order) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="message" required placeholder="Tulis pesan / koreksi alamat..."
                           class="flex-1 px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white font-semibold text-sm">
                        Kirim
                    </button>
                </form>
            </div>
        </div>

        {{-- Right Sidebar: Info & Timeline --}}
        <div class="space-y-5">
            <div class="bg-white rounded-2xl border border-stone-200 p-5 space-y-3 text-sm">
                <h2 class="font-extrabold text-base text-stone-900">Info Pengiriman</h2>
                <div>
                    <span class="text-xs text-stone-400 block">Penerima</span>
                    <span class="font-semibold text-stone-800">{{ $order->recipient_name }} ({{ $order->recipient_phone }})</span>
                </div>
                <div>
                    <span class="text-xs text-stone-400 block">Metode Terima</span>
                    <span class="font-semibold text-stone-800">{{ $order->delivery_label }}</span>
                </div>
                @if ($order->delivery_method === \App\Models\Order::DELIVERY_DELIVERY)
                    <div>
                        <span class="text-xs text-stone-400 block">Alamat Tujuan</span>
                        <span class="text-stone-700">{{ $order->shipping_address }}</span>
                    </div>
                @else
                    <div>
                        <span class="text-xs text-stone-400 block">Lokasi Ambil</span>
                        <span class="text-stone-700">{{ $storeAddress }}</span>
                    </div>
                @endif

                <a href="https://wa.me/{{ $globalWaNumber }}?text={{ rawurlencode('Halo Cemmils, saya mau cek pembayaran pesanan ' . $order->order_number . '.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="mt-3 w-full inline-flex items-center justify-center py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition">
                    Tanya Status Pembayaran (WhatsApp)
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200 p-5">
                <h2 class="font-extrabold text-base text-stone-900 mb-3">Riwayat Status</h2>
                <ol class="space-y-3 text-xs border-l-2 border-amber-200 pl-3.5">
                    @foreach ($order->statusHistories as $history)
                        <li>
                            <div class="font-bold text-stone-900">{{ $history->status_label }}</div>
                            @if ($history->note)
                                <div class="text-stone-600 mt-0.5">{{ $history->note }}</div>
                            @endif
                            <div class="text-stone-400 mt-0.5">
                                {{ $history->created_at->format('d M Y, H:i') }} &bull; {{ ucfirst($history->actor_role) }}
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
