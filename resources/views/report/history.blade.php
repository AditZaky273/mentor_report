@extends('layouts.guru')
@section('title', 'Riwayat Laporan - Mentor Report')
@section('content')

<div class="page-header">
    <h1><i class="fas fa-history" style="color:#3b82f6;margin-right:8px"></i>Riwayat Laporan Saya</h1>
    <p>Semua laporan mengajar yang sudah Anda kirimkan</p>
</div>

<div class="history-card">
    @if($classes->isEmpty())
        <div class="empty-state">
            <i class="fas fa-folder-open"></i>
            <p>Anda belum memiliki kelas aktif atau riwayat laporan.</p>
            <a href="{{ route('report.create') }}"><i class="fas fa-plus"></i> Buat Laporan Pertama</a>
        </div>
    @else
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kelas</th>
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
                    <td><strong style="color:var(--text);font-weight:600">{{ $class->nama_kelas }}</strong></td>
                    <td>{{ $class->jenis === 'Individu' ? optional($class->student)->name : optional($class->group)->name }}</td>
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
                        <a href="{{ route('report.history.class', $class->id) }}" style="display:inline-block;background:var(--primary);color:#fff;padding:6px 14px;border-radius:6px;text-decoration:none;font-size:13px;font-weight:500;">
                            <i class="fas fa-folder-open"></i> Lihat Riwayat
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">
        {{ $classes->links() }}
    </div>
    @endif
</div>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" onclick="this.style.display='none'">
    <img id="lightboxImg" src="" alt="Foto Laporan">
</div>
<script>
    function openPhoto(src) {
        document.getElementById('lightboxImg').src = src;
        document.getElementById('lightbox').style.display = 'flex';
    }
</script>
@endsection
