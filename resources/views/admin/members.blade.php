<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Anggota - Admin</title>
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
            <a href="{{ route('admin.gurus.index') }}" class="nav-item"><i class="fas fa-user-circle"></i> Kelola Guru</a>
            <a href="{{ route('admin.members') }}" class="nav-item active"><i class="fas fa-users"></i> Kelola Anggota</a>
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
                <h2><i class="fas fa-users"></i> Kelola Siswa & Kelompok</h2>
            </div>
            <span class="badge-admin"><i class="fas fa-shield-alt"></i> Admin: {{ auth()->user()->name }}</span>
        </div>

        <!-- Notification -->
        <div id="notif" class="notif-bar" style="display:none"></div>

        <!-- Filter Area -->
        <div class="filter-card" style="margin-bottom: 24px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:16px;">
            <form action="{{ route('admin.members') }}" method="GET" id="filterForm" style="display:flex; align-items:center;">
                <div class="search-wrapper">
                    <input type="text" name="search" placeholder="Cari Siswa / Kelompok..." value="{{ request('search') }}" onkeyup="debounceSubmit()">
                    <i class="fas fa-search"></i>
                </div>
            </form>
        </div>

        <!-- Two-Column Layout -->
        <div class="members-grid">

            <!-- ── Students ── -->
            <div class="table-card">
                <div class="members-header">
                    <h3><i class="fas fa-user-graduate"></i> Siswa Individu</h3>
                    <button class="filter-btn" onclick="openModal('student')">
                        <i class="fas fa-plus"></i> Tambah Siswa
                    </button>
                </div>
                <div class="table-wrap">
                    <table id="student-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $i => $s)
                            <tr id="student-row-{{ $s->id }}">
                                <td>{{ $i + 1 }}</td>
                                <td class="member-name" id="student-name-{{ $s->id }}">{{ $s->name }}</td>
                                <td class="action-cell">
                                    <button class="btn-icon edit" onclick="editMember('student', {{ $s->id }}, '{{ addslashes($s->name) }}')">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>
                                    <button class="btn-icon del" onclick="deleteMember('student', {{ $s->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($students->isEmpty())
                    <div class="empty-state" style="padding:30px"><i class="fas fa-user-plus"></i><p>Belum ada siswa.</p></div>
                @endif
            </div>

            <!-- ── Groups ── -->
            <div class="table-card">
                <div class="members-header">
                    <h3><i class="fas fa-users"></i> Kelompok</h3>
                    <button class="filter-btn" onclick="openModal('group')">
                        <i class="fas fa-plus"></i> Tambah Kelompok
                    </button>
                </div>
                <div class="table-wrap">
                    <table id="group-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($groups as $i => $g)
                            <tr id="group-row-{{ $g->id }}">
                                <td>{{ $i + 1 }}</td>
                                <td class="member-name" id="group-name-{{ $g->id }}">{{ $g->name }}</td>
                                <td class="action-cell">
                                    <button class="btn-icon edit" onclick="editMember('group', {{ $g->id }}, '{{ addslashes($g->name) }}')">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>
                                    <button class="btn-icon del" onclick="deleteMember('group', {{ $g->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($groups->isEmpty())
                    <div class="empty-state" style="padding:30px"><i class="fas fa-users"></i><p>Belum ada kelompok.</p></div>
                @endif
            </div>
        </div>
    </main>

    <!-- Modal: Add / Edit -->
    <div class="modal-overlay" id="modal" onclick="if(event.target===this)closeModal()">
        <div class="modal-box">
            <div class="modal-header">
                <h4 id="modal-title">Tambah Anggota</h4>
                <button onclick="closeModal()" class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <label id="modal-label">Nama</label>
                <input type="text" id="modal-input" class="filter-input" style="width:100%;margin-top:8px"
                       placeholder="Masukkan nama...">
            </div>
            <div class="modal-footer">
                <button class="filter-reset" onclick="closeModal()">Batal</button>
                <button class="filter-btn" id="modal-save" onclick="saveMember()">Simpan</button>
            </div>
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

        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        let modalType = '', modalId = null;

        function openModal(type, id = null, currentName = '') {
            modalType = type;
            modalId   = id;
            document.getElementById('modal-title').textContent = id
                ? (type === 'student' ? 'Edit Siswa' : 'Edit Kelompok')
                : (type === 'student' ? 'Tambah Siswa' : 'Tambah Kelompok');
            document.getElementById('modal-label').textContent =
                type === 'student' ? 'Nama Siswa' : 'Nama Kelompok';
            document.getElementById('modal-input').value = currentName;
            document.getElementById('modal').style.display = 'flex';
            setTimeout(() => document.getElementById('modal-input').focus(), 100);
        }

        function closeModal() {
            document.getElementById('modal').style.display = 'none';
            modalId = null;
        }

        function editMember(type, id, name) { openModal(type, id, name); }

        async function saveMember() {
            const name = document.getElementById('modal-input').value.trim();
            if (!name) { alert('Nama tidak boleh kosong'); return; }

            const url = modalId
                ? `/api/${modalType === 'student' ? 'students' : 'groups'}/${modalId}`
                : `/api/${modalType === 'student' ? 'students' : 'groups'}`;

            const res  = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ name })
            });
            const data = await res.json();

            if (data.success) {
                showNotif(modalId ? 'Data berhasil diperbarui!' : 'Anggota berhasil ditambahkan!', 'success');
                setTimeout(() => location.reload(), 800);
            } else {
                showNotif('Gagal menyimpan data.', 'error');
            }
            closeModal();
        }

        async function deleteMember(type, id) {
            if (!confirm('Hapus anggota ini?')) return;
            const url = `/api/${type === 'student' ? 'students' : 'groups'}/${id}`;
            const res  = await fetch(url, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrf }
            });
            const data = await res.json();
            if (data.success) {
                document.getElementById(`${type}-row-${id}`).remove();
                showNotif('Anggota berhasil dihapus!', 'success');
            }
        }

        function showNotif(msg, type) {
            const el = document.getElementById('notif');
            el.textContent = msg;
            el.className   = 'notif-bar ' + type;
            el.style.display = 'block';
            setTimeout(() => el.style.display = 'none', 3000);
        }

        // Enter key to save
        document.getElementById('modal-input').addEventListener('keydown', e => {
            if (e.key === 'Enter') saveMember();
        });

        function openSidebar()  { document.getElementById('adminSidebar').classList.add('open');    document.getElementById('sidebarOverlay').classList.add('open'); }
        function closeSidebar() { document.getElementById('adminSidebar').classList.remove('open'); document.getElementById('sidebarOverlay').classList.remove('open'); }
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });
    </script>
</body>
</html>
