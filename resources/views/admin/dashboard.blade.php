<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Mentor Report</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
    <!-- Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <i class="fas fa-chalkboard-teacher"></i>
            <span>Mentor Report</span>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-item active"><i class="fas fa-clipboard-list"></i> Laporan Guru</a>
            <a href="{{ route('admin.classes') }}" class="nav-item"><i class="fas fa-book-open"></i> Data Kelas</a>
            <a href="{{ route('admin.gurus.index') }}" class="nav-item"><i class="fas fa-user-circle"></i> Kelola Guru</a>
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
                <h2><i class="fas fa-clipboard-list"></i> Semua Laporan Mengajar</h2>
            </div>
            <span class="badge-admin"><i class="fas fa-shield-alt"></i> Admin: {{ auth()->user()->name }}</span>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-file-alt"></i>
                <div>
                    <span class="stat-number">{{ $totalReports }}</span>
                    <span class="stat-label">Total Laporan</span>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-user-tie"></i>
                <div>
                    <span class="stat-number">{{ $totalGurus }}</span>
                    <span class="stat-label">Guru Aktif</span>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-day"></i>
                <div>
                    <span class="stat-number">{{ $todayReports }}</span>
                    <span class="stat-label">Laporan Hari Ini</span>
                </div>
            </div>
        </div>

        <!-- ── Charts ── -->
        <div class="charts-grid">
            <!-- Line: Daily Trend -->
            <div class="chart-card chart-wide">
                <div class="chart-title"><i class="fas fa-chart-line"></i> Tren Laporan 14 Hari Terakhir</div>
                <div style="position:relative;height:180px;width:100%">
                    <canvas id="chartLine"></canvas>
                </div>
            </div>
            <!-- Doughnut: Jenis -->
            <div class="chart-card">
                <div class="chart-title"><i class="fas fa-chart-pie"></i> Jenis Bimbingan</div>
                <div style="position:relative;height:160px;width:100%">
                    <canvas id="chartDoughnut"></canvas>
                </div>
                <div class="chart-legend" style="margin-top:10px">
                    <span class="legend-dot" style="background:#3b82f6"></span> Individu: <b>{{ $individu }}</b>
                    &nbsp;&nbsp;
                    <span class="legend-dot" style="background:#10b981"></span> Kelompok: <b>{{ $kelompok }}</b>
                </div>
            </div>
            <!-- Bar: Top Gurus -->
            <div class="chart-card">
                <div class="chart-title"><i class="fas fa-chart-bar"></i> Guru Teraktif</div>
                <div style="position:relative;height:160px;width:100%">
                    <canvas id="chartBar"></canvas>
                </div>
            </div>
        </div>

        <!-- Header & Filter Laporan -->
        <div class="filter-card" style="margin-bottom: 24px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:16px;">
            <h3 style="font-size:16px; font-weight:700;"><i class="fas fa-clipboard-list" style="color:var(--primary); margin-right:8px"></i> Laporan Guru</h3>
            
            <form action="{{ route('admin.dashboard') }}" method="GET" class="filter-form" id="filterForm" style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
                <div class="search-wrapper">
                    <input type="text" name="search" placeholder="Cari nama guru atau siswa..." value="{{ request('search') }}" onkeyup="debounceSubmit()">
                    <i class="fas fa-search"></i>
                </div>
                <select name="jenis" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                    <option value="">Semua Jenis</option>
                    <option value="Individu" {{ request('jenis') == 'Individu' ? 'selected' : '' }}>Individu</option>
                    <option value="Kelompok" {{ request('jenis') == 'Kelompok' ? 'selected' : '' }}>Kelompok</option>
                </select>
                <a href="{{ route('admin.dashboard') }}" class="filter-btn" style="text-decoration:none; background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.1);">
                    <i class="fas fa-sync"></i> Reset
                </a>
            </form>
        </div>

        <!-- Reports Table -->
        <div class="table-card">
            @if($classes->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-folder-open"></i>
                    <p>Belum ada kelas bimbingan yang ditemukan.</p>
                </div>
            @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Kelas</th>
                            <th>Guru Pengajar</th>
                            <th>Peserta/Kelompok</th>
                            <th>Jenis Bimbingan</th>
                            <th>Total Laporan</th>
                            <th style="text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($classes as $i => $class)
                        <tr>
                            <td>{{ $classes->firstItem() + $i }}</td>
                            <td>
                                <strong style="color:var(--text);font-weight:600">{{ $class->nama_kelas }}</strong><br>
                                <span class="badge {{ $class->status === 'ACTIVE' ? 'badge-individu' : 'badge-kelompok' }}" style="font-size:10px; padding:2px 6px">
                                    {{ $class->status }}
                                </span>
                            </td>
                            <td>
                                <strong>{{ optional($class->guru)->name ?? 'Tidak Diketahui' }}</strong>
                            </td>
                            <td>
                                {{ $class->jenis === 'Individu' ? optional($class->student)->name : optional($class->group)->name }}
                            </td>
                            <td>
                                <span class="badge {{ $class->jenis === 'Individu' ? 'badge-individu' : 'badge-kelompok' }}" style="font-size:11px">
                                    {{ $class->jenis }}
                                </span>
                            </td>
                            <td>
                                <span class="badge" style="background:rgba(59,130,246,.15);color:#3b82f6;padding:4px 8px">
                                    {{ $class->reports_count }} Pertemuan
                                </span>
                            </td>
                            <td style="text-align:center">
                                <a href="{{ route('admin.reports.class', $class->id) }}" style="display:inline-block;background:var(--primary);color:#fff;padding:6px 14px;border-radius:6px;text-decoration:none;font-size:13px;font-weight:500;">
                                    <i class="fas fa-folder-open"></i> Lihat Riwayat
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">
                {{ $classes->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </main>

    <!-- Photo Lightbox -->
    <div class="lightbox" id="lightbox" onclick="this.style.display='none'">
        <img id="lightboxImg" src="" alt="Foto Laporan">
    </div>

    <!-- Modal Edit Report -->
    <div class="modal-overlay" id="reportModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,.6); z-index:999; justify-content:center; align-items:center">
        <div class="history-card" style="width:100%; max-width:500px; padding:24px; position:relative; background:#ffffff; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);">
            <button onclick="closeReportModal()" style="position:absolute; right:20px; top:20px; background:none; border:none; color:var(--text-muted); cursor:pointer; font-size:18px"><i class="fas fa-times"></i></button>
            <h3 style="margin-bottom:20px; border-bottom:1px solid var(--border); padding-bottom:12px; color:var(--text)"><i class="fas fa-edit" style="color:var(--primary)"></i> Edit Laporan</h3>
            
            <form id="reportForm" method="POST">
                @csrf
                @method('PUT')
                
                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;color:var(--muted);margin-bottom:6px">Target Pembelajaran</label>
                    <textarea name="target_pembelajaran" id="edit_target" class="filter-input" rows="3" style="width:100%" required></textarea>
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;color:var(--muted);margin-bottom:6px">Pencapaian</label>
                    <textarea name="pencapaian" id="edit_pencapaian" class="filter-input" rows="3" style="width:100%" required></textarea>
                </div>
                <div style="margin-bottom:24px">
                    <label style="display:block;font-size:13px;color:var(--muted);margin-bottom:6px">Catatan Tambahan (Keterangan)</label>
                    <textarea name="keterangan" id="edit_keterangan" class="filter-input" rows="2" style="width:100%"></textarea>
                </div>

                <button type="submit" style="width:100%;background:var(--primary);color:#fff;border:none;padding:12px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <script>
        function openPhoto(src) {
            document.getElementById('lightboxImg').src = src;
            document.getElementById('lightbox').style.display = 'flex';
        }

        function editReport(report) {
            document.getElementById('edit_target').value = report.target_pembelajaran || '';
            document.getElementById('edit_pencapaian').value = report.pencapaian || '';
            document.getElementById('edit_keterangan').value = report.keterangan || '';
            document.getElementById('reportForm').action = `/admin/reports/${report.id}`;
            document.getElementById('reportModal').style.display = 'flex';
        }

        function closeReportModal() {
            document.getElementById('reportModal').style.display = 'none';
        }

        let timeout = null;
        function debounceSubmit() {
            clearTimeout(timeout);
            timeout = setTimeout(function() {
                document.getElementById('filterForm').submit();
            }, 500); // Wait for 500ms after the user stops typing
        }

        // ── Chart.js Global Defaults ──
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';
        Chart.defaults.font.family = 'Inter, sans-serif';

        const gridColor = 'rgba(255,255,255,0.06)';
        const primary   = '#3b82f6';
        const success   = '#10b981';

        // ── Chart 1: Line – Daily Trend ──
        const lineLabels = @json($reportsPerDay->pluck('date'));
        const lineCounts = @json($reportsPerDay->pluck('count'));

        new Chart(document.getElementById('chartLine'), {
            type: 'line',
            data: {
                labels: lineLabels,
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: lineCounts,
                    borderColor: primary,
                    backgroundColor: 'rgba(59,130,246,0.12)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: primary,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: gridColor } },
                    x: { grid: { color: gridColor } }
                }
            }
        });

        // ── Chart 2: Doughnut – Jenis Bimbingan ──
        new Chart(document.getElementById('chartDoughnut'), {
            type: 'doughnut',
            data: {
                labels: ['Individu', 'Kelompok'],
                datasets: [{
                    data: [{{ $individu }}, {{ $kelompok }}],
                    backgroundColor: [primary, success],
                    borderColor: 'rgba(255,255,255,0.08)',
                    borderWidth: 2,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: { legend: { display: false } }
            }
        });

        // ── Chart 3: Bar – Top Gurus ──
        const guruLabels = @json($topGurus->pluck('name'));
        const guruCounts = @json($topGurus->pluck('reports_count'));

        new Chart(document.getElementById('chartBar'), {
            type: 'bar',
            data: {
                labels: guruLabels,
                datasets: [{
                    label: 'Total Laporan',
                    data: guruCounts,
                    backgroundColor: 'rgba(59,130,246,0.7)',
                    borderColor: primary,
                    borderWidth: 1,
                    borderRadius: 6,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: gridColor } },
                    y: { grid: { display: false } }
                }
            }
        });
        function openSidebar()  { document.getElementById('adminSidebar').classList.add('open');    document.getElementById('sidebarOverlay').classList.add('open'); }
        function closeSidebar() { document.getElementById('adminSidebar').classList.remove('open'); document.getElementById('sidebarOverlay').classList.remove('open'); }
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });
    </script>
</body>
</html>
