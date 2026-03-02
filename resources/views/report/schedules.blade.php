@extends('layouts.guru')
@section('title', 'Tugas & Catatan Bimbingan')
@section('content')

<div class="page-header">
    <h1><i class="fas fa-tasks" style="color:#3b82f6;margin-right:8px"></i>Tugas & Catatan Mengajar</h1>
    <p>Daftar tugas atau catatan bimbingan dari Admin untuk kelas Anda</p>
</div>

@if($schedules->isEmpty())
    <div class="history-card" style="padding:50px 20px;text-align:center;color:#94a3b8;margin-bottom:20px">
        <i class="fas fa-clipboard-check" style="font-size:44px;display:block;margin-bottom:14px"></i>
        <p>Belum ada catatan atau tugas dari Admin.</p>
    </div>
@else
    <div class="history-card">
        <div class="table-wrap">
            <table>
                <thead><tr>
                    <th>Kelas</th><th>Jenis / Target</th><th>Catatan / Tugas</th>
                </tr></thead>
                <tbody>
                @foreach($schedules as $s)
                @php
                    $class = $s->bimbinganClass;
                    $targetName = $class->jenis === 'Individu' ? optional($class->student)->name : optional($class->group)->name;
                @endphp
                <tr>
                    <td><strong>{{ $class->nama_kelas }}</strong></td>
                    <td>
                        <span class="badge {{ $class->jenis==='Individu'?'badge-individu':'badge-kelompok' }}" style="font-size:11px">
                            {{ $class->jenis }}
                        </span><br>
                        <small style="color:#94a3b8; display:inline-block; margin-top:4px">{{ $targetName ?? '—' }}</small>
                    </td>
                    <td class="keterangan-cell">{{ $s->notes ?? '—' }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@endsection
