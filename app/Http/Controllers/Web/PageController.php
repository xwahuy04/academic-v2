<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * Hanya melayani rendering halaman Blade.
 * Semua data diambil via Fetch API dari sisi klien.
 */
class PageController extends Controller
{
    public function login()
    {
        if (session('sanctum_token')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function logoutPage()
    {
        session()->forget(['sanctum_token', 'user_data']);
        return redirect()->route('login');
    }

    public function dashboard()  { return view('pages.dashboard'); }
    public function siswa()      { return view('pages.siswa'); }
    public function guru()       { return view('pages.guru'); }
    public function kelas()      { return view('pages.kelas'); }
    public function mataPelajaran() { return view('pages.mata-pelajaran'); }
    public function absensi()    { return view('pages.absensi'); }
    public function penilaian()  { return view('pages.penilaian'); }
    public function rekapAbsensi() { return view('pages.rekap-absensi'); }
    public function agenda()     { return view('pages.agenda'); }
    public function waliKelas()  { return view('pages.wali-kelas'); }
    public function catatanWali(){ return view('pages.catatan-wali'); }
    public function leger()      { return view('pages.leger'); }
    public function kalender()   { return view('pages.kalender'); }
    public function pengumuman() { return view('pages.pengumuman'); }
    public function profil()     { return view('pages.profil'); }
}
