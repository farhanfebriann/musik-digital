<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePengunjung
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('pendengar')->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden.'], 403);
            }
            abort(403, 'Akses ditolak. Halaman ini hanya untuk Pendengar.');
        }

        Auth::shouldUse('pendengar');

        return $next($request);
    }
}
