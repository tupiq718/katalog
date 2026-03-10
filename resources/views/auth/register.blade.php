@extends('layouts.app')

@section('content')
<style>
    /* Pakai CSS yang sama dengan login tadi, cuma beda posisi overlay */
    .auth-container { height: 80vh; display: flex; align-items: center; justify-content: center; }
    .auth-card { width: 800px; height: 500px; position: relative; border-radius: 20px; overflow: hidden; background: #fff; }
    .overlay-container { position: absolute; top: 0; right: 50%; width: 50%; height: 100%; z-index: 100; overflow: hidden; }
    .overlay { background: linear-gradient(to left, #4e73df, #224abe); color: #fff; height: 100%; display: flex; align-items: center; text-align: center; }
    .form-container { position: absolute; right: 0; width: 50%; height: 100%; padding: 40px; }
</style>

<div class="container auth-container">
    <div class="auth-card shadow-lg">
        <div class="overlay-container">
            <div class="overlay p-5">
                <div>
                    <h2 class="fw-bold">Selamat Datang Kembali!</h2>
                    <p class="mb-4 small">Sudah punya akun? Langsung masuk saja untuk melihat ulasan terbaru.</p>
                    <a href="{{ route('login') }}" class="btn btn-outline-light rounded-pill px-5">LOG IN</a>
                </div>
            </div>
        </div>

        <div class="form-container">
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <h2 class="fw-bold mb-3">Daftar Akun</h2>
                <div class="mb-2">
                    <input type="text" name="name" class="form-control bg-light border-0" placeholder="Nama Lengkap" required>
                </div>
                <div class="mb-2">
                    <input type="email" name="email" class="form-control bg-light border-0" placeholder="Email" required>
                </div>
                <div class="mb-2">
                    <input type="password" name="password" class="form-control bg-light border-0" placeholder="Password" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password_confirmation" class="form-control bg-light border-0" placeholder="Konfirmasi Password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">REGISTER</button>
            </form>
        </div>
    </div>
</div>
@endsection