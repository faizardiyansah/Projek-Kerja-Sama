<?php

use App\Http\Controllers\KerjaSamaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PengajuanSuratController;
use App\Http\Controllers\PengajuanKerjaSamaController;
use Illuminate\Support\Facades\Route;

// ========================
// AUTH ROUTES
// ========================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========================
// PUBLIC / MEMBER ROUTES (butuh login)
// ========================
Route::middleware(['auth.user'])->group(function () {
    Route::get('/', [KerjaSamaController::class, 'index'])->name('dashboard');
    Route::get('/projects', [KerjaSamaController::class, 'projects'])->name('projects');
    Route::get('/analytics', [KerjaSamaController::class, 'analytics'])->name('analytics');

    Route::get('/report/create', [KerjaSamaController::class, 'create'])->name('kerja-sama.create');
    Route::post('/report', [KerjaSamaController::class, 'store'])->name('kerja-sama.store');
    Route::get('/report/{kode}', [KerjaSamaController::class, 'show'])->name('kerja-sama.show');
    Route::get('/report/{kode}/edit', [KerjaSamaController::class, 'edit'])->name('kerja-sama.edit');
    Route::put('/report/{kode}', [KerjaSamaController::class, 'update'])->name('kerja-sama.update');
    Route::delete('/report/{kode}', [KerjaSamaController::class, 'destroy'])->name('kerja-sama.destroy');

    Route::get('/export', [KerjaSamaController::class, 'export'])->name('kerja-sama.export');

    // Pengajuan Surat (Member - surat menyurat)
    Route::get('/pengajuan', [PengajuanSuratController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/create', [PengajuanSuratController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [PengajuanSuratController::class, 'store'])->name('pengajuan.store');
    Route::get('/pengajuan/{pengajuan}', [PengajuanSuratController::class, 'show'])->name('pengajuan.show');
    Route::get('/pengajuan/{pengajuan}/edit', [PengajuanSuratController::class, 'edit'])->name('pengajuan.edit');
    Route::put('/pengajuan/{pengajuan}', [PengajuanSuratController::class, 'update'])->name('pengajuan.update');
    Route::delete('/pengajuan/{pengajuan}', [PengajuanSuratController::class, 'destroy'])->name('pengajuan.destroy');

    // Pengajuan Kerja Sama (Member - lihat status laporan yang diajukan)
    Route::get('/pengajuan-ks', [PengajuanKerjaSamaController::class, 'index'])->name('pengajuan-ks.index');
    Route::get('/pengajuan-ks/{pengajuanKs}', [PengajuanKerjaSamaController::class, 'show'])->name('pengajuan-ks.show');
    Route::delete('/pengajuan-ks/{pengajuanKs}', [PengajuanKerjaSamaController::class, 'destroy'])->name('pengajuan-ks.destroy');
});

// ========================
// ADMIN ROUTES (butuh login + role admin)
// ========================
Route::middleware(['auth.user', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Manajemen Member & Admin
    Route::get('/members', [AdminController::class, 'members'])->name('members');
    Route::get('/members/create', [AdminController::class, 'createMember'])->name('members.create');
    Route::post('/members', [AdminController::class, 'storeMember'])->name('members.store');
    Route::get('/members/{user}/edit', [AdminController::class, 'editMember'])->name('members.edit');
    Route::put('/members/{user}', [AdminController::class, 'updateMember'])->name('members.update');
    Route::delete('/members/{user}', [AdminController::class, 'destroyMember'])->name('members.destroy');
    Route::patch('/members/{user}/toggle-status', [AdminController::class, 'toggleMemberStatus'])->name('members.toggle-status');

    // Profil Admin
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');

    // Pengajuan Surat (letter requests dari member)
    Route::get('/pengajuan', [AdminController::class, 'pengajuan'])->name('pengajuan');
    Route::get('/pengajuan/{pengajuan}', [AdminController::class, 'showPengajuan'])->name('pengajuan.show');
    Route::get('/pengajuan/{pengajuan}/edit', [AdminController::class, 'editPengajuan'])->name('pengajuan.edit');
    Route::put('/pengajuan/{pengajuan}', [AdminController::class, 'updatePengajuan'])->name('pengajuan.update');
    Route::patch('/pengajuan/{pengajuan}/approve', [AdminController::class, 'approvePengajuan'])->name('pengajuan.approve');
    Route::patch('/pengajuan/{pengajuan}/reject', [AdminController::class, 'rejectPengajuan'])->name('pengajuan.reject');

    // Pengajuan Kerja Sama — APPROVAL dari member
    Route::get('/pengajuan-ks', [AdminController::class, 'pengajuanKs'])->name('pengajuan-ks');
    Route::get('/pengajuan-ks/{pengajuanKs}', [AdminController::class, 'showPengajuanKs'])->name('pengajuan-ks.show');
    Route::patch('/pengajuan-ks/{pengajuanKs}/approve', [AdminController::class, 'approvePengajuanKs'])->name('pengajuan-ks.approve');
    Route::patch('/pengajuan-ks/{pengajuanKs}/reject', [AdminController::class, 'rejectPengajuanKs'])->name('pengajuan-ks.reject');
    
    // Hasil Survei Manfaat
    Route::get('/survei', [AdminController::class, 'survei'])->name('survei');
    Route::get('/survei/export', [AdminController::class, 'exportSurvei'])->name('survei.export');
    Route::get('/survei/{survei}', [AdminController::class, 'showSurvei'])->name('survei.show');
    Route::delete('/survei/{survei}', [AdminController::class, 'destroySurvei'])->name('survei.destroy');

    // Manajemen Data Kerja Sama (MOU/PKS)
    Route::get('/kerja-sama', [AdminController::class, 'kerjaSamaIndex'])->name('kerja-sama');
    Route::get('/kerja-sama/{kode}/edit', [AdminController::class, 'editKerjaSama'])->name('kerja-sama.edit');
    Route::put('/kerja-sama/{kode}', [AdminController::class, 'updateKerjaSama'])->name('kerja-sama.update');
    Route::delete('/kerja-sama/{kode}', [AdminController::class, 'destroyKerjaSama'])->name('kerja-sama.destroy');
});
