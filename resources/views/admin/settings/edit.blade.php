@extends('admin.layout')

@section('title', 'Pengaturan Toko — Admin Cemmils')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-extrabold text-stone-900 mb-1">Pengaturan Toko</h1>
    <p class="text-sm text-stone-500 mb-6">Atur ongkir wilayah terdekat, rekening pembayaran, alamat ambil di tempat, dan nomor WhatsApp admin.</p>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="bg-white rounded-2xl border border-stone-200 p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="shipping_fee" class="block text-sm font-semibold mb-1">Tarif Ongkir Flat Wilayah Terdekat (Rp)</label>
            <input id="shipping_fee" type="number" name="shipping_fee" value="{{ old('shipping_fee', $settings['shipping_fee']) }}" min="0" required
                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="whatsapp_number" class="block text-sm font-semibold mb-1">Nomor WhatsApp Admin (awalan 62)</label>
                <input id="whatsapp_number" type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" required
                       placeholder="6281234567890" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label for="whatsapp_hours" class="block text-sm font-semibold mb-1">Jam Balas Chat</label>
                <input id="whatsapp_hours" type="text" name="whatsapp_hours" value="{{ old('whatsapp_hours', $settings['whatsapp_hours']) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
        </div>

        <div>
            <label for="store_address" class="block text-sm font-semibold mb-1">Alamat Toko (Ambil di Tempat)</label>
            <textarea id="store_address" name="store_address" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">{{ old('store_address', $settings['store_address']) }}</textarea>
        </div>

        <div>
            <label for="bank_accounts" class="block text-sm font-semibold mb-1">Rekening Bank / E-Wallet Tujuan</label>
            <textarea id="bank_accounts" name="bank_accounts" rows="4" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">{{ old('bank_accounts', $settings['bank_accounts']) }}</textarea>
        </div>

        <button type="submit" class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm">
            Simpan Pengaturan
        </button>
    </form>
</div>
@endsection
