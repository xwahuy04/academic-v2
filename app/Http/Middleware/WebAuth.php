<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware untuk proteksi halaman web.
 * Token Sanctum disimpan di session setelah login via Fetch.
 */
class WebAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('sanctum_token')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        return $next($request);
    }
}
