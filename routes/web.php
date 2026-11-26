<?php

use App\Http\Controllers\Admin\AdminController;
<<<<<<< HEAD
use App\Http\Controllers\Admin\SectorAdminController;
=======
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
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
<<<<<<< HEAD
Route::get('/laporan', [TransparencyController::class, 'directory'])->name('laporan.index');
=======
Route::redirect('/laporan', '/transparansi')->name('laporan.index');
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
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
<<<<<<< HEAD
    Route::get('/laporan/{report}/edit', [StaffController::class, 'edit'])->whereNumber('report')->name('laporan.edit');
    Route::put('/laporan/{report}', [StaffController::class, 'update'])->whereNumber('report')->name('laporan.update');
=======
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
});

// ---------- Admin / auditor ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/verifikasi', [AdminController::class, 'verifications'])->name('verifikasi.index');
    Route::get('/verifikasi/{report}', [AdminController::class, 'verification'])->whereNumber('report')->name('verifikasi.show');
<<<<<<< HEAD
    Route::post('/verifikasi/{report}/approve', [AdminController::class, 'approve'])->whereNumber('report')->name('verifikasi.approve');
    Route::post('/verifikasi/{report}/reject', [AdminController::class, 'reject'])->whereNumber('report')->name('verifikasi.reject');

    Route::get('/ulasan', [AdminController::class, 'reviews'])->name('ulasan');
    Route::post('/ulasan/{review}/moderasi', [AdminController::class, 'moderate'])->whereNumber('review')->name('ulasan.moderate');

    Route::get('/sektor', [SectorAdminController::class, 'index'])->name('sektor.index');
    Route::get('/sektor/create', [SectorAdminController::class, 'create'])->name('sektor.create');
    Route::post('/sektor', [SectorAdminController::class, 'store'])->name('sektor.store');
    Route::get('/sektor/{sector}/edit', [SectorAdminController::class, 'edit'])->whereNumber('sector')->name('sektor.edit');
    Route::put('/sektor/{sector}', [SectorAdminController::class, 'update'])->whereNumber('sector')->name('sektor.update');
    Route::delete('/sektor/{sector}', [SectorAdminController::class, 'destroy'])->whereNumber('sector')->name('sektor.destroy');

    Route::get('/pengguna', [AdminController::class, 'users'])->name('pengguna');
    Route::put('/pengguna/{user}/role', [AdminController::class, 'updateRole'])->whereNumber('user')->name('pengguna.role');
=======

    Route::get('/ulasan', [AdminController::class, 'reviews'])->name('ulasan');
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
});
