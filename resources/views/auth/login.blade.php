@extends('layouts.app')
@section('title', 'Login - Mentor Report')
@section('content')
<div class="glass-panel">
    <div class="header">
        <h1>Selamat Datang</h1>
        <p class="subtitle">Masuk untuk mengakses sistem laporan mengajar</p>
    </div>

    @if($errors->any())
    <div class="alert-error">
        <i class="fas fa-exclamation-circle"></i>
        {{ $errors->first() }}
    </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-input"
                placeholder="contoh@email.com" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div style="position:relative">
                <input type="password" name="password" id="password" class="form-input"
                    placeholder="••••••••" required style="padding-right:40px">
                <button type="button" onclick="togglePassword('password', this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn-submit">
            Masuk
            <i class="fas fa-sign-in-alt"></i>
        </button>
    </form>

    <p style="text-align:center; margin-top: 20px; font-size: 14px; color: var(--text-muted);">
        Belum punya akun?
        <a href="{{ route('register') }}" style="color: var(--primary); text-decoration: none; font-weight: 600;">Daftar di sini</a>
    </p>
</div>

<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
@endsection
