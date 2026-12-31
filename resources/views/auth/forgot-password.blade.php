@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — Cemmils')

@section('content')
<div class="max-w-md mx-auto px-4 pt-10">
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-extrabold text-stone-900">Lupa Kata Sandi</h1>
        <p class="text-sm text-stone-500 mt-1">Masukkan email terdaftar untuk menerima tautan atur ulang kata sandi.</p>

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-stone-700 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition shadow-sm">
                Kirim Tautan Reset
            </button>
        </form>
    </div>
</div>
@endsection
