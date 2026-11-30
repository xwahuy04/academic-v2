<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\MataPelajaran;
use App\Models\Penilaian;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PenilaianController extends Controller
{
    // Daftar nilai per kelas + mapel
    public function index(Request $request)
    {
        $request->validate([
            'kelas'   => 'required|string',
            'id_mapel'=> 'required|exists:mata_pelajaran,id_mapel',
        ]);

        $siswaList = Siswa::where('kelas', $request->kelas)->orderBy('nama_siswa')->get();
        $nilaiAll  = Penilaian::with('mapel')
            ->where('id_mapel', $request->id_mapel)
            ->whereIn('id_siswa', $siswaList->pluck('id_siswa'))
            ->get()
            ->groupBy('id_siswa');

        $jenisNilai = ['Tugas', 'UTS', 'UAS', 'Lainnya'];

        $result = $siswaList->map(function ($siswa) use ($nilaiAll, $jenisNilai) {
            $nilaiSiswa = $nilaiAll[$siswa->id_siswa] ?? collect();
            $perJenis   = [];
            $sum = 0; $count = 0;

            foreach ($jenisNilai as $jenis) {
                $nilai = $nilaiSiswa->where('jenis_nilai', $jenis)->first()?->nilai;
                $perJenis[$jenis] = $nilai;
                if ($nilai !== null) { $sum += $nilai; $count++; }
            }

            $rataRata = $count > 0 ? round($sum / $count, 2) : null;

            return [
                'id_siswa'   => $siswa->id_siswa,
                'nis'        => $siswa->nis,
                'nama_siswa' => $siswa->nama_siswa,
                'nilai'      => $perJenis,
                'rata_rata'  => $rataRata,
                'nilai_ids'  => $nilaiSiswa->pluck('id_penilaian', 'jenis_nilai'),
            ];
        });

        return response()->json($result);
    }

    // Simpan / update nilai satu siswa + mapel + jenis
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_siswa'         => 'required|exists:siswa,id_siswa',
            'id_mapel'         => 'required|exists:mata_pelajaran,id_mapel',
            'id_guru'          => 'required|exists:guru,id_guru',
            'jenis_nilai'      => 'required|in:Tugas,UTS,UAS,Lainnya',
            'deskripsi'        => 'nullable|string|max:100',
            'nilai'            => 'required|numeric|min:0|max:100',
            'tanggal_penilaian'=> 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['deskripsi'] = $data['deskripsi'] ?? 'Utama';

        $penilaian = Penilaian::updateOrCreate(
            [
                'id_siswa'  => $data['id_siswa'],
                'id_mapel'  => $data['id_mapel'],
                'jenis_nilai'=> $data['jenis_nilai'],
                'deskripsi' => $data['deskripsi'],
            ],
            [
                'id_guru'          => $data['id_guru'],
                'nilai'            => $data['nilai'],
                'tanggal_penilaian'=> $data['tanggal_penilaian'],
            ]
        );

        return response()->json(['message' => 'Nilai berhasil disimpan.', 'data' => $penilaian]);
    }

    // Batch simpan nilai satu kelas
    public function batchStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_mapel'          => 'required|exists:mata_pelajaran,id_mapel',
            'id_guru'           => 'required|exists:guru,id_guru',
            'jenis_nilai'       => 'required|in:Tugas,UTS,UAS,Lainnya',
            'tanggal_penilaian' => 'required|date',
            'nilai'             => 'required|array',
            'nilai.*.id_siswa'  => 'required|exists:siswa,id_siswa',
            'nilai.*.nilai'     => 'required|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Guru hanya boleh menginput nilai untuk mapel yang dia ampu
        $guru  = Guru::find($request->id_guru);
        $mapel = MataPelajaran::find($request->id_mapel);
        $diampu = mb_strtolower(trim((string) $guru?->mata_pelajaran_diampu));
        if (! $mapel || $diampu === '' || $diampu !== mb_strtolower(trim($mapel->nama_mapel))) {
            return response()->json([
                'message' => 'Anda hanya dapat menginput nilai untuk mata pelajaran yang Anda ampu.',
            ], 403);
        }

        $saved = 0;
        foreach ($request->nilai as $item) {
            Penilaian::updateOrCreate(
                [
                    'id_siswa'   => $item['id_siswa'],
                    'id_mapel'   => $request->id_mapel,
                    'jenis_nilai'=> $request->jenis_nilai,
                    'deskripsi'  => 'Utama',
                ],
                [
                    'id_guru'          => $request->id_guru,
                    'nilai'            => $item['nilai'],
                    'tanggal_penilaian'=> $request->tanggal_penilaian,
                ]
            );
            $saved++;
        }

        return response()->json(['message' => "$saved nilai berhasil disimpan."]);
    }

    public function destroy(int $id)
    {
        $penilaian = Penilaian::findOrFail($id);
        $penilaian->delete();
        return response()->json(['message' => 'Nilai berhasil dihapus.']);
    }
}
