<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class AbsensiController extends Controller
{
    // Ambil daftar absensi + siswa berdasarkan kelas, mapel, tanggal
    public function index(Request $request)
    {
        $request->validate([
            'kelas'  => 'required|string',
            'tanggal'=> 'required|date',
            'mapel'  => 'required|string',
        ]);

        $siswaList = Siswa::where('kelas', $request->kelas)->orderBy('nama_siswa')->get();
        $absensiMap = Absensi::where('mata_pelajaran', $request->mapel)
            ->whereDate('tanggal', $request->tanggal)
            ->whereIn('id_siswa', $siswaList->pluck('id_siswa'))
            ->get()
            ->keyBy('id_siswa');

        $result = $siswaList->map(fn($s) => [
            'id_siswa'  => $s->id_siswa,
            'nis'       => $s->nis,
            'nama_siswa'=> $s->nama_siswa,
            'status'    => $absensiMap[$s->id_siswa]?->status ?? null,
            'keterangan'=> $absensiMap[$s->id_siswa]?->keterangan ?? null,
            'id_absensi'=> $absensiMap[$s->id_siswa]?->id_absensi ?? null,
        ]);

        return response()->json($result);
    }

    // Simpan/update absensi satu kelas sekaligus (batch upsert)
    public function batchStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal'      => 'required|date',
            'mata_pelajaran'=> 'required|string',
            'id_guru'      => 'required|exists:guru,id_guru',
            'absensi'      => 'required|array|min:1',
            'absensi.*.id_siswa' => 'required|exists:siswa,id_siswa',
            'absensi.*.status'   => 'required|in:Hadir,Sakit,Izin,Alfa',
            'absensi.*.keterangan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Guru hanya boleh mengisi absensi untuk mapel yang dia ampu
        $guru   = Guru::find($request->id_guru);
        $diampu = mb_strtolower(trim((string) $guru?->mata_pelajaran_diampu));
        if ($diampu === '' || $diampu !== mb_strtolower(trim($request->mata_pelajaran))) {
            return response()->json([
                'message' => 'Anda hanya dapat menginput absensi untuk mata pelajaran yang Anda ampu.',
            ], 403);
        }

        $saved = 0;
        foreach ($request->absensi as $item) {
            Absensi::updateOrCreate(
                [
                    'id_siswa'       => $item['id_siswa'],
                    'mata_pelajaran' => $request->mata_pelajaran,
                    'tanggal'        => $request->tanggal,
                ],
                [
                    'id_guru'    => $request->id_guru,
                    'status'     => $item['status'],
                    'keterangan' => $item['keterangan'] ?? null,
                ]
            );
            $saved++;
        }

        return response()->json(['message' => "$saved data absensi berhasil disimpan."]);
    }

    // Rekap absensi per bulan per kelas
    public function rekap(Request $request)
    {
        $request->validate([
            'kelas' => 'required|string',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020',
        ]);

        $siswaList = Siswa::where('kelas', $request->kelas)->orderBy('nama_siswa')->get();
        $absensiAll = Absensi::whereIn('id_siswa', $siswaList->pluck('id_siswa'))
            ->whereMonth('tanggal', $request->bulan)
            ->whereYear('tanggal', $request->tahun)
            ->get();

        // Daftar tanggal unik
        $tanggalList = $absensiAll->pluck('tanggal')->map(fn($t) => Carbon::parse($t)->format('Y-m-d'))
                                  ->unique()->sort()->values();

        $result = $siswaList->map(function ($siswa) use ($absensiAll, $tanggalList) {
            $perTanggal = $absensiAll->where('id_siswa', $siswa->id_siswa)
                ->mapWithKeys(fn($a) => [Carbon::parse($a->tanggal)->format('Y-m-d') => $a->status]);

            $rekap = ['H' => 0, 'S' => 0, 'I' => 0, 'A' => 0];
            foreach ($perTanggal as $status) {
                match ($status) {
                    'Hadir' => $rekap['H']++,
                    'Sakit' => $rekap['S']++,
                    'Izin'  => $rekap['I']++,
                    'Alfa'  => $rekap['A']++,
                    default => null,
                };
            }

            return [
                'id_siswa'  => $siswa->id_siswa,
                'nis'       => $siswa->nis,
                'nama_siswa'=> $siswa->nama_siswa,
                'per_tanggal'=> $perTanggal,
                'rekap'     => $rekap,
            ];
        });

        return response()->json([
            'kelas'       => $request->kelas,
            'bulan'       => $request->bulan,
            'tahun'       => $request->tahun,
            'tanggal_list'=> $tanggalList,
            'data'        => $result,
        ]);
    }
}
