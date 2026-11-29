<?php

use App\Http\Controllers\Api\AbsensiController;
use App\Http\Controllers\Api\AgendaMengajarController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\GuruController;
use App\Http\Controllers\Api\KalenderAkademikController;
use App\Http\Controllers\Api\KelasController;
use App\Http\Controllers\Api\MataPelajaranController;
use App\Http\Controllers\Api\PenilaianController;
use App\Http\Controllers\Api\PengumumanController;
use App\Http\Controllers\Api\ProfilController;
use App\Http\Controllers\Api\SiswaController;
use App\Http\Controllers\Api\WaliKelasController;
use Illuminate\Support\Facades\Route;

// ─── Public ─────────────────────────────────────────────────────────────────
Route::post('/login', [AuthController::class, 'login']);

// ─── Protected (Sanctum) ────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Profil
    Route::post('/profil', [ProfilController::class, 'update']);

    // Pengumuman (semua role bisa baca)
    Route::get('/pengumuman', [PengumumanController::class, 'index']);

    // ── Admin only ────────────────────────────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        // Siswa — import harus sebelum apiResource agar tidak ditangkap {id}
        Route::post('/siswa/import', [SiswaController::class, 'importCsv']);
        Route::apiResource('/siswa', SiswaController::class)->parameters(['siswa' => 'id']);

        // Guru
        Route::apiResource('/guru', GuruController::class)->parameters(['guru' => 'id']);

        // Kelas
        Route::apiResource('/kelas', KelasController::class)->parameters(['kelas' => 'id']);

        // Mata Pelajaran
        Route::apiResource('/mata-pelajaran', MataPelajaranController::class)->parameters(['mata-pelajaran' => 'id']);

        // Kalender
        Route::post('/kalender',         [KalenderAkademikController::class, 'store']);
        Route::put('/kalender/{id}',     [KalenderAkademikController::class, 'update']);
        Route::delete('/kalender/{id}',  [KalenderAkademikController::class, 'destroy']);

        // Pengumuman kelola
        Route::post('/pengumuman',       [PengumumanController::class, 'store']);
        Route::put('/pengumuman/{id}',   [PengumumanController::class, 'update']);
        Route::delete('/pengumuman/{id}',[PengumumanController::class, 'destroy']);
    });

    // ── Semua role dengan akses data (admin + guru + kepsek) ─────────────────
    Route::middleware('role:admin,guru,kepsek,bk,piket')->group(function () {
        // Kalender (read)
        Route::get('/kalender', [KalenderAkademikController::class, 'index']);

        // Kelas (read)
        Route::get('/kelas',       [KelasController::class, 'index']);
        Route::get('/kelas/{id}',  [KelasController::class, 'show']);

        // Mata pelajaran (read)
        Route::get('/mata-pelajaran', [MataPelajaranController::class, 'index']);

        // Siswa (read)
        Route::get('/siswa',       [SiswaController::class, 'index']);
        Route::get('/siswa/{id}',  [SiswaController::class, 'show']);

        // Guru (read)
        Route::get('/guru',        [GuruController::class, 'index']);
        Route::get('/guru/{id}',   [GuruController::class, 'show']);
    });

    // ── Guru & Admin: Absensi + Penilaian + Agenda ───────────────────────────
    Route::middleware('role:guru,admin,kepsek')->group(function () {
        Route::get('/absensi',          [AbsensiController::class, 'index']);
        Route::post('/absensi/batch',   [AbsensiController::class, 'batchStore']);
        Route::get('/absensi/rekap',    [AbsensiController::class, 'rekap']);

        Route::get('/penilaian',        [PenilaianController::class, 'index']);
        Route::post('/penilaian',       [PenilaianController::class, 'store']);
        Route::post('/penilaian/batch', [PenilaianController::class, 'batchStore']);
        Route::delete('/penilaian/{id}',[PenilaianController::class, 'destroy']);

        Route::get('/agenda',           [AgendaMengajarController::class, 'index']);
        Route::post('/agenda',          [AgendaMengajarController::class, 'store']);
        Route::put('/agenda/{id}',      [AgendaMengajarController::class, 'update']);
        Route::delete('/agenda/{id}',   [AgendaMengajarController::class, 'destroy']);
    });

    // ── Wali Kelas ───────────────────────────────────────────────────────────
    Route::middleware('role:guru')->prefix('wali-kelas')->group(function () {
        Route::get('/',                      [WaliKelasController::class, 'index']);
        Route::get('/leger',                 [WaliKelasController::class, 'leger']);
        Route::get('/rekap-absensi',         [WaliKelasController::class, 'rekapAbsensi']);
        Route::get('/catatan',               [WaliKelasController::class, 'catatanIndex']);
        Route::post('/catatan',              [WaliKelasController::class, 'catatanStore']);
        Route::delete('/catatan/{id}',       [WaliKelasController::class, 'catatanDestroy']);
    });
});
