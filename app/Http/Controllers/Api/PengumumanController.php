<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PengumumanController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $data    = Pengumuman::with('pembuat')
            ->orderByDesc('tanggal_dibuat')
            ->paginate($perPage);

        return response()->json([
            'data' => collect($data->items())->map(fn($p) => [
                'id_pengumuman' => $p->id_pengumuman,
                'judul'         => $p->judul,
                'isi_pengumuman'=> $p->isi_pengumuman,
                'tanggal_dibuat'=> $p->tanggal_dibuat->format('d M Y, H:i'),
                'pembuat'       => $p->pembuat?->nama_lengkap,
            ]),
            'total'       => $data->total(),
            'current_page'=> $data->currentPage(),
            'last_page'   => $data->lastPage(),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul'          => 'required|string|max:255',
            'isi_pengumuman' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $pengumuman = Pengumuman::create([
            'judul'           => $request->judul,
            'isi_pengumuman'  => $request->isi_pengumuman,
            'tanggal_dibuat'  => now(),
            'id_user_pembuat' => $request->user()->id,
        ]);

        return response()->json(['message' => 'Pengumuman berhasil dibuat.', 'data' => $pengumuman], 201);
    }

    public function update(Request $request, int $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'judul'          => 'required|string|max:255',
            'isi_pengumuman' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $pengumuman->update($validator->validated());
        return response()->json(['message' => 'Pengumuman berhasil diperbarui.']);
    }

    public function destroy(int $id)
    {
        Pengumuman::findOrFail($id)->delete();
        return response()->json(['message' => 'Pengumuman berhasil dihapus.']);
    }
}
