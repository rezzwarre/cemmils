@extends('layouts.app')

@section('title', 'Atur Ulang Kata Sandi — Cemmils')

@section('content')
<div class="max-w-md mx-auto px-4 pt-10">
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-extrabold text-stone-900">Atur Ulang Kata Sandi</h1>

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-sm font-semibold text-stone-700 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-stone-700 mb-1">Kata Sandi Baru</label>
                <input id="password" type="password" name="password" required minlength="8"
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-stone-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition shadow-sm">
                Simpan Kata Sandi
            </button>
        </form>
    </div>
</div>
@endsection
