<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Group;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BimbinganClassController;

// ──────────────────────────────
//  Auth Routes
// ──────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ──────────────────────────────
//  Guru Routes (require login)
// ──────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/', [ReportController::class, 'create'])->name('report.create');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/riwayat', [ReportController::class, 'history'])->name('report.history');
    Route::get('/riwayat/class/{id}', [ReportController::class, 'historyByClass'])->name('report.history.class');

    // Profile Routes
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profil/info', [ProfileController::class, 'updateInfo'])->name('profile.update.info');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.update.password');
    Route::post('/profil/photo', [ProfileController::class, 'updatePhoto'])->name('profile.update.photo');
});

use App\Http\Controllers\Admin\GuruController;

// ──────────────────────────────
//  Admin Routes (require login + admin role)
// ──────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', function () {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Akses ditolak. Hanya Admin yang diperbolehkan.');
        }
        return app(AdminController::class)->dashboard(request());
    })->name('admin.dashboard');

    // Guru Management
    Route::resource('admin/gurus', GuruController::class, [
        'as' => 'admin'
    ])->except(['create', 'show', 'edit']);

    Route::get('/admin/members', function () {
        if (!auth()->user()->isAdmin()) abort(403);
        return app(AdminController::class)->members(request());
    })->name('admin.members');

    Route::get('/admin/classes', function (Request $request) {
        if (!auth()->user()->isAdmin()) abort(403);
        return app(BimbinganClassController::class)->index($request);
    })->name('admin.classes');

    Route::post('/admin/classes', function (Request $request) {
        if (!auth()->user()->isAdmin()) abort(403);
        return app(BimbinganClassController::class)->store($request);
    })->name('admin.classes.store');

    Route::put('/admin/classes/{id}', function (Request $request, $id) {
        if (!auth()->user()->isAdmin()) abort(403);
        return app(BimbinganClassController::class)->update($request, $id);
    })->name('admin.classes.update');

    Route::delete('/admin/classes/{id}', function ($id) {
        if (!auth()->user()->isAdmin()) abort(403);
        return app(BimbinganClassController::class)->destroy($id);
    })->name('admin.classes.destroy');

    Route::put('/admin/reports/{id}', function (Request $request, $id) {
        if (!auth()->user()->isAdmin()) abort(403);
        return app(AdminController::class)->updateReport($request, $id);
    })->name('admin.reports.update');

    Route::delete('/admin/reports/{id}', function ($id) {
        if (!auth()->user()->isAdmin()) abort(403);
        return app(AdminController::class)->destroyReport($id);
    })->name('admin.reports.destroy');

    Route::get('/admin/reports/class/{id}', function ($id) {
        if (!auth()->user()->isAdmin()) abort(403);
        return app(AdminController::class)->reportsByClass(request(), $id);
    })->name('admin.reports.class');
});

// ──────────────────────────────
//  API: Member Management (Admin Only)
// ──────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/api/students', function (Request $request) {
        if (!auth()->user()->isAdmin()) abort(403);
        $request->validate(['name' => 'required|string|max:255']);
        $student = Student::create(['name' => $request->name]);
        return response()->json(['success' => true, 'student' => $student]);
    });

    Route::post('/api/students/{id}', function (Request $request, $id) {
        if (!auth()->user()->isAdmin()) abort(403);
        $request->validate(['name' => 'required|string|max:255']);
        $student = Student::findOrFail($id);
        $student->update(['name' => $request->name]);
        return response()->json(['success' => true]);
    });

    Route::delete('/api/students/{id}', function ($id) {
        if (!auth()->user()->isAdmin()) abort(403);
        Student::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    });

    Route::post('/api/groups', function (Request $request) {
        if (!auth()->user()->isAdmin()) abort(403);
        $request->validate(['name' => 'required|string|max:255']);
        $group = Group::create(['name' => $request->name]);
        return response()->json(['success' => true, 'group' => $group]);
    });

    Route::post('/api/groups/{id}', function (Request $request, $id) {
        if (!auth()->user()->isAdmin()) abort(403);
        $request->validate(['name' => 'required|string|max:255']);
        $group = Group::findOrFail($id);
        $group->update(['name' => $request->name]);
        return response()->json(['success' => true]);
    });

    Route::delete('/api/groups/{id}', function ($id) {
        if (!auth()->user()->isAdmin()) abort(403);
        Group::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    });
});
