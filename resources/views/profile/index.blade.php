@extends('layouts.guru')
@section('title', 'Profil Pengguna')
@section('content')

<div class="page-header">
    <h1><i class="fas fa-user-circle" style="color:#3b82f6;margin-right:8px"></i>Profil Pengguna</h1>
    <p>Kelola informasi akun dan pengaturan keamanan Anda</p>
</div>

@if(session('success'))
<div class="notif-bar" style="background:rgba(16,185,129,.15);border:1px solid rgba(16,185,129,.3);color:#6ee7b7;padding:12px 16px;border-radius:8px;margin-bottom:20px;display:flex;align-items:center;gap:10px">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="notif-bar" style="background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);color:#fca5a5;padding:12px 16px;border-radius:8px;margin-bottom:20px">
    <ul style="margin:0;padding-left:20px">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));gap:24px;align-items:start">

    <!-- Kolom Kiri: Info & Password -->
    <div style="display:flex;flex-direction:column;gap:24px">
        
        <!-- Informasi Profil -->
        <div class="history-card" style="padding:24px">
            <h2 style="font-size:16px;color:#1e293b;margin-bottom:4px;display:flex;align-items:center;gap:8px">
                <i class="fas fa-id-card" style="color:#3b82f6"></i> Informasi Profil
            </h2>
            <p style="font-size:13px;color:#94a3b8;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid #e2e8f0">
                Perbarui informasi akun Anda
            </p>

            <form action="{{ route('profile.update.info') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;color:#475569;margin-bottom:6px">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           style="width:100%;background:#f8fafc;border:1px solid #cbd5e1;color:#1e293b;padding:10px 14px;border-radius:8px;font-family:inherit;font-size:14px;transition:0.2s">
                </div>

                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;color:#475569;margin-bottom:6px">Alamat Email <span style="color:#94a3b8;font-size:11px;font-style:italic">(tidak bisa diubah)</span></label>
                    <input type="email" value="{{ $user->email }}" readonly
                           style="width:100%;background:#e2e8f0;border:1px solid #cbd5e1;color:#64748b;padding:10px 14px;border-radius:8px;font-family:inherit;font-size:14px;cursor:not-allowed">
                </div>

                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;color:#475569;margin-bottom:6px">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890"
                           style="width:100%;background:#f8fafc;border:1px solid #cbd5e1;color:#1e293b;padding:10px 14px;border-radius:8px;font-family:inherit;font-size:14px;transition:0.2s">
                </div>

                <div style="margin-bottom:24px">
                    <label style="display:block;font-size:13px;color:#475569;margin-bottom:6px">Role <span style="color:#94a3b8;font-size:11px;font-style:italic">(hanya dilihat)</span></label>
                    <input type="text" value="{{ ucfirst($user->role) }}" readonly
                           style="width:100%;background:#e2e8f0;border:1px solid #cbd5e1;color:#64748b;padding:10px 14px;border-radius:8px;font-family:inherit;font-size:14px;cursor:not-allowed">
                </div>

                <button type="submit" style="background:#3b82f6;color:#fff;border:none;padding:10px 20px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;transition:0.2s;display:inline-flex;align-items:center;gap:8px">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </form>
        </div>

        <!-- Ubah Password -->
        <div class="history-card" style="padding:24px">
            <h2 style="font-size:16px;color:#1e293b;margin-bottom:4px;display:flex;align-items:center;gap:8px">
                <i class="fas fa-lock" style="color:#ef4444"></i> Ubah Password
            </h2>
            <p style="font-size:13px;color:#94a3b8;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid #e2e8f0">
                Keamanan akun Anda
            </p>

            <form action="{{ route('profile.update.password') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;color:#475569;margin-bottom:6px">Password Saat Ini</label>
                    <div style="position:relative">
                        <input type="password" name="current_password" id="current_password" required
                               style="width:100%;background:#f8fafc;border:1px solid #cbd5e1;color:#1e293b;padding:10px 14px;border-radius:8px;font-family:inherit;font-size:14px;transition:0.2s;padding-right:40px">
                        <button type="button" onclick="togglePassword('current_password', this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;color:#475569;margin-bottom:6px">Password Baru</label>
                    <div style="position:relative">
                        <input type="password" name="password" id="new_password" required
                               style="width:100%;background:#f8fafc;border:1px solid #cbd5e1;color:#1e293b;padding:10px 14px;border-radius:8px;font-family:inherit;font-size:14px;transition:0.2s;padding-right:40px">
                        <button type="button" onclick="togglePassword('new_password', this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div style="margin-bottom:24px">
                    <label style="display:block;font-size:13px;color:#475569;margin-bottom:6px">Konfirmasi Password Baru</label>
                    <div style="position:relative">
                        <input type="password" name="password_confirmation" id="new_password_confirmation" required
                               style="width:100%;background:#f8fafc;border:1px solid #cbd5e1;color:#1e293b;padding:10px 14px;border-radius:8px;font-family:inherit;font-size:14px;transition:0.2s;padding-right:40px">
                        <button type="button" onclick="togglePassword('new_password_confirmation', this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" style="background:#ef4444;color:#fff;border:none;padding:10px 20px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;transition:0.2s;display:inline-flex;align-items:center;gap:8px">
                    <i class="fas fa-key"></i> Ubah Password
                </button>
            </form>
        </div>

    </div>

    <!-- Kolom Kanan: Foto Profil -->
    <div class="history-card" style="padding:24px">
        <h2 style="font-size:16px;color:#1e293b;margin-bottom:4px;display:flex;align-items:center;gap:8px">
            <i class="fas fa-image" style="color:#10b981"></i> Foto Profil
        </h2>
        <p style="font-size:13px;color:#94a3b8;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid #e2e8f0">
            Update foto profil Anda
        </p>

        <div style="display:flex;flex-direction:column;align-items:center;gap:20px;margin-bottom:24px">
            <div style="width:120px;height:120px;border-radius:50%;background:#f8fafc;border:2px dashed #cbd5e1;display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative">
                @if($user->profile_photo_path)
                    <img id="photoPreview" src="{{ Storage::url($user->profile_photo_path) }}" style="width:100%;height:100%;object-fit:cover;">
                @else
                    <img id="photoPreview" style="display:none;width:100%;height:100%;object-fit:cover;">
                    <i id="photoPlaceholder" class="fas fa-user" style="font-size:48px;color:#475569"></i>
                @endif
            </div>
        </div>

        <form action="{{ route('profile.update.photo') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div style="margin-bottom:20px;text-align:center">
                <label for="photoInput" style="display:inline-block;background:#e2e8f0;color:#1e293b;padding:8px 16px;border-radius:6px;font-size:13px;cursor:pointer;transition:0.2s;border:1px solid #cbd5e1">
                    <i class="fas fa-camera" style="margin-right:6px"></i> Pilih Foto
                </label>
                <input type="file" id="photoInput" name="photo" accept="image/*" required style="display:none" onchange="previewPhoto(this)">
                <div id="fileName" style="margin-top:10px;font-size:12px;color:#94a3b8">Belum ada file dipilih (Max: 2MB)</div>
            </div>

            <button type="submit" style="width:100%;background:#10b981;color:#fff;border:none;padding:10px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;transition:0.2s;display:inline-flex;align-items:center;justify-content:center;gap:8px">
                <i class="fas fa-upload"></i> Simpan Foto
            </button>
        </form>
    </div>

</div>

<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('photoPreview').style.display = 'block';
            document.getElementById('photoPreview').src = e.target.result;
            
            var placeholder = document.getElementById('photoPlaceholder');
            if(placeholder) placeholder.style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
        document.getElementById('fileName').textContent = input.files[0].name;
    }
}

// Add focus states to inputs dynamically
document.querySelectorAll('input:not([readonly])').forEach(el => {
    el.addEventListener('focus', () => {
        el.style.borderColor = '#3b82f6';
        el.style.boxShadow = '0 0 0 3px rgba(59,130,246,0.1)';
        el.style.outline = 'none';
    });
    el.addEventListener('blur', () => {
        el.style.borderColor = '#cbd5e1';
        el.style.boxShadow = 'none';
    });
});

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
