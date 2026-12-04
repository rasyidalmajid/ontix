<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return $role === 'scanner'
                ? redirect()->route('scanner.login')->with('error', 'Silakan login sebagai Petugas Scanner.')
                : redirect()->route('organizer.login')->with('error', 'Silakan login sebagai Organizer.');
        }

        $userRole = Auth::user()->role;

        if ($userRole !== $role) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'INVALID',
                    'title' => 'AKSES DITOLAK',
                    'message' => 'Role akun Anda tidak diizinkan mengakses endpoint ini.',
                ], 403);
            }

            return $userRole === 'admin'
                ? redirect()->route('admin.dashboard')->with('error', 'Akses ditolak! Halaman tersebut khusus Petugas Scanner.')
                : redirect()->route('scanner.index')->with('error', 'Akses ditolak! Halaman tersebut khusus Organizer.');
        }

        return $next($request);
    }
}
