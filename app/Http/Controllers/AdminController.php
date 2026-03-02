<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Student;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function members(Request $request)
    {
        $studentsQuery = Student::orderBy('name');
        $groupsQuery   = Group::orderBy('name');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $studentsQuery->where('name', 'like', "%{$search}%");
            $groupsQuery->where('name', 'like', "%{$search}%");
        }
        
        $students = $studentsQuery->get();
        $groups   = $groupsQuery->get();
        
        return view('admin.members', compact('students', 'groups'));
    }

    public function dashboard(Request $request)
    {
        $query = \App\Models\BimbinganClass::with(['guru', 'student', 'group'])->withCount('reports')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kelas', 'like', "%{$search}%")
                  ->orWhereHas('guru', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $classes      = $query->paginate(15);
        $totalReports = Report::count();
        $totalGurus   = User::where('role', 'guru')->count();
        $todayReports = Report::whereDate('created_at', Carbon::today())->count();

        // ── Chart 1: Reports per day (last 14 days) ──
        $last14Days = collect(range(13, 0))->map(fn($d) => Carbon::today()->subDays($d));
        $reportsPerDay = $last14Days->map(fn($date) => [
            'date'  => $date->format('d/m'),
            'count' => Report::whereDate('created_at', $date)->count(),
        ]);

        // ── Chart 2: Jenis Bimbingan Ratio ──
        $individu = Report::where('jenis_bimbingan', 'Individu')->count();
        $kelompok = Report::where('jenis_bimbingan', 'Kelompok')->count();

        // ── Chart 3: Top 5 Active Gurus ──
        $topGurus = User::where('role', 'guru')
            ->withCount('reports')
            ->orderByDesc('reports_count')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'classes', 'totalReports', 'totalGurus', 'todayReports',
            'reportsPerDay', 'individu', 'kelompok', 'topGurus'
        ));
    }

    public function updateReport(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $request->validate([
            'target_pembelajaran' => 'nullable|string',
            'pencapaian'          => 'nullable|string',
            'keterangan'          => 'nullable|string',
        ]);

        $report->update([
            'target_pembelajaran' => $request->target_pembelajaran,
            'pencapaian'          => $request->pencapaian,
            'keterangan'          => $request->keterangan,
        ]);

        return back()->with('success', 'Laporan Guru berhasil diperbarui.');
    }

    public function destroyReport($id)
    {
        $report = Report::findOrFail($id);
        $report->delete();
        return back()->with('success', 'Laporan Guru berhasil dihapus.');
    }

    public function reportsByClass(Request $request, $id)
    {
        $bimbinganClass = \App\Models\BimbinganClass::with(['guru', 'student', 'group'])->findOrFail($id);
        $reports = Report::with('user')->where('bimbingan_class_id', $id)->latest()->paginate(15);
        
        return view('admin.reports_class', compact('bimbinganClass', 'reports'));
    }
}
