<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'guru')->latest();
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $gurus = $query->paginate(20);
        return view('admin.gurus', compact('gurus'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'],
            'password' => Hash::make($data['password']),
            'role'     => 'guru',
        ]);

        return back()->with('success', 'Akun Guru berhasil ditambahkan.');
    }

    public function update(Request $request, User $guru)
    {
        // Pastikan hanya update guru
        if ($guru->role !== 'guru') {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', Rule::unique('users')->ignore($guru->id)],
            'phone'    => 'nullable|string|max:20',
            'password' => 'nullable|min:6'
        ]);

        $guru->name  = $data['name'];
        $guru->email = $data['email'];
        $guru->phone = $data['phone'];
        
        if (!empty($data['password'])) {
            $guru->password = Hash::make($data['password']);
        }
        
        $guru->save();

        return back()->with('success', 'Akun Guru berhasil diperbarui.');
    }

    public function destroy(User $guru)
    {
        if ($guru->role !== 'guru') {
            abort(403);
        }
        
        // Peringatan: jika guru punya laporan/kelas, cascade akan menghapusnya
        // atau kita cegah agar tidak bisa dihapus jika punya laporan.
        // Kita biarkan admin mendelete dengan disclaimer di UI.
        $guru->delete();

        return back()->with('success', 'Akun Guru berhasil dihapus.');
    }
}
