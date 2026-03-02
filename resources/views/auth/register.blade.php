@extends('layouts.app')
@section('title', 'Daftar Akun Guru - Mentor Report')
@section('content')
<div class="glass-panel">
    <div class="header">
        <h1>Daftar Akun Guru</h1>
        <p class="subtitle">Buat akun untuk mulai mengirim laporan mengajar</p>
    </div>

    @if($errors->any())
    <div class="alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" name="name" id="name" class="form-input"
                placeholder="Nama lengkap Anda" value="{{ old('name') }}" required autofocus>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-input"
                placeholder="contoh@email.com" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div style="position:relative">
                <input type="password" name="password" id="password" class="form-input"
                    placeholder="Minimal 6 karakter" required style="padding-right:40px">
                <button type="button" onclick="togglePassword('password', this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <div style="position:relative">
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="form-input" placeholder="Ulangi password Anda" required style="padding-right:40px">
                <button type="button" onclick="togglePassword('password_confirmation', this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn-submit">
            Daftar Sekarang
            <i class="fas fa-user-plus"></i>
        </button>
    </form>

    <p style="text-align:center; margin-top: 20px; font-size: 14px; color: var(--text-muted);">
        Sudah punya akun?
        <a href="{{ route('login') }}" style="color: var(--primary); text-decoration: none; font-weight: 600;">Masuk di sini</a>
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
