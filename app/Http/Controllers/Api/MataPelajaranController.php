<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $query = MataPelajaran::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('nama_mapel', 'like', "%$s%")
                  ->orWhere('kode_mapel', 'like', "%$s%");
        }

        return response()->json($query->orderBy('nama_mapel')->get());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_mapel' => 'required|string|max:20|unique:mata_pelajaran,kode_mapel',
            'nama_mapel' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $mapel = MataPelajaran::create($validator->validated());
        return response()->json(['message' => 'Mata pelajaran berhasil ditambahkan.', 'data' => $mapel], 201);
    }

    public function update(Request $request, int $id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_mapel' => 'required|string|max:20|unique:mata_pelajaran,kode_mapel,' . $id . ',id_mapel',
            'nama_mapel' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $mapel->update($validator->validated());
        return response()->json(['message' => 'Mata pelajaran berhasil diperbarui.']);
    }

    public function destroy(int $id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $mapel->delete();
        return response()->json(['message' => 'Mata pelajaran berhasil dihapus.']);
    }
}
