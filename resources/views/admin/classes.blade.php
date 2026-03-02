<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kelas Bimbingan - Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guru.css') }}"> <!-- For modal styling shared elements -->
    <style>
        .status-badge {
            padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: uppercase;
        }
        .status-active { background: rgba(16, 185, 129, 0.15); color: #059669; }
        .status-closed { background: rgba(239, 68, 68, 0.15); color: #dc2626; }
        
        .form-input-light {
            width: 100%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #1e293b;
            padding: 10px 14px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            transition: all 0.2s;
            outline: none;
        }
        .form-input-light:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
        }
        .custom-select-wrapper {
            position: relative;
        }
        .custom-select {
            appearance: none;
            -webkit-appearance: none;
            width: 100%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #1e293b;
            padding: 10px 36px 10px 14px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            cursor: pointer;
            outline: none;
            transition: all 0.2s;
        }
        .custom-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
        }
        .select-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            pointer-events: none;
            font-size: 12px;
        }
    </style>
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
            <a href="{{ route('admin.dashboard') }}" class="nav-item">
                <i class="fas fa-clipboard-list"></i> Laporan Guru
            </a>
            <a href="{{ route('admin.classes') }}" class="nav-item active">
                <i class="fas fa-book-open"></i> Data Kelas
            </a>
            <a href="{{ route('admin.gurus.index') }}" class="nav-item">
                <i class="fas fa-user-circle"></i> Kelola Guru
            </a>
            <a href="{{ route('admin.members') }}" class="nav-item">
                <i class="fas fa-users"></i> Kelola Anggota
            </a>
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
                <h2><i class="fas fa-book-open"></i> Kelola Kelas Bimbingan</h2>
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

        <!-- Filter Area -->
        <div class="filter-card" style="margin-bottom: 24px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:16px;">
            <form action="{{ route('admin.classes') }}" method="GET" class="filter-form" id="filterForm" style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
                <div class="search-wrapper">
                    <input type="text" name="search" placeholder="Cari Kelas / Guru..." value="{{ request('search') }}" onkeyup="debounceSubmit()">
                    <i class="fas fa-search"></i>
                </div>
                <select name="status" onchange="this.form.submit()" class="filter-select">
                    <option value="">Semua Status</option>
                    <option value="ACTIVE" {{ request('status') == 'ACTIVE' ? 'selected' : '' }}>Aktif</option>
                    <option value="CLOSED" {{ request('status') == 'CLOSED' ? 'selected' : '' }}>Ditutup</option>
                </select>
                <select name="guru_id" onchange="this.form.submit()" class="filter-select">
                    <option value="">Semua Guru</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id }}" {{ request('guru_id') == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                    @endforeach
                </select>
                <a href="{{ route('admin.classes') }}" class="filter-btn" style="text-decoration:none; background:rgba(255,255,255,.05)"><i class="fas fa-sync"></i> Reset</a>
            </form>
            <button class="filter-btn" onclick="openClassModal()" style="background:var(--primary); color:#fff; border:none; padding:10px 16px">
                <i class="fas fa-plus"></i> Kelas Baru
            </button>
        </div>

        <!-- Tabel Kelas -->
        <div class="table-card table-wrap" style="width:100%">
            <table style="width:100%">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th>Nama Kelas</th>
                        <th>Pengajar</th>
                        <th>Jenis/Target</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classes as $i => $c)
                    <tr>
                        <td>{{ $classes->firstItem() + $i }}</td>
                        <td style="font-weight:600">{{ $c->nama_kelas }}</td>
                        <td>{{ optional($c->guru)->name ?? '?' }}</td>
                        <td>
                            <span class="badge" style="background:var(--icon-bg); color:var(--text-primary); font-size:11px">{{ $c->jenis }}</span><br>
                            <small style="color:var(--text-muted); margin-top:4px; display:inline-block">
                                {{ $c->jenis === 'Individu' ? optional($c->student)->name : optional($c->group)->name }}
                            </small>
                        </td>
                        <td>
                            <span class="status-badge {{ $c->status === 'ACTIVE' ? 'status-active' : 'status-closed' }}">
                                {{ $c->status === 'ACTIVE' ? 'Aktif' : 'Ditutup' }}
                            </span>
                        </td>
                        <td class="action-cell">
                            <button class="btn-icon edit" onclick="editClass({{ $c->toJson() }})" title="Edit Kelas">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                            <form action="{{ route('admin.classes.destroy', $c->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Menghapus kelas ini juga mungkin akan menghapus jadwal atau laporan yang tertaut. Yakin ingin menghapus kelas ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon del" title="Hapus Kelas">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:30px">Belum ada data kelas (kontrak) yang dibuat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div style="margin-top:20px">
            {{ $classes->appends(request()->query())->links('pagination::bootstrap-4') }}
        </div>
    </main>

    <!-- Modal Form Kelas -->
    <div class="modal-overlay" id="classModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,.6); z-index:999; justify-content:center; align-items:center">
        <div class="history-card" style="width:100%; max-width:500px; padding:24px; position:relative; background:#ffffff; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);">
            <button onclick="closeClassModal()" style="position:absolute; right:20px; top:20px; background:none; border:none; color:var(--text-muted); cursor:pointer; font-size:18px"><i class="fas fa-times"></i></button>
            
            <h3 id="modalTitle" style="margin-bottom:20px; border-bottom:1px solid var(--border); padding-bottom:12px"><i class="fas fa-book-open" style="color:var(--primary)"></i> Tambah Kelas Baru</h3>
            
            <form id="classForm" action="{{ route('admin.classes.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                
                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;color:var(--text-muted);margin-bottom:6px">Nama Kelas</label>
                    <input type="text" name="nama_kelas" id="nama_kelas" class="form-input-light" required placeholder="Cth: Privat B.Inggris - Grup A">
                </div>

                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;color:var(--text-muted);margin-bottom:6px">Guru Pengajar</label>
                    <div class="custom-select-wrapper">
                        <select name="guru_id" id="guru_id" class="custom-select" required>
                            <option value="">-- Pilih Guru --</option>
                            @foreach($gurus as $g)
                                <option value="{{ $g->id }}">{{ $g->name }}</option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down select-icon"></i>
                    </div>
                </div>

                <div style="margin-bottom:16px; display:grid; grid-template-columns:1fr 1fr; gap:16px">
                    <div>
                        <label style="display:block;font-size:13px;color:var(--text-muted);margin-bottom:6px">Jenis Bimbingan</label>
                        <div class="custom-select-wrapper">
                            <select name="jenis" id="jenisInput" class="custom-select" required onchange="toggleTarget()">
                                <option value="Individu">Individu</option>
                                <option value="Kelompok">Kelompok</option>
                            </select>
                            <i class="fas fa-chevron-down select-icon"></i>
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;color:var(--text-muted);margin-bottom:6px">Status</label>
                        <div class="custom-select-wrapper">
                            <select name="status" id="status" class="custom-select" required>
                                <option value="ACTIVE">Aktif</option>
                                <option value="CLOSED">Ditutup</option>
                            </select>
                            <i class="fas fa-chevron-down select-icon"></i>
                        </div>
                    </div>
                </div>

                <div style="margin-bottom:24px" id="targetIndividu">
                    <label style="display:block;font-size:13px;color:var(--text-muted);margin-bottom:6px">Siswa (Individu)</label>
                    <div class="custom-select-wrapper">
                        <select name="student_id" id="student_id" class="custom-select">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($students as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down select-icon"></i>
                    </div>
                </div>

                <div style="margin-bottom:24px; display:none" id="targetKelompok">
                    <label style="display:block;font-size:13px;color:var(--text-muted);margin-bottom:6px">Kelompok</label>
                    <div class="custom-select-wrapper">
                        <select name="group_id" id="group_id" class="custom-select">
                            <option value="">-- Pilih Kelompok --</option>
                            @foreach($groups as $g)
                                <option value="{{ $g->id }}">{{ $g->name }}</option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down select-icon"></i>
                    </div>
                </div>

                <button type="submit" style="width:100%;background:var(--primary);color:#fff;border:none;padding:12px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;">
                    <i class="fas fa-save"></i> Simpan Kelas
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

        function toggleTarget() {
            const jenis = document.getElementById('jenisInput').value;
            if (jenis === 'Individu') {
                document.getElementById('targetIndividu').style.display = 'block';
                document.getElementById('targetKelompok').style.display = 'none';
                document.getElementById('group_id').value = '';
                document.getElementById('student_id').required = true;
                document.getElementById('group_id').required = false;
            } else {
                document.getElementById('targetIndividu').style.display = 'none';
                document.getElementById('targetKelompok').style.display = 'block';
                document.getElementById('student_id').value = '';
                document.getElementById('student_id').required = false;
                document.getElementById('group_id').required = true;
            }
        }

        function openClassModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-book-open" style="color:var(--primary)"></i> Tambah Kelas Baru';
            document.getElementById('classForm').action = "{{ route('admin.classes.store') }}";
            document.getElementById('formMethod').value = "POST";
            document.getElementById('classForm').reset();
            document.getElementById('status').value = 'ACTIVE';
            toggleTarget();
            document.getElementById('classModal').style.display = 'flex';
        }

        function editClass(data) {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit" style="color:var(--primary)"></i> Edit Kelas';
            document.getElementById('classForm').action = `/admin/classes/${data.id}`;
            document.getElementById('formMethod').value = "PUT";
            
            document.getElementById('nama_kelas').value = data.nama_kelas;
            document.getElementById('guru_id').value = data.guru_id;
            document.getElementById('jenisInput').value = data.jenis;
            document.getElementById('status').value = data.status;
            
            toggleTarget(); // Adjust display
            if(data.jenis === 'Individu') {
                document.getElementById('student_id').value = data.student_id;
            } else {
                document.getElementById('group_id').value = data.group_id;
            }

            document.getElementById('classModal').style.display = 'flex';
        }

        function closeClassModal() {
            document.getElementById('classModal').style.display = 'none';
        }

        toggleTarget(); // init
    </script>
</body>
</html>
