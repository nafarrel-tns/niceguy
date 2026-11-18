<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\DocumentController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\SectorController;
use App\Http\Controllers\Public\TransparencyController;
use App\Http\Controllers\Staff\StaffController;
use App\Http\Controllers\Student\StudentController;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/transparansi', [TransparencyController::class, 'index'])->name('transparansi');
Route::redirect('/laporan', '/transparansi')->name('laporan.index');
Route::get('/laporan/{report}', [TransparencyController::class, 'show'])->whereNumber('report')->name('laporan.show');
Route::get('/laporan/{report}/dokumen', [DocumentController::class, 'show'])->whereNumber('report')->name('laporan.dokumen');
Route::get('/sektor', [SectorController::class, 'index'])->name('sektor.index');
Route::get('/sektor/{sector}', [SectorController::class, 'show'])->whereNumber('sector')->name('sektor.show');
Route::view('/tentang', 'public.tentang')->name('tentang');

// ---------- Auth ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/dashboard', fn () => redirect(auth()->user()->dashboardRoute()))->middleware('auth')->name('dashboard');

// ---------- Mahasiswa ----------
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::post('/sektor/{sector}/ulasan', [StudentController::class, 'store'])->whereNumber('sector')->name('sektor.ulasan.store');

    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/ulasan', [StudentController::class, 'choose'])->name('ulasan');
        Route::get('/ulasan/saya', [StudentController::class, 'mine'])->name('ulasan.saya');
        Route::get('/ulasan/saya/{review}', [StudentController::class, 'show'])->whereNumber('review')->name('ulasan.show');
        Route::get('/profil', [ProfileController::class, 'edit'])->name('profil');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    });
});

// ---------- Staf kampus ----------
Route::middleware(['auth', 'role:campus_staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan', [StaffController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/create', [StaffController::class, 'create'])->name('laporan.create');
    Route::post('/laporan', [StaffController::class, 'store'])->name('laporan.store');
    Route::get('/laporan/{report}', [StaffController::class, 'show'])->whereNumber('report')->name('laporan.show');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
});

// ---------- Admin / auditor ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/verifikasi', [AdminController::class, 'verifications'])->name('verifikasi.index');
    Route::get('/verifikasi/{report}', [AdminController::class, 'verification'])->whereNumber('report')->name('verifikasi.show');

    Route::get('/ulasan', [AdminController::class, 'reviews'])->name('ulasan');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
});
