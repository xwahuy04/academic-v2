<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AgendaMengajar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AgendaMengajarController extends Controller
{
    public function index(Request $request)
    {
        $user  = $request->user();
        $query = AgendaMengajar::with('guru');

        // Guru hanya lihat milik sendiri
        if ($user->role === 'guru') {
            $query->where('id_guru', $user->guru?->id_guru);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_agenda', $request->tanggal);
        }
        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }
        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('tanggal_agenda', $request->bulan)
                  ->whereYear('tanggal_agenda', $request->tahun);
        }

        $perPage = (int) $request->get('per_page', 20);
        $data    = $query->orderByDesc('tanggal_agenda')->paginate($perPage);

        return response()->json([
            'data' => collect($data->items())->map(fn($a) => [
                'id_agenda'      => $a->id_agenda,
                'tanggal_agenda' => $a->tanggal_agenda->format('Y-m-d'),
                'jam_ke'         => $a->jam_ke,
                'kelas'          => $a->kelas,
                'mata_pelajaran' => $a->mata_pelajaran,
                'pokok_bahasan'  => $a->pokok_bahasan,
                'jenis_pertemuan'=> $a->jenis_pertemuan,
                'absensi_ringkas'=> $a->absensi_ringkas,
                'keterangan'     => $a->keterangan,
                'nama_guru'      => $a->guru?->nama_guru,
            ]),
            'total'       => $data->total(),
            'per_page'    => $data->perPage(),
            'current_page'=> $data->currentPage(),
            'last_page'   => $data->lastPage(),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_guru'        => 'required|exists:guru,id_guru',
            'tanggal_agenda' => 'required|date',
            'jam_ke'         => 'required|string|max:20',
            'kelas'          => 'required|string|max:50',
            'mata_pelajaran' => 'required|string|max:100',
            'pokok_bahasan'  => 'required|string',
            'jenis_pertemuan'=> 'required|in:Tatap Muka,Online,Praktikum',
            'absensi_ringkas'=> 'nullable|string|max:100',
            'keterangan'     => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $agenda = AgendaMengajar::create($validator->validated());
        return response()->json(['message' => 'Agenda mengajar berhasil ditambahkan.', 'data' => $agenda], 201);
    }

    public function update(Request $request, int $id)
    {
        $agenda = AgendaMengajar::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'tanggal_agenda' => 'required|date',
            'jam_ke'         => 'required|string|max:20',
            'kelas'          => 'required|string|max:50',
            'mata_pelajaran' => 'required|string|max:100',
            'pokok_bahasan'  => 'required|string',
            'jenis_pertemuan'=> 'required|in:Tatap Muka,Online,Praktikum',
            'absensi_ringkas'=> 'nullable|string|max:100',
            'keterangan'     => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $agenda->update($validator->validated());
        return response()->json(['message' => 'Agenda mengajar berhasil diperbarui.']);
    }

    public function destroy(int $id)
    {
        AgendaMengajar::findOrFail($id)->delete();
        return response()->json(['message' => 'Agenda mengajar berhasil dihapus.']);
    }
}
