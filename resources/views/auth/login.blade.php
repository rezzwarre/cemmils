@extends('layouts.app')

@section('title', 'Masuk — Cemmils')

@section('content')
<div class="max-w-md mx-auto px-4 pt-10">
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-extrabold text-stone-900">Masuk ke Cemmils</h1>
        <p class="text-sm text-stone-500 mt-1">Gunakan email atau nomor HP yang terdaftar.</p>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="identifier" class="block text-sm font-semibold text-stone-700 mb-1">Email atau Nomor HP</label>
                <input id="identifier" type="text" name="identifier" value="{{ old('identifier') }}" required autofocus
                       placeholder="contoh@email.com atau 081234567890"
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block text-sm font-semibold text-stone-700">Kata Sandi</label>
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-amber-700 hover:underline">Lupa kata sandi?</a>
                </div>
                <input id="password" type="password" name="password" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-stone-600 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-stone-300 text-amber-500 focus:ring-amber-400">
                <span>Ingat saya</span>
            </label>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition shadow-sm">
                Masuk
            </button>
        </form>

        <p class="text-center text-sm text-stone-500 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-amber-700 hover:underline">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection
