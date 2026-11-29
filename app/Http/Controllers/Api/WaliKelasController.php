<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\CatatanWaliKelas;
use App\Models\Penilaian;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class WaliKelasController extends Controller
{
    // Ambil data kelas wali: list siswa + rekap singkat
    public function index(Request $request)
    {
        $guru    = $request->user()->guru;
        $kelasWali = $guru?->kelasWali->first();

        if (!$kelasWali) {
            return response()->json(['message' => 'Anda bukan wali kelas.'], 403);
        }

        $siswa = Siswa::where('kelas', $kelasWali->nama_kelas)->orderBy('nama_siswa')->get();

        return response()->json([
            'kelas'       => $kelasWali->nama_kelas,
            'tahun_ajaran'=> $kelasWali->tahun_ajaran,
            'jumlah_siswa'=> $siswa->count(),
            'siswa'       => $siswa,
        ]);
    }

    // Catatan wali kelas
    public function catatanIndex(Request $request)
    {
        $guru = $request->user()->guru;

        $query = CatatanWaliKelas::with('siswa')
            ->where('id_guru_wali', $guru?->id_guru);

        if ($request->filled('id_siswa')) {
            $query->where('id_siswa', $request->id_siswa);
        }

        $data = $query->orderByDesc('tanggal_catatan')->paginate(20);

        return response()->json([
            'data' => collect($data->items())->map(fn($c) => [
                'id_catatan'    => $c->id_catatan,
                'nama_siswa'    => $c->siswa?->nama_siswa,
                'tanggal_catatan'=> $c->tanggal_catatan->format('d M Y'),
                'jenis_catatan' => $c->jenis_catatan,
                'isi_catatan'   => $c->isi_catatan,
            ]),
            'total'       => $data->total(),
            'current_page'=> $data->currentPage(),
            'last_page'   => $data->lastPage(),
        ]);
    }

    public function catatanStore(Request $request)
    {
        $guru = $request->user()->guru;
        if (!$guru) return response()->json(['message' => 'Forbidden.'], 403);

        $validator = Validator::make($request->all(), [
            'id_siswa'      => 'required|exists:siswa,id_siswa',
            'tanggal_catatan'=> 'required|date',
            'jenis_catatan' => 'required|in:Positif,Negatif,Umum',
            'isi_catatan'   => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $catatan = CatatanWaliKelas::create([
            ...$validator->validated(),
            'id_guru_wali' => $guru->id_guru,
        ]);

        return response()->json(['message' => 'Catatan berhasil disimpan.', 'data' => $catatan], 201);
    }

    public function catatanDestroy(int $id)
    {
        CatatanWaliKelas::findOrFail($id)->delete();
        return response()->json(['message' => 'Catatan berhasil dihapus.']);
    }

    // Leger nilai: semua nilai siswa di kelas wali
    public function leger(Request $request)
    {
        $guru    = $request->user()->guru;
        $kelasWali = $guru?->kelasWali->first();

        if (!$kelasWali) {
            return response()->json(['message' => 'Anda bukan wali kelas.'], 403);
        }

        $siswa = Siswa::where('kelas', $kelasWali->nama_kelas)->orderBy('nama_siswa')->get();
        $nilai = Penilaian::with('mapel')
            ->whereIn('id_siswa', $siswa->pluck('id_siswa'))
            ->get()
            ->groupBy('id_siswa');

        $result = $siswa->map(function ($s) use ($nilai) {
            $nilaiSiswa = $nilai[$s->id_siswa] ?? collect();
            $perMapel   = $nilaiSiswa->groupBy('id_mapel')->map(function ($items) {
                $perJenis = $items->pluck('nilai', 'jenis_nilai');
                $avg      = $perJenis->avg();
                return [
                    'nama_mapel' => $items->first()?->mapel?->nama_mapel,
                    'nilai'      => $perJenis,
                    'rata_rata'  => $avg ? round($avg, 2) : null,
                ];
            });

            return [
                'id_siswa'  => $s->id_siswa,
                'nis'       => $s->nis,
                'nama_siswa'=> $s->nama_siswa,
                'per_mapel' => $perMapel->values(),
            ];
        });

        return response()->json(['kelas' => $kelasWali->nama_kelas, 'data' => $result]);
    }

    // Rekap absensi kelas wali per bulan
    public function rekapAbsensi(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020',
        ]);

        $guru    = $request->user()->guru;
        $kelasWali = $guru?->kelasWali->first();

        if (!$kelasWali) {
            return response()->json(['message' => 'Anda bukan wali kelas.'], 403);
        }

        $siswa = Siswa::where('kelas', $kelasWali->nama_kelas)->orderBy('nama_siswa')->get();
        $absensi = Absensi::whereIn('id_siswa', $siswa->pluck('id_siswa'))
            ->whereMonth('tanggal', $request->bulan)
            ->whereYear('tanggal', $request->tahun)
            ->get();

        $result = $siswa->map(function ($s) use ($absensi) {
            $mine = $absensi->where('id_siswa', $s->id_siswa);
            return [
                'id_siswa'  => $s->id_siswa,
                'nis'       => $s->nis,
                'nama_siswa'=> $s->nama_siswa,
                'hadir'     => $mine->where('status', 'Hadir')->count(),
                'sakit'     => $mine->where('status', 'Sakit')->count(),
                'izin'      => $mine->where('status', 'Izin')->count(),
                'alfa'      => $mine->where('status', 'Alfa')->count(),
            ];
        });

        return response()->json([
            'kelas' => $kelasWali->nama_kelas,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'data'  => $result,
        ]);
    }
}
