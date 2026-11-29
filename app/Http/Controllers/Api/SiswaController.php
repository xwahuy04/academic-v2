<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_siswa', 'like', "%$s%")
                  ->orWhere('nis', 'like', "%$s%");
            });
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        $perPage = (int) $request->get('per_page', 20);
        $data    = $query->orderBy('kelas')->orderBy('nama_siswa')->paginate($perPage);

        return response()->json([
            'data'       => $data->items(),
            'total'      => $data->total(),
            'per_page'   => $data->perPage(),
            'current_page'=> $data->currentPage(),
            'last_page'  => $data->lastPage(),
        ]);
    }

    public function show(int $id)
    {
        $siswa = Siswa::findOrFail($id);
        return response()->json($siswa);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nis'          => 'required|string|max:20|unique:siswa,nis',
            'nama_siswa'   => 'required|string|max:100',
            'kelas'        => 'required|string|max:20',
            'jenis_kelamin'=> 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir'=> 'nullable|date',
            'alamat'       => 'nullable|string',
            'nama_wali'    => 'nullable|string|max:100',
            'telepon_wali' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $siswa = Siswa::create($validator->validated());
        return response()->json(['message' => 'Siswa berhasil ditambahkan.', 'data' => $siswa], 201);
    }

    public function update(Request $request, int $id)
    {
        $siswa = Siswa::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nis'          => 'required|string|max:20|unique:siswa,nis,' . $id . ',id_siswa',
            'nama_siswa'   => 'required|string|max:100',
            'kelas'        => 'required|string|max:20',
            'jenis_kelamin'=> 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir'=> 'nullable|date',
            'alamat'       => 'nullable|string',
            'nama_wali'    => 'nullable|string|max:100',
            'telepon_wali' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $siswa->update($validator->validated());
        return response()->json(['message' => 'Data siswa berhasil diperbarui.', 'data' => $siswa]);
    }

    public function destroy(int $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return response()->json(['message' => 'Siswa berhasil dihapus.']);
    }

    public function importCsv(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt|max:2048']);

        $file   = $request->file('file');
        $handle = fopen($file->getPathname(), 'r');
        $header = fgetcsv($handle);

        $imported = 0;
        $errors   = [];
        $row      = 2;

        while (($line = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $line);

            $validator = Validator::make($data, [
                'nis'          => 'required|string|max:20',
                'nama_siswa'   => 'required|string|max:100',
                'kelas'        => 'required|string|max:20',
                'jenis_kelamin'=> 'required|in:Laki-laki,Perempuan',
            ]);

            if ($validator->fails()) {
                $errors[] = "Baris $row: " . $validator->errors()->first();
            } else {
                Siswa::updateOrCreate(
                    ['nis' => $data['nis']],
                    array_filter([
                        'nama_siswa'   => $data['nama_siswa'],
                        'kelas'        => $data['kelas'],
                        'jenis_kelamin'=> $data['jenis_kelamin'],
                        'tanggal_lahir'=> $data['tanggal_lahir'] ?? null,
                        'alamat'       => $data['alamat'] ?? null,
                        'nama_wali'    => $data['nama_wali'] ?? null,
                        'telepon_wali' => $data['telepon_wali'] ?? null,
                    ])
                );
                $imported++;
            }
            $row++;
        }

        fclose($handle);

        return response()->json([
            'message'  => "$imported siswa berhasil diimpor.",
            'imported' => $imported,
            'errors'   => $errors,
        ]);
    }
}
