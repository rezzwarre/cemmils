@extends('layouts.app')

@section('title', 'Daftar Pelanggan — Cemmils')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="cemmils-card p-4 p-sm-5">
                    <span class="slbl">Pelanggan Baru</span>
                    <h1 class="h3 fw-bold mb-1" style="font-family: 'Playfair Display', serif;">Daftar Akun Cemmils</h1>
                    <p class="text-muted small mb-4">Buat akun pelanggan untuk mulai pesan dan pantau status pesanan.</p>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="flbl">Nama Lengkap</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required class="fctrl">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="flbl">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="fctrl">
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="flbl">Nomor HP (WhatsApp)</label>
                            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="081234567890" class="fctrl">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="flbl">Kata Sandi</label>
                            <input id="password" type="password" name="password" required minlength="8" class="fctrl">
                            <small class="text-muted">Minimal 8 karakter.</small>
                        </div>
                        <div class="mb-4">
                            <label for="password_confirmation" class="flbl">Ulangi Kata Sandi</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required class="fctrl">
                        </div>

                        <button type="submit" class="btn-red border-0 w-100 justify-content-center">Daftar Sekarang</button>
                    </form>

                    <p class="text-center small text-muted mt-4 mb-0">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color:var(--primary);">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
