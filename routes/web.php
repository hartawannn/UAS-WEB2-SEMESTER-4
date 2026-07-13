<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\gantiPasswordController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KelasController; 

// Halaman Utama & Auth
Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// GROUP 1: Semua User yang Sudah Login (Admin, Guru, Siswa)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    
    // Rute Nilai diletakkan di sini agar Siswa bisa melihat nilainya sendiri
    Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
});

// ==========================================
// GROUP 2: Khusus Role Admin
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('guru', GuruController::class);
    Route::resource('kelas', KelasController::class); 
    Route::resource('jadwal', JadwalController::class)->except(['index']);
    
    Route::delete('siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
    
    Route::get('/change-password', [gantiPasswordController::class, 'index'])->name('change.password');
    Route::post('/change-password', [gantiPasswordController::class, 'store'])->name('change.password.update');
});

// ==========================================
// GROUP 3: Khusus Input Nilai (Admin dan Guru)
// ==========================================
Route::middleware(['auth', 'role:admin,guru'])->group(function () {
    Route::get('/nilai/create', [NilaiController::class, 'create'])->name('nilai.create');
    Route::post('/nilai', [NilaiController::class, 'store'])->name('nilai.store');
    
    // Kelola Siswa
    Route::resource('siswa', SiswaController::class)->except(['destroy']);
});