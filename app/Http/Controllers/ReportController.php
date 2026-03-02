<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Student;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function create()
    {
        // Guru hanya bisa memilih kelas aktif yang diampu olehnya
        $activeClasses = \App\Models\BimbinganClass::with(['student', 'group'])
            ->where('guru_id', Auth::id())
            ->where('status', 'ACTIVE')
            ->get();
            
        return view('report.create', compact('activeClasses'));
    }

    public function history()
    {
        $classes = \App\Models\BimbinganClass::with(['student', 'group'])
            ->withCount('reports')
            ->where('guru_id', Auth::id())
            ->latest()
            ->paginate(10);
            
        return view('report.history', compact('classes'));
    }

    public function historyByClass($id)
    {
        $bimbinganClass = \App\Models\BimbinganClass::with(['student', 'group'])->findOrFail($id);
        
        // Pastikan kelas ini milik guru yang login
        if ($bimbinganClass->guru_id !== Auth::id()) {
            abort(403);
        }

        $reports = Report::where('bimbingan_class_id', $id)
                         ->latest()
                         ->paginate(10);
                         
        return view('report.history_class', compact('bimbinganClass', 'reports'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bimbingan_class_id'  => 'required|exists:bimbingan_classes,id',
            'target_pembelajaran' => 'required|string',
            'pencapaian'          => 'required|string',
            'keterangan'          => 'nullable|string',
            'photo_base64'        => 'required|string',
            'latitude'            => 'nullable|string',
            'longitude'           => 'nullable|string',
            'location_name'       => 'nullable|string',
            'patokan_lokasi'      => 'nullable|string',
            'waktu_capture'       => 'nullable|string',
        ]);

        $bimbinganClass = \App\Models\BimbinganClass::with(['student', 'group'])->findOrFail($data['bimbingan_class_id']);
        
        // Define backward compatibility string for bimbingan_name
        $bimbinganName = $bimbinganClass->jenis === 'Individu' 
            ? optional($bimbinganClass->student)->name 
            : optional($bimbinganClass->group)->name;

        // Hitung pertemuan ke berapa berdasarkan jumlah laporan di kelas ini sebelumnya
        $pertemuanKe = \App\Models\Report::where('bimbingan_class_id', $bimbinganClass->id)->count() + 1;

        Report::create([
            'user_id'             => Auth::id(),
            'bimbingan_class_id'  => $bimbinganClass->id,
            'pertemuan_ke'        => $pertemuanKe,
            'jenis_bimbingan'     => $bimbinganClass->jenis,
            'bimbingan_name'      => $bimbinganName ?? 'Tidak Diketahui',
            'target_pembelajaran' => $data['target_pembelajaran'],
            'pencapaian'          => $data['pencapaian'],
            'keterangan'          => $data['keterangan'] ?? null,
            'latitude'           => $data['latitude'] ?? null,
            'longitude'          => $data['longitude'] ?? null,
            'location_name'      => $data['location_name'] ?? null,
            'patokan_lokasi'     => $data['patokan_lokasi'] ?? null,
            'waktu_capture'      => $data['waktu_capture'] ?? null,
            'photo_base64'       => $data['photo_base64'],
        ]);

        return back()->with('success', 'Laporan berhasil dikirim!');
    }
}
