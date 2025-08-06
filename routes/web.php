<?php

use App\Models\Student;
use App\Models\Presence;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\ScoreController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Auth\PembinaAuthController;
use App\Http\Controllers\DashboardController;

// Halaman utama
Route::get('/', function () {
    return view('home');
})->name('home');

// Halaman register
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Halaman login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard (hanya bisa diakses setelah login)

Route::get('/dashboard', function () {
    $jumlahStudent = Student::count();
    
    // Ambil tanggal hari ini
    $today = now()->format('Y-m-d');

    // Hitung jumlah hadiran, izin, dan alpa
    $jumlahHadir = Presence::where('status', 'hadir')->whereDate('created_at', $today)->count();
    $jumlahIzin = Presence::where('status', 'izin')->whereDate('created_at', $today)->count();
    $jumlahAlpa = Presence::where('status', 'alpa')->whereDate('created_at', $today)->count();

    return view('dashboard', compact('jumlahStudent', 'jumlahHadir', 'jumlahIzin', 'jumlahAlpa'));
})->middleware('auth')->name('dashboard');

// CRUD students (butuh login)
Route::resource('students', StudentController::class)->middleware('auth');

Route::resource('pembina', \App\Http\Controllers\PembinaController::class);

// Presensi
    Route::get('presences', [PresenceController::class, 'index'])->name('presences.index');
    Route::get('presences/create', [PresenceController::class, 'create'])->name('presences.create');
    Route::post('presences', [PresenceController::class, 'store'])->name('presences.store');
    Route::get('presences/{presence}/edit', [PresenceController::class, 'edit'])->name('presences.edit');
    Route::put('presences/{presence}', [PresenceController::class, 'update'])->name('presences.update');
    Route::delete('presences/{presence}', [PresenceController::class, 'destroy'])->name('presences.destroy');

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/generate', [ReportController::class, 'generate'])->name('reports.generate');

    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login'); // arahkan ke halaman login setelah logout
    })->name('logout');

    Route::resource('scores', ScoreController::class);

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');
     Route::get('/reports/pdf', [ReportController::class, 'exportPDF'])->name('reports.pdf');

