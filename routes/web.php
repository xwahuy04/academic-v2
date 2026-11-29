<?php

use App\Http\Controllers\Web\PageController;
use App\Http\Controllers\Web\SessionController;
use Illuminate\Support\Facades\Route;

// ─── Auth ────────────────────────────────────────────────────────────────────
Route::get('/login',          [PageController::class, 'login'])->name('login');
Route::get('/logout',         [PageController::class, 'logoutPage'])->name('logout.page');
Route::post('/session/store', [SessionController::class, 'store'])->name('session.store');
Route::post('/session/destroy',[SessionController::class, 'destroy'])->name('session.destroy');

// ─── Protected Pages ─────────────────────────────────────────────────────────
Route::middleware('web.auth')->group(function () {

    Route::get('/',          [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard.index');

    // Master Data (Admin)
    Route::get('/siswa',          [PageController::class, 'siswa'])->name('siswa.index');
    Route::get('/guru',           [PageController::class, 'guru'])->name('guru.index');
    Route::get('/kelas',          [PageController::class, 'kelas'])->name('kelas.index');
    Route::get('/mata-pelajaran', [PageController::class, 'mataPelajaran'])->name('mapel.index');

    // Akademik
    Route::get('/absensi',       [PageController::class, 'absensi'])->name('absensi.index');
    Route::get('/penilaian',     [PageController::class, 'penilaian'])->name('penilaian.index');
    Route::get('/rekap-absensi', [PageController::class, 'rekapAbsensi'])->name('rekap.absensi');
    Route::get('/agenda',        [PageController::class, 'agenda'])->name('agenda.index');

    // Wali Kelas
    Route::get('/wali-kelas',         [PageController::class, 'waliKelas'])->name('wali.index');
    Route::get('/wali-kelas/catatan', [PageController::class, 'catatanWali'])->name('wali.catatan');
    Route::get('/wali-kelas/leger',   [PageController::class, 'leger'])->name('wali.leger');

    // Kalender & Pengumuman
    Route::get('/kalender',    [PageController::class, 'kalender'])->name('kalender.index');
    Route::get('/pengumuman',  [PageController::class, 'pengumuman'])->name('pengumuman.index');

    // Profil
    Route::get('/profil', [PageController::class, 'profil'])->name('profil.index');
});
