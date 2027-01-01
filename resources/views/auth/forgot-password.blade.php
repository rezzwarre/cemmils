@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — Cemmils')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="cemmils-card p-4 p-sm-5">
                    <h1 class="h3 fw-bold mb-1" style="font-family: 'Playfair Display', serif;">Lupa Kata Sandi</h1>
                    <p class="text-muted small mb-4">Masukkan email terdaftar untuk menerima tautan atur ulang kata sandi.</p>

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="email" class="flbl">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="fctrl">
                        </div>
                        <button type="submit" class="btn-red border-0 w-100 justify-content-center">Kirim Tautan Reset</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
