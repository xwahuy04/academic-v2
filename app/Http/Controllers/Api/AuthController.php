<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'username' => ['Username tidak ditemukan.'],
            ]);
        }

        // Support password MD5 lama + bcrypt baru
        $valid = Hash::check($request->password, $user->password)
            || ($user->password === md5($request->password));

        if (!$valid) {
            throw ValidationException::withMessages([
                'password' => ['Password salah.'],
            ]);
        }

        // Auto-upgrade MD5 → bcrypt saat login
        if ($user->password === md5($request->password)) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        // Hapus token lama, buat yang baru (1 session aktif)
        $user->tokens()->where('name', 'web-session')->delete();
        $token = $user->createToken('web-session', ['*'], now()->addHours(8))->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => $this->formatUser($user),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Berhasil logout.']);
    }

    public function me(Request $request)
    {
        return response()->json($this->formatUser($request->user()));
    }

    // ── Helper: format data user untuk response ───────────────────────────────
    private function formatUser(User $user): array
    {
        $guru = $user->guru()->with('kelasWali')->first();

        return [
            'id'           => $user->id,
            'username'     => $user->username,
            'nama_lengkap' => $user->nama_lengkap,
            'role'         => $user->role,
            'foto_profil'  => $user->foto_profil
                ? asset('storage/' . $user->foto_profil)
                : null,
            'inisial'      => $user->inisial,
            'guru'         => $guru ? [
                'id_guru'               => $guru->id_guru,
                'nip'                   => $guru->nip,
                'mata_pelajaran_diampu' => $guru->mata_pelajaran_diampu,
                'nomor_telepon'         => $guru->nomor_telepon,
                'is_wali_kelas'         => $guru->kelasWali->isNotEmpty(),
                'kelas_wali'            => $guru->kelasWali->pluck('nama_kelas')->first(),
                'id_kelas_wali'         => $guru->kelasWali->pluck('id_kelas')->first(),
            ] : null,
        ];
    }
}
