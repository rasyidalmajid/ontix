<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Menangani hak akses berdasarkan role (admin, scanner, customer).
     * Mendukung multi-role, contoh: ->middleware('role:admin,scanner')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
        }

        $userRole = Auth::user()->role;

        if (!in_array($userRole, $roles)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'INVALID',
                    'title' => 'AKSES DITOLAK',
                    'message' => 'Akun Anda tidak memiliki izin untuk melakukan tindakan ini.',
                ], 403);
            }

            // Arahkan kembali ke halaman yang sesuai dengan role masing-masing
            return match ($userRole) {
                'admin' => redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.'),
                'scanner' => redirect()->route('scanner.index')->with('error', 'Halaman tersebut khusus untuk Admin/Pembeli.'),
                default => redirect()->route('home')->with('error', 'Akses ditolak! Halaman tersebut khusus petugas/admin.'),
            };
        }

        return $next($request);
    }
}
