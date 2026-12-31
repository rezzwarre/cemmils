@extends('layouts.app')

@section('title', 'Daftar Pelanggan — Cemmils')

@section('content')
<div class="max-w-md mx-auto px-4 pt-10">
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-extrabold text-stone-900">Daftar Akun Cemmils</h1>
        <p class="text-sm text-stone-500 mt-1">Buat akun pelanggan untuk mulai pesan dan pantau status pesanan.</p>

        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-semibold text-stone-700 mb-1">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-stone-700 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <div>
                <label for="phone" class="block text-sm font-semibold text-stone-700 mb-1">Nomor HP (WhatsApp)</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="081234567890"
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-stone-700 mb-1">Kata Sandi</label>
                <input id="password" type="password" name="password" required minlength="8"
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                <span class="text-[11px] text-stone-400">Minimal 8 karakter.</span>
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-stone-700 mb-1">Ulangi Kata Sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition shadow-sm">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-stone-500 mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-amber-700 hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
