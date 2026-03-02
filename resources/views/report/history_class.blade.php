@extends('layouts.guru')
@section('title', 'Riwayat Laporan - Mentor Report')
@section('content')

<div class="page-header" style="display:flex; justify-content:space-between; align-items:center;">
    <div>
        <h1><i class="fas fa-folder-open" style="color:#3b82f6;margin-right:8px"></i>Riwayat: {{ $bimbinganClass->nama_kelas }}</h1>
        <p>Laporan dari kelas {{ $bimbinganClass->jenis === 'Individu' ? optional($bimbinganClass->student)->name : optional($bimbinganClass->group)->name }}</p>
    </div>
    <a href="{{ route('report.history') }}" style="background:var(--card-bg); border:1px solid var(--border); padding:8px 16px; border-radius:6px; color:var(--text); text-decoration:none; font-weight:500;">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="history-card">
    @if($reports->isEmpty())
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>Anda belum memiliki laporan.</p>
            <a href="{{ route('report.create') }}"><i class="fas fa-plus"></i> Buat Laporan Pertama</a>
        </div>
    @else
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Waktu</th>
                    <th>Jenis/Target</th>
                    <th>Target Pembelajaran</th>
                    <th>Pencapaian</th>
                    <th>Catatan Tambahan</th>
                    <th>Lokasi</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reports as $i => $report)
                <tr>
                    <td>{{ $reports->firstItem() + $i }}</td>
                    <td style="white-space:nowrap">
                        {{ \Carbon\Carbon::parse($report->waktu_capture)->setTimezone('Asia/Jakarta')->format('d M Y') }}<br>
                        <small class="muted-text">{{ \Carbon\Carbon::parse($report->waktu_capture)->setTimezone('Asia/Jakarta')->format('H:i') }}</small><br>
                        @if($report->pertemuan_ke)
                            <span class="badge" style="background:rgba(59,130,246,.15);color:#3b82f6;font-size:10px;margin-top:4px">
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
                    <td style="min-width: 150px; line-height: 1.4; color:var(--text-primary);">
                        {{ $report->target_pembelajaran ?? '-' }}
                    </td>
                    <td style="min-width: 150px; line-height: 1.4; color:var(--text-primary);">
                        {{ $report->pencapaian ?? '-' }}
                    </td>
                    <td style="min-width: 150px; line-height: 1.4; color:#64748b; font-style: italic;">
                        {{ $report->keterangan ?? '-' }}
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
                            <span class="muted-text">-</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $photos = json_decode($report->photo_base64, true);
                            if (!is_array($photos)) $photos = [$report->photo_base64];
                        @endphp
                        <div class="thumb-row">
                            @foreach(array_slice($photos, 0, 3) as $photo)
                                <img src="{{ $photo }}" class="hist-thumb" onclick="openPhoto('{{ $photo }}')" alt="foto">
                            @endforeach
                            @if(count($photos) > 3)
                                <span class="muted-text" style="font-size:12px;align-self:center">+{{ count($photos) - 3 }}</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">
        {{ $reports->links() }}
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
