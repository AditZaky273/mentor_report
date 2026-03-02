<?php

namespace App\Http\Controllers;

use App\Models\BimbinganClass;
use App\Models\User;
use App\Models\Student;
use App\Models\Group;
use Illuminate\Http\Request;

class BimbinganClassController extends Controller
{
    public function index(Request $request)
    {
        $query = BimbinganClass::with(['guru', 'student', 'group'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_kelas', 'like', "%{$search}%")
                  ->orWhereHas('guru', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }

        $classes = $query->paginate(15);
        $gurus = User::where('role', 'guru')->orderBy('name')->get();
        $students = Student::orderBy('name')->get();
        $groups = Group::orderBy('name')->get();

        return view('admin.classes', compact('classes', 'gurus', 'students', 'groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'guru_id'    => 'required|exists:users,id',
            'jenis'      => 'required|in:Individu,Kelompok',
            'student_id' => 'required_if:jenis,Individu|nullable|exists:students,id',
            'group_id'   => 'required_if:jenis,Kelompok|nullable|exists:groups,id',
        ]);

        $data = $request->all();
        // Clear conflicting nullables based on type
        if ($data['jenis'] === 'Individu') {
            $data['group_id'] = null;
        } else {
            $data['student_id'] = null;
        }

        BimbinganClass::create($data);

        return back()->with('success', 'Kelas Bimbingan berhasil dibuat.');
    }

    public function update(Request $request, $id)
    {
        $bimbinganClass = BimbinganClass::findOrFail($id);

        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'guru_id'    => 'required|exists:users,id',
            'jenis'      => 'required|in:Individu,Kelompok',
            'student_id' => 'required_if:jenis,Individu|nullable|exists:students,id',
            'group_id'   => 'required_if:jenis,Kelompok|nullable|exists:groups,id',
            'status'     => 'required|in:ACTIVE,CLOSED',
        ]);

        $data = $request->all();
        if ($data['jenis'] === 'Individu') {
            $data['group_id'] = null;
        } else {
            $data['student_id'] = null;
        }

        $bimbinganClass->update($data);

        return back()->with('success', 'Data Kelas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            $bimbinganClass = BimbinganClass::findOrFail($id);
            $bimbinganClass->delete();
            return back()->with('success', 'Kelas Bimbingan berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors('Tidak dapat menghapus Kelas ini karena sudah memiliki Jadwal atau Laporan yang tertaut. Silakan ubah Status kelas menjadi "Ditutup" sebagai gantinya.');
        }
    }
}
