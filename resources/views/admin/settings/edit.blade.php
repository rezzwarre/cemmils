@extends('admin.layout')

@section('title', 'Pengaturan Toko — Admin Cemmils')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Pengaturan Toko</h1>
        <p class="page-subtitle">Atur ongkir wilayah terdekat, rekening pembayaran, alamat ambil di tempat, dan nomor WhatsApp admin.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="card p-4">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="shipping_fee" class="form-label fw-semibold">Tarif Ongkir Flat Wilayah Terdekat (Rp)</label>
                <input id="shipping_fee" type="number" name="shipping_fee" value="{{ old('shipping_fee', $settings['shipping_fee']) }}" min="0" required class="form-control">
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="whatsapp_number" class="form-label fw-semibold">Nomor WhatsApp Admin (awalan 62)</label>
                    <input id="whatsapp_number" type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" required placeholder="6281234567890" class="form-control">
                </div>
                <div class="col-sm-6">
                    <label for="whatsapp_hours" class="form-label fw-semibold">Jam Balas Chat</label>
                    <input id="whatsapp_hours" type="text" name="whatsapp_hours" value="{{ old('whatsapp_hours', $settings['whatsapp_hours']) }}" required class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label for="store_address" class="form-label fw-semibold">Alamat Toko (Ambil di Tempat)</label>
                <textarea id="store_address" name="store_address" rows="2" required class="form-control">{{ old('store_address', $settings['store_address']) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="bank_accounts" class="form-label fw-semibold">Rekening Bank / E-Wallet Tujuan</label>
                <textarea id="bank_accounts" name="bank_accounts" rows="4" required class="form-control">{{ old('bank_accounts', $settings['bank_accounts']) }}</textarea>
            </div>

            <div>
                <button type="submit" class="btn btn-dark px-4">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</div>
@endsection
