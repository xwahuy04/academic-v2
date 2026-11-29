<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfilController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:100',
            'password_lama'=> 'nullable|string',
            'password_baru'=> 'nullable|string|min:6|confirmed',
            'foto_profil'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Cek password lama jika ingin ganti password
        if ($request->filled('password_baru')) {
            $valid = Hash::check($request->password_lama, $user->password)
                || ($user->password === md5($request->password_lama));
            if (!$valid) {
                return response()->json(['errors' => ['password_lama' => ['Password lama salah.']]], 422);
            }
            $user->password = Hash::make($request->password_baru);
        }

        $user->nama_lengkap = $request->nama_lengkap;

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil) Storage::disk('public')->delete($user->foto_profil);
            $path = $request->file('foto_profil')->store('profil', 'public');
            $user->foto_profil = $path;
        }

        $user->save();

        // Sync nama ke tabel guru jika ada
        if ($user->guru) {
            $user->guru->update(['nama_guru' => $request->nama_lengkap]);
        }

        return response()->json([
            'message'      => 'Profil berhasil diperbarui.',
            'nama_lengkap' => $user->nama_lengkap,
            'foto_profil'  => $user->foto_profil ? asset('storage/' . $user->foto_profil) : null,
        ]);
    }
}
