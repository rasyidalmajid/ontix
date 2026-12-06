<?php

namespace App\Http\Middleware;

use App\Models\Concert;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureConcertOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek parameter route {id} atau query string ?concert_id=...
        $concertId = $request->route('id') ?? $request->query('concert_id');

        if ($concertId !== null) {
            $concert = Concert::find($concertId);

            if (!$concert || (int) $concert->user_id !== (int) Auth::id()) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Akses ditolak! Anda tidak memiliki izin mengelola konser tersebut.');
            }
        }

        return $next($request);
    }
}
