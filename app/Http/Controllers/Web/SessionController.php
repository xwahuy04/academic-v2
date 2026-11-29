<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    // Dipanggil setelah login berhasil di sisi klien, menyimpan token ke session server
    public function store(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'user'  => 'required|array',
        ]);

        session([
            'sanctum_token' => $request->input('token'),
            'user_data'     => $request->input('user'),
        ]);

        return response()->json(['ok' => true]);
    }

    public function destroy(Request $request)
    {
        session()->forget(['sanctum_token', 'user_data']);
        return response()->json(['ok' => true]);
    }
}
