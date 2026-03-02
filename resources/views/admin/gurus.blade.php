<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Guru - Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
    <!-- Sidebar -->
    <aside class="sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <i class="fas fa-chalkboard-teacher"></i>
            <span>Mentor Report</span>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-item"><i class="fas fa-clipboard-list"></i> Laporan Guru</a>
            <a href="{{ route('admin.classes') }}" class="nav-item"><i class="fas fa-book-open"></i> Data Kelas</a>
            <a href="{{ route('admin.gurus.index') }}" class="nav-item active"><i class="fas fa-user-circle"></i> Kelola Guru</a>
            <a href="{{ route('admin.members') }}" class="nav-item"><i class="fas fa-users"></i> Kelola Anggota</a>
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="sidebar-logout">
            @csrf
            <button type="submit" class="nav-item logout-btn">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="topbar">
            <div style="display:flex;align-items:center;gap:12px">
                <button class="hamburger" onclick="openSidebar()" aria-label="Buka menu"><i class="fas fa-bars"></i></button>
                <h2><i class="fas fa-user-circle"></i> Kelola Akun Guru</h2>
            </div>
            <span class="badge-admin"><i class="fas fa-shield-alt"></i> Admin: {{ auth()->user()->name }}</span>
        </div>

        @if(session('success'))
            <div class="notif-bar" style="background:var(--success-bg);color:var(--success-text);padding:12px 16px;border-radius:8px;margin-bottom:20px;display:flex;align-items:center;gap:10px">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="notif-bar" style="background:var(--danger-bg);color:var(--danger-text);padding:12px 16px;border-radius:8px;margin-bottom:20px;display:flex;align-items:center;gap:10px">
                <i class="fas fa-exclamation-circle"></i> Terdapat kesalahan input form.
                <ul style="margin:0;padding-left:20px">
                    @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                </ul>
            </div>
        @endif

        <div class="filter-card" style="margin-bottom: 24px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:16px;">
            <form action="{{ route('admin.gurus.index') }}" method="GET" id="filterForm" style="display:flex; align-items:center;">
                <div class="search-wrapper">
                    <input type="text" name="search" placeholder="Cari Nama / Email Guru..." value="{{ request('search') }}" onkeyup="debounceSubmit()">
                    <i class="fas fa-search"></i>
                </div>
            </form>
            <button class="filter-btn" onclick="openGuruModal()" style="background:var(--primary); color:#fff; border:none; padding:10px 16px">
                <i class="fas fa-plus"></i> Tambah Guru
            </button>
        </div>

        <!-- Tabel Guru -->
        <div class="table-card table-wrap" style="width:100%">
            <table style="width:100%">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th>Nama Guru</th>
                        <th>Email Login</th>
                        <th>No Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gurus as $i => $guru)
                    <tr>
                        <td>{{ $gurus->firstItem() + $i }}</td>
                        <td style="font-weight:600">
                            {{ $guru->name }}
                        </td>
                        <td>{{ $guru->email }}</td>
                        <td>{{ $guru->phone ?? '-' }}</td>
                        <td class="action-cell">
                            <button class="btn-icon edit" onclick="editGuru({{ $guru->toJson() }})" title="Edit Guru">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                            <form action="{{ route('admin.gurus.destroy', $guru->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin ingin menghapus guru ini? Ini juga dapat memengaruhi data kelas/laporan terkait.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon del" title="Hapus Guru">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:30px">Belum ada akun Guru yang terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div style="margin-top:20px">
            {{ $gurus->links('pagination::bootstrap-4') }}
        </div>
    </main>

    <!-- Modal Form Guru -->
    <div class="modal-overlay" id="guruModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,.6); z-index:999; justify-content:center; align-items:center">
        <div class="history-card" style="width:100%; max-width:500px; padding:24px; position:relative; background:#ffffff; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1); border-radius:12px;">
            <button onclick="closeGuruModal()" style="position:absolute; right:20px; top:20px; background:none; border:none; color:var(--muted); cursor:pointer; font-size:18px"><i class="fas fa-times"></i></button>
            
            <h3 id="modalTitle" style="margin-bottom:20px; border-bottom:1px solid var(--border); padding-bottom:12px; color:var(--text);"><i class="fas fa-user-circle" style="color:var(--primary)"></i> Tambah Akun Guru</h3>
            
            <form id="guruForm" action="{{ route('admin.gurus.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                
                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;color:var(--muted);margin-bottom:6px">Nama Lengkap <span style="color:#ef4444">*</span></label>
                    <input type="text" name="name" id="name" required placeholder="Cth: Ratna Sari"
                           class="filter-input" style="width:100%;">
                </div>

                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;color:var(--muted);margin-bottom:6px">Alamat Email <span style="color:#ef4444">*</span></label>
                    <input type="email" name="email" id="email" required placeholder="Cth: ratna@example.com"
                           class="filter-input" style="width:100%;">
                </div>

                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;color:var(--muted);margin-bottom:6px">Nomor Telepon/WA</label>
                    <input type="text" name="phone" id="phone" placeholder="08xxxxxxxxxxxx"
                           class="filter-input" style="width:100%;">
                </div>

                <div style="margin-bottom:24px">
                    <label style="display:block;font-size:13px;color:var(--muted);margin-bottom:6px" id="lblPassword">Kata Sandi Lapor <span style="color:#ef4444" id="reqStar">*</span></label>
                    <input type="password" name="password" id="password" placeholder="Minimal 6 karakter"
                           class="filter-input" style="width:100%;">
                    <small id="pwdHelp" style="color:var(--muted); font-size:11px; display:none; margin-top:4px">Kosongkan jika tidak ingin mengubah kata sandi.</small>
                </div>

                <button type="submit" style="width:100%;background:var(--primary);color:#fff;border:none;padding:12px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;">
                    <i class="fas fa-save"></i> Simpan Data Guru
                </button>
            </form>
        </div>
    </div>

    <script>
        let timeout = null;
        function debounceSubmit() {
            clearTimeout(timeout);
            timeout = setTimeout(function() {
                document.getElementById('filterForm').submit();
            }, 500);
        }

        function openSidebar() {
            document.getElementById('adminSidebar').classList.add('open');
            document.getElementById('sidebarOverlay').classList.add('open');
        }
        function closeSidebar() {
            document.getElementById('adminSidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('open');
        }

        function openGuruModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-circle" style="color:var(--primary)"></i> Tambah Akun Guru';
            document.getElementById('guruForm').action = "{{ route('admin.gurus.store') }}";
            document.getElementById('formMethod').value = "POST";
            document.getElementById('guruForm').reset();
            
            document.getElementById('password').required = true;
            document.getElementById('reqStar').style.display = 'inline';
            document.getElementById('pwdHelp').style.display = 'none';

            document.getElementById('guruModal').style.display = 'flex';
        }

        function editGuru(data) {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit" style="color:var(--primary)"></i> Edit Akun Guru';
            document.getElementById('guruForm').action = `/admin/gurus/${data.id}`;
            document.getElementById('formMethod').value = "PUT";
            
            document.getElementById('name').value = data.name;
            document.getElementById('email').value = data.email;
            document.getElementById('phone').value = data.phone || '';
            
            document.getElementById('password').required = false;
            document.getElementById('password').value = '';
            document.getElementById('reqStar').style.display = 'none';
            document.getElementById('pwdHelp').style.display = 'block';

            document.getElementById('guruModal').style.display = 'flex';
        }

        function closeGuruModal() {
            document.getElementById('guruModal').style.display = 'none';
        }

        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeGuruModal(); });
    </script>
</body>
</html>
