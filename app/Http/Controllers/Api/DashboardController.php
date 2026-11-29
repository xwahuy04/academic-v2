<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\AgendaMengajar;
use App\Models\Guru;
use App\Models\KalenderAkademik;
use App\Models\Kelas;
use App\Models\Pengumuman;
use App\Models\Penilaian;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user  = $request->user();
        $today = Carbon::today();

        // KPI
        $totalSiswa = Siswa::count();
        $totalGuru  = Guru::count();
        $totalKelas = Kelas::count();

        // Absensi hari ini
        $absensiHariIni = Absensi::whereDate('tanggal', $today)
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        // Agenda mengajar hari ini
        $agendaHariIni = AgendaMengajar::with('guru')
            ->whereDate('tanggal_agenda', $today)
            ->when($user->role === 'guru', function ($q) use ($user) {
                $q->where('id_guru', $user->guru?->id_guru);
            })
            ->latest('id_agenda')
            ->limit(5)
            ->get()
            ->map(fn($a) => [
                'id'            => $a->id_agenda,
                'kelas'         => $a->kelas,
                'mata_pelajaran'=> $a->mata_pelajaran,
                'jam_ke'        => $a->jam_ke,
                'pokok_bahasan' => $a->pokok_bahasan,
                'guru'          => $a->guru?->nama_guru,
            ]);

        // Pengumuman terbaru
        $pengumuman = Pengumuman::with('pembuat')
            ->latest('tanggal_dibuat')
            ->limit(3)
            ->get()
            ->map(fn($p) => [
                'id'           => $p->id_pengumuman,
                'judul'        => $p->judul,
                'isi'          => $p->isi_pengumuman,
                'tanggal'      => $p->tanggal_dibuat->format('d M Y'),
                'pembuat'      => $p->pembuat?->nama_lengkap,
            ]);

        // Data chart absensi 7 hari terakhir
        $chartAbsensi = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = Carbon::today()->subDays($i);
            $data = Absensi::whereDate('tanggal', $tgl)
                ->selectRaw('status, COUNT(*) as jumlah')
                ->groupBy('status')
                ->pluck('jumlah', 'status');
            $chartAbsensi[] = [
                'tanggal' => $tgl->format('d/m'),
                'hadir'   => $data['Hadir'] ?? 0,
                'sakit'   => $data['Sakit'] ?? 0,
                'izin'    => $data['Izin'] ?? 0,
                'alfa'    => $data['Alfa'] ?? 0,
            ];
        }

        // Upcoming events kalender
        $events = KalenderAkademik::where('tanggal_mulai', '>=', $today)
            ->orderBy('tanggal_mulai')
            ->limit(5)
            ->get()
            ->map(fn($e) => [
                'id'        => $e->id_kegiatan,
                'judul'     => $e->judul_kegiatan,
                'tanggal'   => $e->tanggal_mulai->format('d M Y'),
                'warna'     => $e->warna_acara,
                'keterangan'=> $e->keterangan,
            ]);

        return response()->json([
            'kpi' => [
                'total_siswa' => $totalSiswa,
                'total_guru'  => $totalGuru,
                'total_kelas' => $totalKelas,
                'hadir_hari_ini' => $absensiHariIni['Hadir'] ?? 0,
                'sakit_hari_ini' => $absensiHariIni['Sakit'] ?? 0,
                'izin_hari_ini'  => $absensiHariIni['Izin'] ?? 0,
                'alfa_hari_ini'  => $absensiHariIni['Alfa'] ?? 0,
            ],
            'agenda_hari_ini' => $agendaHariIni,
            'pengumuman'      => $pengumuman,
            'chart_absensi'   => $chartAbsensi,
            'upcoming_events' => $events,
        ]);
    }
}
