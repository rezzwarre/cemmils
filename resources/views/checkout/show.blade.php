@extends('layouts.app')

@section('title', 'Checkout — Cemmils')

@section('content')
<div class="max-w-4xl mx-auto px-4 pt-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mb-6">Checkout Pesanan</h1>

    <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white rounded-2xl border border-stone-200 p-5 space-y-4">
                <h2 class="font-bold text-lg text-stone-900">1. Data Penerima</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="recipient_name" class="block text-sm font-semibold text-stone-700 mb-1">Nama Penerima</label>
                        <input id="recipient_name" type="text" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" required
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                    </div>
                    <div>
                        <label for="recipient_phone" class="block text-sm font-semibold text-stone-700 mb-1">Nomor HP (WhatsApp)</label>
                        <input id="recipient_phone" type="text" name="recipient_phone" value="{{ old('recipient_phone', auth()->user()->phone) }}" required
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200 p-5 space-y-4">
                <h2 class="font-bold text-lg text-stone-900">2. Cara Terima Pesanan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="delivery_method" value="delivery" class="peer sr-only delivery-radio"
                               {{ old('delivery_method', 'delivery') === 'delivery' ? 'checked' : '' }}>
                        <div class="p-4 rounded-xl border border-stone-200 peer-checked:border-amber-500 peer-checked:bg-amber-50/70 transition">
                            <div class="font-bold text-sm text-stone-900">Diantar (Wilayah Terdekat)</div>
                            <div class="text-xs text-stone-500 mt-1">Ongkir flat Rp {{ number_format($shippingFee, 0, ',', '.') }}</div>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="delivery_method" value="pickup" class="peer sr-only delivery-radio"
                               {{ old('delivery_method') === 'pickup' ? 'checked' : '' }}>
                        <div class="p-4 rounded-xl border border-stone-200 peer-checked:border-amber-500 peer-checked:bg-amber-50/70 transition">
                            <div class="font-bold text-sm text-stone-900">Ambil di Tempat</div>
                            <div class="text-xs text-emerald-700 font-semibold mt-1">Gratis Ongkir</div>
                        </div>
                    </label>
                </div>

                <div id="address-box">
                    <label for="shipping_address" class="block text-sm font-semibold text-stone-700 mb-1">Alamat Pengiriman Lengkap</label>
                    <textarea id="shipping_address" name="shipping_address" rows="3"
                              placeholder="Nama jalan, nomor rumah, patokan terdekat..."
                              class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">{{ old('shipping_address') }}</textarea>
                </div>

                <div id="pickup-info" class="hidden p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                    <strong>Alamat Pengambilan:</strong> {{ $storeAddress }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200 p-5 space-y-4">
                <h2 class="font-bold text-lg text-stone-900">3. Metode Pembayaran</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="transfer" class="peer sr-only"
                               {{ old('payment_method', 'transfer') === 'transfer' ? 'checked' : '' }}>
                        <div class="p-4 rounded-xl border border-stone-200 peer-checked:border-amber-500 peer-checked:bg-amber-50/70 transition">
                            <div class="font-bold text-sm text-stone-900">Transfer Bank / E-Wallet</div>
                            <div class="text-xs text-stone-500 mt-1">Unggah bukti bayar maks. 24 jam</div>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="cod" class="peer sr-only"
                               {{ old('payment_method') === 'cod' ? 'checked' : '' }}>
                        <div class="p-4 rounded-xl border border-stone-200 peer-checked:border-amber-500 peer-checked:bg-amber-50/70 transition">
                            <div class="font-bold text-sm text-stone-900">COD / Bayar di Tempat</div>
                            <div class="text-xs text-stone-500 mt-1">Bayar saat menerima atau mengambil</div>
                        </div>
                    </label>
                </div>

                <div>
                    <label for="note" class="block text-sm font-semibold text-stone-700 mb-1">Catatan Pesanan (Opsional)</label>
                    <input id="note" type="text" name="note" value="{{ old('note') }}" placeholder="Misal: titip di satpam atau level pedas"
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-5 h-fit space-y-4">
            <h2 class="font-extrabold text-lg text-stone-900">Ringkasan Pesanan</h2>
            <div class="space-y-2.5 text-sm border-b border-stone-100 pb-4">
                @foreach ($items as $item)
                    <div class="flex justify-between gap-2">
                        <span class="text-stone-600">{{ $item['product']->name }} ({{ $item['variant']->label }}) &times; {{ $item['quantity'] }}</span>
                        <span class="font-semibold text-stone-900 shrink-0">Rp {{ number_format($item['line_total'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-stone-500">Subtotal</span>
                    <span class="font-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-500">Ongkir</span>
                    <span id="summary-shipping" class="font-semibold">Rp {{ number_format($shippingFee, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-base font-extrabold text-stone-900 pt-2 border-t border-stone-100">
                    <span>Total Bayar</span>
                    <span id="summary-total" class="text-amber-600">Rp {{ number_format($subtotal + $shippingFee, 0, ',', '.') }}</span>
                </div>
            </div>
            <button type="submit" class="w-full py-3.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition shadow-sm">
                Buat Pesanan Sekarang
            </button>
        </div>
    </form>
</div>

<script>
const subtotal = {{ $subtotal }};
const shippingRate = {{ $shippingFee }};
const addressBox = document.getElementById('address-box');
const pickupInfo = document.getElementById('pickup-info');
const summaryShipping = document.getElementById('summary-shipping');
const summaryTotal = document.getElementById('summary-total');

function syncDeliveryUI() {
    const selected = document.querySelector('.delivery-radio:checked')?.value || 'delivery';
    const isPickup = selected === 'pickup';
    addressBox.classList.toggle('hidden', isPickup);
    pickupInfo.classList.toggle('hidden', !isPickup);
    const fee = isPickup ? 0 : shippingRate;
    summaryShipping.textContent = fee === 0 ? 'Gratis' : 'Rp ' + fee.toLocaleString('id-ID');
    summaryTotal.textContent = 'Rp ' + (subtotal + fee).toLocaleString('id-ID');
}

document.querySelectorAll('.delivery-radio').forEach((r) => r.addEventListener('change', syncDeliveryUI));
syncDeliveryUI();
</script>
@endsection
