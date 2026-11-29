<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = Guru::with('user', 'kelasWali');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_guru', 'like', "%$s%")
                  ->orWhere('nip', 'like', "%$s%");
            });
        }

        $perPage = (int) $request->get('per_page', 20);
        $data    = $query->orderBy('nama_guru')->paginate($perPage);

        return response()->json([
            'data' => collect($data->items())->map(fn($g) => [
                'id_guru'               => $g->id_guru,
                'nip'                   => $g->nip,
                'nama_guru'             => $g->nama_guru,
                'mata_pelajaran_diampu' => $g->mata_pelajaran_diampu,
                'nomor_telepon'         => $g->nomor_telepon,
                'username'              => $g->user?->username,
                'role'                  => $g->user?->role,
                'kelas_wali'            => $g->kelasWali->pluck('nama_kelas')->first(),
            ]),
            'total'       => $data->total(),
            'per_page'    => $data->perPage(),
            'current_page'=> $data->currentPage(),
            'last_page'   => $data->lastPage(),
        ]);
    }

    public function show(int $id)
    {
        $guru = Guru::with('user', 'kelasWali')->findOrFail($id);
        return response()->json([
            'id_guru'               => $guru->id_guru,
            'nip'                   => $guru->nip,
            'nama_guru'             => $guru->nama_guru,
            'mata_pelajaran_diampu' => $guru->mata_pelajaran_diampu,
            'nomor_telepon'         => $guru->nomor_telepon,
            'id_user'               => $guru->id_user,
            'username'              => $guru->user?->username,
            'role'                  => $guru->user?->role,
            'kelas_wali'            => $guru->kelasWali->pluck('nama_kelas')->first(),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nip'                   => 'required|string|max:30|unique:guru,nip',
            'nama_guru'             => 'required|string|max:100',
            'mata_pelajaran_diampu' => 'nullable|string|max:100',
            'nomor_telepon'         => 'nullable|string|max:20',
            'username'              => 'required|string|max:50|unique:users,username',
            'password'              => 'required|string|min:6',
            'role'                  => 'required|in:guru,kepsek,bk,piket',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::transaction(function () use ($request, &$guru) {
            $user = User::create([
                'username'    => $request->username,
                'password'    => Hash::make($request->password),
                'nama_lengkap'=> $request->nama_guru,
                'role'        => $request->role,
            ]);

            $guru = Guru::create([
                'nip'                   => $request->nip,
                'nama_guru'             => $request->nama_guru,
                'mata_pelajaran_diampu' => $request->mata_pelajaran_diampu,
                'nomor_telepon'         => $request->nomor_telepon,
                'id_user'               => $user->id,
            ]);
        });

        return response()->json(['message' => 'Guru berhasil ditambahkan.', 'data' => $guru], 201);
    }

    public function update(Request $request, int $id)
    {
        $guru = Guru::with('user')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nip'                   => 'required|string|max:30|unique:guru,nip,' . $id . ',id_guru',
            'nama_guru'             => 'required|string|max:100',
            'mata_pelajaran_diampu' => 'nullable|string|max:100',
            'nomor_telepon'         => 'nullable|string|max:20',
            'username'              => 'required|string|max:50|unique:users,username,' . $guru->id_user . ',id',
            'role'                  => 'required|in:guru,kepsek,bk,piket',
            'password'              => 'nullable|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::transaction(function () use ($request, $guru) {
            $userUpdate = [
                'username'    => $request->username,
                'nama_lengkap'=> $request->nama_guru,
                'role'        => $request->role,
            ];
            if ($request->filled('password')) {
                $userUpdate['password'] = Hash::make($request->password);
            }
            $guru->user?->update($userUpdate);

            $guru->update([
                'nip'                   => $request->nip,
                'nama_guru'             => $request->nama_guru,
                'mata_pelajaran_diampu' => $request->mata_pelajaran_diampu,
                'nomor_telepon'         => $request->nomor_telepon,
            ]);
        });

        return response()->json(['message' => 'Data guru berhasil diperbarui.']);
    }

    public function destroy(int $id)
    {
        $guru = Guru::with('user')->findOrFail($id);
        DB::transaction(function () use ($guru) {
            $guru->user?->delete();
            $guru->delete();
        });
        return response()->json(['message' => 'Guru berhasil dihapus.']);
    }
}
