@extends('admin.layout')

@section('title', 'Kelola Pesanan ' . $order->order_number . ' — Admin Cemmils')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-stone-500 hover:text-stone-800">&larr; Semua Pesanan</a>
            <h1 class="text-2xl font-extrabold text-stone-900 mt-1">{{ $order->order_number }}</h1>
            <p class="text-xs text-stone-500">{{ $order->created_at->format('d M Y, H:i') }} &bull; {{ $order->payment_label }} &bull; {{ $order->delivery_label }}</p>
        </div>
        <span class="px-4 py-1.5 rounded-full text-sm font-bold border {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            {{-- Payment Verification & Status Actions --}}
            <div class="bg-white rounded-2xl border border-stone-200 p-5 space-y-4">
                <h2 class="font-extrabold text-lg text-stone-900">Verifikasi &amp; Aksi Status</h2>

                @if ($order->payment_method === \App\Models\Order::PAYMENT_TRANSFER && $order->payments->isNotEmpty())
                    <div class="space-y-2">
                        <h3 class="text-xs font-bold uppercase text-stone-400">Bukti Pembayaran Pelanggan</h3>
                        @foreach ($order->payments as $payment)
                            <div class="p-3 rounded-xl bg-stone-50 border border-stone-200 flex items-center justify-between gap-3 text-sm">
                                <div>
                                    <div class="font-semibold">{{ $payment->proof_original_name }}</div>
                                    <div class="text-xs text-stone-500">{{ $payment->created_at->format('d M Y, H:i') }} &bull; Status: {{ strtoupper($payment->status) }}</div>
                                    @if ($payment->rejection_reason)
                                        <div class="text-xs text-rose-600 mt-1">Alasan tolak: {{ $payment->rejection_reason }}</div>
                                    @endif
                                </div>
                                <a href="{{ route('orders.proof.show', [$order, $payment]) }}" target="_blank"
                                   class="px-3 py-1.5 rounded-lg bg-stone-900 text-white text-xs font-bold shrink-0">
                                    Lihat Bukti
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="flex flex-wrap gap-3 pt-2">
                    @if ($order->status === \App\Models\Order::STATUS_AWAITING_CONFIRMATION)
                        <form method="POST" action="{{ route('admin.orders.approve-payment', $order) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm">
                                {{ $order->payment_method === \App\Models\Order::PAYMENT_COD ? 'Konfirmasi Pesanan COD (Diproses)' : 'Terima Pembayaran (Diproses)' }}
                            </button>
                        </form>
                    @endif

                    @if ($order->status === \App\Models\Order::STATUS_PROCESSING)
                        <form method="POST" action="{{ route('admin.orders.ready', $order) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm">
                                {{ $order->delivery_method === \App\Models\Order::DELIVERY_PICKUP ? 'Tandai Siap Diambil' : 'Tandai Sedang Diantar' }}
                            </button>
                        </form>
                    @endif
                </div>

                @if ($order->payment_method === \App\Models\Order::PAYMENT_TRANSFER && $order->status === \App\Models\Order::STATUS_AWAITING_CONFIRMATION)
                    <form method="POST" action="{{ route('admin.orders.reject-payment', $order) }}" class="pt-3 border-t border-stone-100 flex flex-col sm:flex-row gap-2">
                        @csrf
                        <input type="text" name="rejection_reason" required placeholder="Alasan penolakan (misal: nominal kurang / foto buram)"
                               class="flex-1 px-3.5 py-2 rounded-xl border border-stone-300 text-sm">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm shrink-0">
                            Tolak Bukti
                        </button>
                    </form>
                @endif

                @if (! in_array($order->status, [\App\Models\Order::STATUS_COMPLETED, \App\Models\Order::STATUS_CANCELLED], true))
                    <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" class="pt-3 border-t border-stone-100 flex flex-col sm:flex-row gap-2">
                        @csrf
                        <input type="text" name="cancel_reason" placeholder="Alasan pembatalan (opsional)"
                               class="flex-1 px-3.5 py-2 rounded-xl border border-stone-300 text-sm">
                        <button type="submit" class="px-4 py-2 rounded-xl border border-rose-300 text-rose-700 hover:bg-rose-50 font-bold text-sm shrink-0">
                            Batalkan Pesanan
                        </button>
                    </form>
                @endif
            </div>

            {{-- Order Items --}}
            <div class="bg-white rounded-2xl border border-stone-200 p-5">
                <h2 class="font-extrabold text-lg text-stone-900 mb-3">Item Pesanan</h2>
                <div class="divide-y divide-stone-100 text-sm">
                    @foreach ($order->items as $item)
                        <div class="py-2.5 flex justify-between">
                            <div>
                                <div class="font-bold">{{ $item->product_name }}</div>
                                <div class="text-xs text-stone-500">{{ $item->variant_label }} &times; {{ $item->quantity }}</div>
                            </div>
                            <div class="font-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="pt-3 mt-3 border-t border-stone-200 text-sm space-y-1">
                    <div class="flex justify-between text-stone-500"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-stone-500"><span>Ongkir</span><span>Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between font-extrabold text-base pt-1"><span>Total</span><span class="text-amber-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
                </div>
            </div>

            {{-- Notes --}}
            <div class="bg-white rounded-2xl border border-stone-200 p-5 space-y-4">
                <h2 class="font-extrabold text-lg text-stone-900">Catatan Pelanggan &amp; Balasan</h2>
                <div class="space-y-2.5">
                    @forelse ($order->notes as $note)
                        <div class="p-3 rounded-xl text-sm {{ $note->sender_role === 'admin' ? 'bg-amber-50 border border-amber-200 ml-6' : 'bg-stone-100 mr-6' }}">
                            <div class="flex justify-between text-xs text-stone-500 mb-1">
                                <span class="font-bold">{{ $note->sender_role === 'admin' ? 'Admin' : $order->recipient_name }}</span>
                                <span>{{ $note->created_at->format('d M, H:i') }}</span>
                            </div>
                            <p>{{ $note->message }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-stone-400">Belum ada catatan.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('admin.orders.reply-note', $order) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="message" required placeholder="Balas catatan pelanggan..." class="flex-1 px-3.5 py-2 rounded-xl border border-stone-300 text-sm">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-stone-900 text-white font-bold text-sm">Kirim</button>
                </form>
            </div>
        </div>

        <div class="space-y-5">
            <div class="bg-white rounded-2xl border border-stone-200 p-5 space-y-3 text-sm">
                <h2 class="font-extrabold text-base text-stone-900">Data Pelanggan &amp; Alamat</h2>
                <div>
                    <span class="text-xs text-stone-400 block">Penerima</span>
                    <span class="font-semibold">{{ $order->recipient_name }} ({{ $order->recipient_phone }})</span>
                </div>
                @if ($order->delivery_method === \App\Models\Order::DELIVERY_DELIVERY)
                    <div>
                        <span class="text-xs text-stone-400 block mb-1">Alamat Pengiriman</span>
                        @if ($order->canChangeAddress())
                            <form method="POST" action="{{ route('admin.orders.update-address', $order) }}" class="space-y-2">
                                @csrf
                                @method('PATCH')
                                <textarea name="shipping_address" rows="3" required class="w-full px-3 py-2 rounded-xl border border-stone-300 text-xs">{{ $order->shipping_address }}</textarea>
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-stone-900 text-white text-xs font-bold">Perbarui Alamat</button>
                            </form>
                        @else
                            <p class="text-stone-700">{{ $order->shipping_address }}</p>
                        @endif
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl border border-stone-200 p-5">
                <h2 class="font-extrabold text-base text-stone-900 mb-3">Log Status</h2>
                <ol class="space-y-3 text-xs border-l-2 border-amber-300 pl-3.5">
                    @foreach ($order->statusHistories as $history)
                        <li>
                            <div class="font-bold text-stone-900">{{ $history->status_label }}</div>
                            @if ($history->note)
                                <div class="text-stone-600">{{ $history->note }}</div>
                            @endif
                            <div class="text-stone-400">{{ $history->created_at->format('d M Y, H:i') }} &bull; {{ ucfirst($history->actor_role) }}</div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
