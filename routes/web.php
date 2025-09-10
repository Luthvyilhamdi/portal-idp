<?php

use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MasterKompetensiController;
use App\Http\Controllers\ProgramPengembanganController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaturanController;
use Illuminate\Support\Facades\Route;

// ====================== AUTH ======================
Route::get('/', [AuthController::class, 'showLogin'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');

// ====================== KARYAWAN ======================
Route::resource('karyawans', KaryawanController::class)->middleware('auth');

// ====================== PROGRAM PENGEMBANGAN ======================
Route::get('/program-pengembangan', [ProgramPengembanganController::class, 'index'])->middleware('auth')->name('program-pengembangan.index');
Route::get('/program-pengembangan/export', [ProgramPengembanganController::class, 'export'])->middleware('auth')->name('program-pengembangan.export');
Route::get('/program-pengembangan/{id}', [ProgramPengembanganController::class, 'show'])->middleware('auth')->name('program-pengembangan.show');

// ====================== MASTER KOMPETENSI ======================
Route::resource('master-kompetensi', MasterKompetensiController::class)->middleware('auth');

// ====================== LAPORAN ======================
Route::get('/laporan', [LaporanController::class, 'index'])->middleware('auth')->name('laporan.index');
Route::resource('laporan', LaporanController::class)->middleware('auth');
Route::get('laporan/{id}/edit', [LaporanController::class, 'edit'])->middleware('auth')->name('laporan.edit');
Route::put('laporan/{id}', [LaporanController::class, 'update'])->middleware('auth')->name('laporan.update');

// ====================== PENGATURAN ======================
Route::middleware(['auth'])->group(function () {
    // Profil akun
    Route::get('/pengaturan/profil', [PengaturanController::class, 'profil'])->name('pengaturan.profil');
    Route::post('/pengaturan/profil', [PengaturanController::class, 'updateProfil'])->name('pengaturan.profil.update');

    // Preferensi
    Route::get('/pengaturan/preferensi', [PengaturanController::class, 'preferensi'])->name('pengaturan.preferensi');
    Route::post('/pengaturan/preferensi', [PengaturanController::class, 'updatePreferensi'])->name('pengaturan.preferensi.update');

    // Manajemen user (khusus admin → nanti pakai middleware isAdmin)
    Route::get('/pengaturan/users', [PengaturanController::class, 'users'])->name('pengaturan.users');
    Route::post('/pengaturan/users', [PengaturanController::class, 'storeUser'])->name('pengaturan.users.store');
    Route::delete('/pengaturan/users/{id}', [PengaturanController::class, 'deleteUser'])->name('pengaturan.users.delete');
});
