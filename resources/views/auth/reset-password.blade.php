@extends('layouts.app')

@section('title', 'Atur Ulang Kata Sandi — Cemmils')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="cemmils-card p-4 p-sm-5">
                    <h1 class="h3 fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Atur Ulang Kata Sandi</h1>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-3">
                            <label for="email" class="flbl">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required class="fctrl">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="flbl">Kata Sandi Baru</label>
                            <input id="password" type="password" name="password" required minlength="8" class="fctrl">
                        </div>
                        <div class="mb-4">
                            <label for="password_confirmation" class="flbl">Konfirmasi Kata Sandi Baru</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required class="fctrl">
                        </div>
                        <button type="submit" class="btn-red border-0 w-100 justify-content-center">Simpan Kata Sandi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
