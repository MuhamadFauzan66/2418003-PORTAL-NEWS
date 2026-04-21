@extends('layouts.app')

@section('content')
<style>
/* BACKGROUND */
body {
    background: radial-gradient(circle at top left, #1e1b4b, #020617);
    min-height: 100vh;
    overflow-x: hidden;
    font-family: 'Segoe UI', sans-serif;
}

/* CONTAINER */
.auth-wrapper {
    display: flex;
    min-height: 100vh;
}

/* LEFT SIDE (BRANDING) */
.auth-left {
    flex: 1;
    background: linear-gradient(135deg, #6366f1, #a855f7);
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 60px;
    position: relative;
}

.auth-left h1 {
    font-size: 3rem;
    font-weight: 800;
}

.auth-left p {
    opacity: 0.9;
    margin-top: 10px;
}

/* glowing circle */
.auth-left::before {
    content: "";
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    top: -50px;
    right: -50px;
}

/* RIGHT SIDE (FORM) */
.auth-right {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* CARD */
.auth-card {
    width: 100%;
    max-width: 420px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(25px);
    border-radius: 20px;
    padding: 40px;
    color: white;
    box-shadow: 0 20px 60px rgba(0,0,0,0.5);
    border: 1px solid rgba(255,255,255,0.1);
}

/* TITLE */
.auth-title {
    font-weight: 700;
    margin-bottom: 20px;
}

/* INPUT */
.input-group-custom {
    position: relative;
    margin-bottom: 20px;
}

.input-group-custom i {
    position: absolute;
    top: 50%;
    left: 14px;
    transform: translateY(-50%);
    color: #aaa;
}

.input-group-custom input {
    width: 100%;
    padding: 12px 12px 12px 40px;
    border-radius: 10px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.1);
    color: white;
}

.input-group-custom input::placeholder {
    color: #ccc;
}

/* BUTTON */
.btn-login {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(135deg, #6366f1, #a855f7);
    color: white;
    font-weight: 600;
    transition: 0.3s;
}

.btn-login:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(168,85,247,0.6);
}

/* FOOTER */
.auth-footer {
    text-align: center;
    margin-top: 20px;
}

.auth-footer a {
    color: #a855f7;
    text-decoration: none;
}

/* MOBILE */
@media(max-width: 768px){
    .auth-left {
        display: none;
    }
}
</style>

<div class="auth-wrapper">

    <!-- LEFT -->
    <div class="auth-left">
        <h1>📰 NewsPortal</h1>
        <p>Platform berita modern dengan informasi terpercaya dan terupdate setiap hari.</p>

        <div class="mt-5">
            <p>✔ Berita Terbaru</p>
            <p>✔ Trending News</p>
            <p>✔ Kategori Lengkap</p>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="auth-right">
        <div class="auth-card">

            <h3 class="auth-title">🔐 Masuk ke Akun</h3>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- EMAIL -->
                <div class="input-group-custom">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan Email" required>
                </div>

                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <!-- PASSWORD -->
                <div class="input-group-custom">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password"
                        placeholder="Masukkan Password" required>
                </div>

                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <!-- REMEMBER -->
                <div class="mb-3">
                    <input type="checkbox" name="remember"> Ingat saya
                </div>

                <!-- BUTTON -->
                <button type="submit" class="btn-login">
                    🚀 Login Sekarang
                </button>

                <!-- LINKS -->
                <div class="auth-footer">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Lupa Password?</a>
                    @endif
                    <br>
                    <a href="{{ route('register') }}">Belum punya akun? Daftar</a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection