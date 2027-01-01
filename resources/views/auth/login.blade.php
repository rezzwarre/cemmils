@extends('layouts.app')

@section('title', 'Masuk — Cemmils')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="cemmils-card p-4 p-sm-5">
                    <span class="slbl">Akun Pelanggan</span>
                    <h1 class="h3 fw-bold mb-1" style="font-family: 'Playfair Display', serif;">Masuk ke Cemmils</h1>
                    <p class="text-muted small mb-4">Gunakan email atau nomor HP yang terdaftar.</p>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="identifier" class="flbl">Email atau Nomor HP</label>
                            <input id="identifier" type="text" name="identifier" value="{{ old('identifier') }}" required autofocus
                                   placeholder="contoh@email.com atau 081234567890" class="fctrl">
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="flbl mb-0">Kata Sandi</label>
                                <a href="{{ route('password.request') }}" class="small text-decoration-none fw-semibold" style="color:var(--primary);">Lupa kata sandi?</a>
                            </div>
                            <input id="password" type="password" name="password" required class="fctrl">
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn-red border-0 w-100 justify-content-center">Masuk</button>
                    </form>

                    <p class="text-center small text-muted mt-4 mb-0">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color:var(--primary);">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
