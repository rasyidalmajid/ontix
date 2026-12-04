<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class GuestBuyerOnly
{
    /**
     * Memastikan Admin dan Scanner yang sedang login tidak bisa membeli tiket
     * maupun mengakses halaman katalog/checkout pembeli.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Akun Organizer tidak dapat membeli tiket. Silakan keluar (Logout) terlebih dahulu jika ingin membeli sebagai pengunjung.');
            }

            if ($role === 'scanner') {
                return redirect()->route('scanner.index')
                    ->with('error', 'Akun Petugas Scanner tidak dapat membeli tiket. Silakan keluar (Logout) terlebih dahulu jika ingin membeli sebagai pengunjung.');
            }
        }

        return $next($request);
    }
}
