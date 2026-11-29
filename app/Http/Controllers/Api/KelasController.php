<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $data = Kelas::with('waliKelas')
            ->orderBy('nama_kelas')
            ->get()
            ->map(fn($k) => [
                'id_kelas'    => $k->id_kelas,
                'nama_kelas'  => $k->nama_kelas,
                'tahun_ajaran'=> $k->tahun_ajaran,
                'wali_kelas'  => $k->waliKelas?->nama_guru,
                'id_guru_wali'=> $k->id_guru_wali,
                'jumlah_siswa'=> Siswa::where('kelas', $k->nama_kelas)->count(),
            ]);

        return response()->json($data);
    }

    public function show(int $id)
    {
        $kelas = Kelas::with('waliKelas')->findOrFail($id);
        $siswa = Siswa::where('kelas', $kelas->nama_kelas)->orderBy('nama_siswa')->get();

        return response()->json([
            'id_kelas'    => $kelas->id_kelas,
            'nama_kelas'  => $kelas->nama_kelas,
            'tahun_ajaran'=> $kelas->tahun_ajaran,
            'wali_kelas'  => $kelas->waliKelas?->nama_guru,
            'id_guru_wali'=> $kelas->id_guru_wali,
            'siswa'       => $siswa,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kelas'  => 'required|string|max:50',
            'tahun_ajaran'=> 'required|string|max:20',
            'id_guru_wali'=> 'nullable|exists:guru,id_guru',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $exists = Kelas::where('nama_kelas', $request->nama_kelas)
                       ->where('tahun_ajaran', $request->tahun_ajaran)
                       ->exists();
        if ($exists) {
            return response()->json(['errors' => ['nama_kelas' => ['Kelas dengan nama dan tahun ajaran ini sudah ada.']]], 422);
        }

        $kelas = Kelas::create($validator->validated());
        return response()->json(['message' => 'Kelas berhasil ditambahkan.', 'data' => $kelas], 201);
    }

    public function update(Request $request, int $id)
    {
        $kelas = Kelas::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama_kelas'  => 'required|string|max:50',
            'tahun_ajaran'=> 'required|string|max:20',
            'id_guru_wali'=> 'nullable|exists:guru,id_guru',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $kelas->update($validator->validated());
        return response()->json(['message' => 'Kelas berhasil diperbarui.']);
    }

    public function destroy(int $id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();
        return response()->json(['message' => 'Kelas berhasil dihapus.']);
    }
}
