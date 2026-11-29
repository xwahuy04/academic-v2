<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KalenderAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KalenderAkademikController extends Controller
{
    public function index(Request $request)
    {
        $query = KalenderAkademik::query();

        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('tanggal_mulai', $request->bulan)
                  ->whereYear('tanggal_mulai', $request->tahun);
        }

        $data = $query->orderBy('tanggal_mulai')->get()->map->toCalendarEvent();
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul_kegiatan' => 'required|string|max:255',
            'tanggal_mulai'  => 'required|date',
            'tanggal_selesai'=> 'nullable|date|after_or_equal:tanggal_mulai',
            'keterangan'     => 'nullable|string',
            'warna_acara'    => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $event = KalenderAkademik::create($validator->validated());
        return response()->json(['message' => 'Kegiatan berhasil ditambahkan.', 'data' => $event->toCalendarEvent()], 201);
    }

    public function update(Request $request, int $id)
    {
        $event = KalenderAkademik::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'judul_kegiatan' => 'required|string|max:255',
            'tanggal_mulai'  => 'required|date',
            'tanggal_selesai'=> 'nullable|date|after_or_equal:tanggal_mulai',
            'keterangan'     => 'nullable|string',
            'warna_acara'    => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $event->update($validator->validated());
        return response()->json(['message' => 'Kegiatan berhasil diperbarui.']);
    }

    public function destroy(int $id)
    {
        KalenderAkademik::findOrFail($id)->delete();
        return response()->json(['message' => 'Kegiatan berhasil dihapus.']);
    }
}
