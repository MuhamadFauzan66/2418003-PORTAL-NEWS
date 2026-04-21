@extends('layouts.app')

@section('content')
<style>
body {
    background: radial-gradient(circle at top right, #0f172a, #020617);
    min-height: 100vh;
    font-family: 'Segoe UI', sans-serif;
}

/* WRAPPER */
.auth-wrapper {
    display: flex;
    min-height: 100vh;
}

/* LEFT SIDE */
.auth-left {
    flex: 1;
    background: linear-gradient(135deg, #4f46e5, #9333ea);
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

/* glowing effect */
.auth-left::after {
    content: "";
    position: absolute;
    width: 350px;
    height: 350px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
    bottom: -80px;
    left: -80px;
}

/* RIGHT SIDE */
.auth-right {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* CARD */
.auth-card {
    width: 100%;
    max-width: 450px;
    padding: 40px;
    border-radius: 20px;
    background: rgba(255,255,255,0.07);
    backdrop-filter: blur(25px);
    color: white;
    box-shadow: 0 25px 60px rgba(0,0,0,0.6);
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
    margin-bottom: 18px;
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
    background: rgba(255,255,255,0.1);
    color: white;
    outline: none;
}

.input-group-custom input::placeholder {
    color: #ccc;
}

/* PASSWORD STRENGTH */
.password-strength {
    height: 5px;
    border-radius: 10px;
    margin-top: 5px;
    background: #333;
    overflow: hidden;
}

.password-strength span {
    display: block;
    height: 100%;
    width: 0%;
    background: red;
    transition: 0.3s;
}

/* BUTTON */
.btn-register {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(135deg, #6366f1, #9333ea);
    color: white;
    font-weight: 600;
    transition: 0.3s;
}

.btn-register:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(147,51,234,0.6);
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
@media(max-width:768px){
    .auth-left {
        display: none;
    }
}
</style>

<div class="auth-wrapper">

    <!-- LEFT -->
    <div class="auth-left">
        <h1>🚀 Join NewsPortal</h1>
        <p>Buat akun dan nikmati berita terbaru setiap hari dengan pengalaman modern.</p>

        <div class="mt-5">
            <p>✔ Akses berita premium</p>
            <p>✔ Update real-time</p>
            <p>✔ Dashboard admin</p>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="auth-right">
        <div class="auth-card">

            <h3 class="auth-title">📝 Daftar Akun</h3>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- NAME -->
                <div class="input-group-custom">
                    <i class="fas fa-user"></i>
                    <input type="text" name="name"
                        value="{{ old('name') }}"
                        placeholder="Nama Lengkap" required>
                </div>

                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <!-- EMAIL -->
                <div class="input-group-custom">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="Email" required>
                </div>

                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <!-- PASSWORD -->
                <div class="input-group-custom">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" id="password"
                        placeholder="Password" required onkeyup="checkStrength()">
                </div>

                <!-- Strength bar -->
                <div class="password-strength">
                    <span id="strength-bar"></span>
                </div>

                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <!-- CONFIRM -->
                <div class="input-group-custom">
                    <i class="fas fa-check"></i>
                    <input type="password" name="password_confirmation"
                        placeholder="Konfirmasi Password" required>
                </div>

                <!-- BUTTON -->
                <button type="submit" class="btn-register">
                    🎉 Daftar Sekarang
                </button>

                <!-- FOOTER -->
                <div class="auth-footer">
                    <a href="{{ route('login') }}">Sudah punya akun? Login</a>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- SCRIPT PASSWORD STRENGTH -->
<script>
function checkStrength() {
    let pass = document.getElementById("password").value;
    let bar = document.getElementById("strength-bar");

    let strength = 0;

    if (pass.length > 5) strength += 1;
    if (pass.match(/[A-Z]/)) strength += 1;
    if (pass.match(/[0-9]/)) strength += 1;
    if (pass.match(/[^A-Za-z0-9]/)) strength += 1;

    let width = strength * 25;

    bar.style.width = width + "%";

    if (strength <= 1) bar.style.background = "red";
    else if (strength == 2) bar.style.background = "orange";
    else if (strength == 3) bar.style.background = "yellow";
    else bar.style.background = "limegreen";
}
</script>

@endsection