@extends('layouts.app')

@section('content')
<style>
    :root {
        --indigo-modern: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        --soft-bg: linear-gradient(135deg, #f5f7ff 0%, #c3cfe2 100%);
    }

    /* Full Background with Floating Bubbles */
    .auth-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 90vh;
        background: var(--soft-bg);
        position: relative;
        overflow: hidden;
        padding: 20px;
    }

    .bubbles {
        position: absolute;
        width: 100%; height: 100%;
        top: 0; left: 0; z-index: 0;
    }

    .bubble {
        position: absolute;
        bottom: -100px;
        background: rgba(78, 115, 223, 0.1);
        border-radius: 50%;
        animation: rise 12s infinite ease-in;
    }

    @keyframes rise {
        0% { bottom: -100px; transform: translateX(0); }
        50% { transform: translateX(80px); }
        100% { bottom: 110%; transform: translateX(-150px); opacity: 0; }
    }

    /* Card Container */
    .container-auth {
        background-color: #fff;
        border-radius: 30px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        position: relative;
        overflow: hidden;
        width: 850px;
        max-width: 100%;
        min-height: 520px;
        z-index: 10;
    }

    /* Form Styles */
    .form-container {
        position: absolute;
        top: 0;
        height: 100%;
        transition: all 0.6s ease-in-out;
        background: #fff;
    }

    /* Perbaikan: Menambahkan pointer-events: none agar form yang sembunyi tidak bisa diklik */
    .sign-in-container {
        left: 0;
        width: 50%;
        z-index: 2;
    }

    .container-auth.right-panel-active .sign-in-container {
        transform: translateX(100%);
        opacity: 0; /* Menghilangkan teks agar tidak tabrakan */
        pointer-events: none;
    }

    .sign-up-container {
        left: 0;
        width: 50%;
        opacity: 0;
        z-index: 1;
        pointer-events: none;
    }

    .container-auth.right-panel-active .sign-up-container {
        transform: translateX(100%);
        opacity: 1;
        z-index: 5;
        pointer-events: all;
    }

    /* Overlay Panel */
    .overlay-container {
        position: absolute;
        top: 0;
        left: 50%;
        width: 50%;
        height: 100%;
        overflow: hidden;
        transition: transform 0.6s ease-in-out;
        z-index: 100;
    }

    .container-auth.right-panel-active .overlay-container {
        transform: translateX(-100%);
    }

    .overlay {
        background: var(--indigo-modern);
        color: #FFFFFF;
        position: relative;
        left: -100%;
        height: 100%;
        width: 200%;
        transform: translateX(0);
        transition: transform 0.6s ease-in-out;
    }

    .container-auth.right-panel-active .overlay {
        transform: translateX(50%);
    }

    .overlay-panel {
        position: absolute;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 0 40px;
        text-align: center;
        top: 0;
        height: 100%;
        width: 50%;
        transition: transform 0.6s ease-in-out;
    }

    .overlay-left { transform: translateX(-20%); }
    .container-auth.right-panel-active .overlay-left { transform: translateX(0); }
    .overlay-right { right: 0; transform: translateX(0); }
    .container-auth.right-panel-active .overlay-right { transform: translateX(20%); }

    /* Forms */
    form {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 0 40px;
        height: 100%;
        text-align: center;
    }

    h2 { font-weight: 800; margin-bottom: 10px; color: #333; }
    .text-white h2 { color: #fff; }

    input {
        background-color: #f3f4f7;
        border: 1px solid #e1e5ee;
        padding: 12px 15px;
        margin: 8px 0;
        width: 100%;
        border-radius: 12px;
        outline: none;
    }

    input:focus { border-color: #4e73df; background: #fff; }

    .btn-main {
        border-radius: 25px;
        border: none;
        background: var(--indigo-modern);
        color: #fff;
        font-size: 12px;
        font-weight: bold;
        padding: 12px 45px;
        letter-spacing: 1px;
        text-transform: uppercase;
        transition: transform 80ms ease-in;
        margin-top: 15px;
        cursor: pointer;
    }

    .btn-main:active { transform: scale(0.95); }
    .btn-outline { background: transparent; border: 2px solid #fff; }
</style>

<div class="auth-wrapper">
    <div class="bubbles">
        <div class="bubble" style="left: 10%; width: 80px; height: 80px; animation-delay: 0s;"></div>
        <div class="bubble" style="left: 30%; width: 40px; height: 40px; animation-delay: 2s;"></div>
        <div class="bubble" style="left: 55%; width: 90px; height: 90px; animation-delay: 1s;"></div>
        <div class="bubble" style="left: 80%; width: 60px; height: 60px; animation-delay: 4s;"></div>
    </div>

    <div class="container-auth" id="authContainer">
        <div class="form-container sign-up-container">
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <h2>Buat Akun</h2>
                <p class="text-muted small mb-3">Lengkapi detail pendaftaran</p>
                <input type="text" name="name" placeholder="Nama Lengkap" required />
                <input type="email" name="email" placeholder="Email" required />
                <input type="password" name="password" placeholder="Password" required />
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required />
                <button type="submit" class="btn-main shadow">DAFTAR</button>
            </form>
        </div>

        <div class="form-container sign-in-container">
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <h2>Selamat Datang</h2>
                <p class="text-muted small mb-3">Silakan masuk ke akun Anda</p>
                <input type="email" name="email" placeholder="Email" required />
                <input type="password" name="password" placeholder="Password" required />
                <button type="submit" class="btn-main shadow">MASUK</button>
            </form>
        </div>

        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left text-white">
                    <h2>Sudah Punya Akun?</h2>
                    <p class="small mb-4">Kembali masuk untuk melihat pembaruan katalog.</p>
                    <button class="btn-main btn-outline" id="signInBtn">LOG IN</button>
                </div>
                <div class="overlay-panel overlay-right text-white">
                    <h2>Belum Ada Akun?</h2>
                    <p class="small mb-4">Daftar sekarang dan nikmati fitur katalog kami.</p>
                    <button class="btn-main btn-outline" id="signUpBtn">DAFTAR</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const signUpBtn = document.getElementById('signUpBtn');
    const signInBtn = document.getElementById('signInBtn');
    const authContainer = document.getElementById('authContainer');

    signUpBtn.addEventListener('click', () => {
        authContainer.classList.add("right-panel-active");
    });

    signInBtn.addEventListener('click', () => {
        authContainer.classList.remove("right-panel-active");
    });
</script>
@endsection