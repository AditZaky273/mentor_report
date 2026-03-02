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

        <!-- Header Detail Kelas -->
        <div class="filter-card" style="margin-bottom: 24px; display:flex; justify-content:space-between; align-items:center;">
            <div>
                <h3 style="font-size:18px; font-weight:700;"><i class="fas fa-folder-open" style="color:var(--primary); margin-right:8px"></i> Laporan: {{ $bimbinganClass->nama_kelas }}</h3>
                <p style="color:var(--muted); font-size:13px; margin-top:4px;">Guru: <b>{{ optional($bimbinganClass->guru)->name ?? '-' }}</b> • Peserta: <b>{{ $bimbinganClass->jenis === 'Individu' ? optional($bimbinganClass->student)->name : optional($bimbinganClass->group)->name }}</b></p>
            </div>
            <a href="{{ route('admin.dashboard') }}" style="background:var(--card-bg); border:1px solid var(--border); padding:8px 16px; border-radius:6px; color:var(--text); text-decoration:none; font-weight:500;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Reports Table -->
        <div class="table-card">
            @if($reports->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Belum ada laporan yang ditemukan.</p>
                </div>
            @else
            <div class="table-wrap report-table">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Guru</th>
                            <th>Waktu</th>
                            <th>Kelas / Jenis</th>
                            <th>Target Pembelajaran</th>
                            <th>Pencapaian</th>
                            <th>Catatan Tambahan</th>
                            <th>Lokasi</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports as $i => $report)
                        <tr>
                            <td>{{ $reports->firstItem() + $i }}</td>
                            <td>
                                <strong>{{ optional($report->user)->name ?? 'Tidak Diketahui' }}</strong><br>
                                <small>{{ optional($report->user)->email }}</small>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($report->waktu_capture)->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }}<br>
                                @if($report->pertemuan_ke)
                                    <span class="badge" style="background:rgba(59,130,246,.15);color:#3b82f6;font-size:10px;margin-top:4px;padding:2px 8px">
                                        Pertemuan Ke-{{ $report->pertemuan_ke }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $report->jenis_bimbingan === 'Individu' ? 'badge-individu' : 'badge-kelompok' }}" style="font-size:11px">
                                    {{ $report->jenis_bimbingan }}
                                </span><br>
                                <small style="color:#94a3b8; display:inline-block; margin-top:4px">{{ $report->bimbingan_name }}</small>
                            </td>
                            <td>
                                <div class="truncate-cell" title="{{ $report->target_pembelajaran ?? '-' }}">
                                    {{ $report->target_pembelajaran ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="truncate-cell" title="{{ $report->pencapaian ?? '-' }}">
                                    {{ $report->pencapaian ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="truncate-cell" style="color:#64748b; font-style: italic;" title="{{ $report->keterangan ?? '-' }}">
                                    {{ $report->keterangan ?? '-' }}
                                </div>
                            </td>
                            <td class="lokasi-cell">
                                @if($report->patokan_lokasi)
                                    <div style="margin-bottom:6px; font-weight:500;">
                                        <i class="fas fa-home" style="color:#10b981;margin-right:4px"></i> {{ $report->patokan_lokasi }}
                                    </div>
                                @endif

                                @if($report->location_name)
                                    <span style="font-size:11px; color:#94a3b8"><i class="fas fa-map-marker-alt" style="color:#3b82f6;margin-right:2px"></i> {{ $report->location_name }}</span>
                                    @if($report->latitude && $report->longitude)
                                        <br><a href="https://maps.google.com/?q={{ $report->latitude }},{{ $report->longitude }}"
                                               target="_blank" class="map-link" style="font-size:11px; margin-top:4px; display:inline-block">
                                            <i class="fas fa-external-link-alt"></i> Lihat Peta
                                        </a>
                                    @endif
                                @elseif($report->latitude && $report->longitude)
                                    <a href="https://maps.google.com/?q={{ $report->latitude }},{{ $report->longitude }}"
                                       target="_blank" class="map-link">
                                        <i class="fas fa-map-marker-alt"></i> Lihat Peta
                                    </a>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $photos = json_decode($report->photo_base64, true);
                                    if (!is_array($photos)) $photos = [$report->photo_base64];
                                @endphp
                                <div class="admin-thumbs">
                                    @foreach(array_slice($photos, 0, 3) as $photo)
                                        <img src="{{ $photo }}" alt="foto" class="admin-thumb"
                                             onclick="openPhoto('{{ $photo }}')">
                                    @endforeach
                                    @if(count($photos) > 3)
                                        <span class="more-photos">+{{ count($photos) - 3 }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="action-cell">
                                <button class="btn-icon edit" onclick="editReport({{ $report->toJson() }})" title="Edit Laporan">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <form action="{{ route('admin.reports.destroy', $report->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-icon del" title="Hapus Laporan">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">
                {{ $reports->withQueryString()->links() }}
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
                    <input type="text" name="pencapaian" id="edit_pencapaian" class="filter-input" style="width:100%">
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


        function openSidebar()  { document.getElementById('adminSidebar').classList.add('open');    document.getElementById('sidebarOverlay').classList.add('open'); }
        function closeSidebar() { document.getElementById('adminSidebar').classList.remove('open'); document.getElementById('sidebarOverlay').classList.remove('open'); }
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });
    </script>
</body>
</html>
