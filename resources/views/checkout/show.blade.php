@extends('layouts.app')

@section('title', 'Checkout — Cemmils')

@section('content')
<section class="py-5">
    <div class="container">
        <span class="slbl">Selesaikan Pesanan</span>
        <h1 class="h2 fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Checkout Pesanan</h1>

        <form method="POST" action="{{ route('checkout.store') }}" class="row g-4">
            @csrf
            <div class="col-lg-8 d-flex flex-column gap-4">
                <div class="cemmils-card p-4">
                    <h5 class="fw-bold mb-3">1. Data Penerima</h5>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="recipient_name" class="flbl">Nama Penerima</label>
                            <input id="recipient_name" type="text" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" required class="fctrl">
                        </div>
                        <div class="col-sm-6">
                            <label for="recipient_phone" class="flbl">Nomor HP (WhatsApp)</label>
                            <input id="recipient_phone" type="text" name="recipient_phone" value="{{ old('recipient_phone', auth()->user()->phone) }}" required class="fctrl">
                        </div>
                    </div>
                </div>

                <div class="cemmils-card p-4">
                    <h5 class="fw-bold mb-3">2. Cara Terima Pesanan</h5>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <input type="radio" class="btn-check delivery-radio" name="delivery_method" id="del-delivery" value="delivery"
                                   {{ old('delivery_method', 'delivery') === 'delivery' ? 'checked' : '' }}>
                            <label class="btn btn-outline-danger w-100 text-start p-3 rounded-3" for="del-delivery">
                                <div class="fw-bold">Diantar (Wilayah Terdekat)</div>
                                <small>Ongkir flat Rp {{ number_format($shippingFee, 0, ',', '.') }}</small>
                            </label>
                        </div>
                        <div class="col-sm-6">
                            <input type="radio" class="btn-check delivery-radio" name="delivery_method" id="del-pickup" value="pickup"
                                   {{ old('delivery_method') === 'pickup' ? 'checked' : '' }}>
                            <label class="btn btn-outline-danger w-100 text-start p-3 rounded-3" for="del-pickup">
                                <div class="fw-bold">Ambil di Tempat</div>
                                <small class="text-success fw-semibold">Gratis Ongkir</small>
                            </label>
                        </div>
                    </div>

                    <div id="address-box">
                        <label for="shipping_address" class="flbl">Alamat Pengiriman Lengkap</label>
                        <textarea id="shipping_address" name="shipping_address" rows="3" placeholder="Nama jalan, nomor rumah, patokan terdekat..." class="fctrl">{{ old('shipping_address') }}</textarea>
                    </div>

                    <div id="pickup-info" class="alert alert-warning rounded-3 small d-none mb-0">
                        <strong>Alamat Pengambilan:</strong> {{ $storeAddress }}
                    </div>
                </div>

                <div class="cemmils-card p-4">
                    <h5 class="fw-bold mb-3">3. Metode Pembayaran</h5>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <input type="radio" class="btn-check" name="payment_method" id="pay-transfer" value="transfer"
                                   {{ old('payment_method', 'transfer') === 'transfer' ? 'checked' : '' }}>
                            <label class="btn btn-outline-danger w-100 text-start p-3 rounded-3" for="pay-transfer">
                                <div class="fw-bold">Transfer Bank / E-Wallet</div>
                                <small>Unggah bukti bayar maks. 24 jam</small>
                            </label>
                        </div>
                        <div class="col-sm-6">
                            <input type="radio" class="btn-check" name="payment_method" id="pay-cod" value="cod"
                                   {{ old('payment_method') === 'cod' ? 'checked' : '' }}>
                            <label class="btn btn-outline-danger w-100 text-start p-3 rounded-3" for="pay-cod">
                                <div class="fw-bold">COD / Bayar di Tempat</div>
                                <small>Bayar saat menerima atau mengambil</small>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="note" class="flbl">Catatan Pesanan (Opsional)</label>
                        <input id="note" type="text" name="note" value="{{ old('note') }}" placeholder="Misal: titip di satpam atau level pedas" class="fctrl">
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cemmils-card p-4">
                    <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                    <div class="border-bottom pb-3 mb-3 d-flex flex-column gap-2 small">
                        @foreach ($items as $item)
                            <div class="d-flex justify-content-between gap-2">
                                <span class="text-muted">{{ $item['product']->name }} ({{ $item['variant']->label }}) &times; {{ $item['quantity'] }}</span>
                                <span class="fw-semibold text-nowrap">Rp {{ number_format($item['line_total'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-3">
                        <span class="text-muted">Ongkir</span>
                        <span id="summary-shipping" class="fw-semibold">Rp {{ number_format($shippingFee, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-3 mb-4">
                        <span>Total Bayar</span>
                        <span id="summary-total" style="color:var(--primary);">Rp {{ number_format($subtotal + $shippingFee, 0, ',', '.') }}</span>
                    </div>
                    <button type="submit" class="btn-red border-0 w-100 justify-content-center">Buat Pesanan Sekarang</button>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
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
    addressBox.classList.toggle('d-none', isPickup);
    pickupInfo.classList.toggle('d-none', !isPickup);
    const fee = isPickup ? 0 : shippingRate;
    summaryShipping.textContent = fee === 0 ? 'Gratis' : 'Rp ' + fee.toLocaleString('id-ID');
    summaryTotal.textContent = 'Rp ' + (subtotal + fee).toLocaleString('id-ID');
}

document.querySelectorAll('.delivery-radio').forEach((r) => r.addEventListener('change', syncDeliveryUI));
syncDeliveryUI();
</script>
@endpush
