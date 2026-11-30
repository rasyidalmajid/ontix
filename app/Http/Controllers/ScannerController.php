<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScannerController extends Controller
{
    private function getAccessibleConcerts()
    {
        // $user = Auth::user();
        // $ownedIds = Concert::where('user_id', $user->id)->pluck('id');
        // $assignedIds = is_callable([$user, 'assignedConcerts'])
        //     ? call_user_func([$user, 'assignedConcerts'])->pluck('concerts.id')
        //     : collect();
        // $allIds = $ownedIds->merge($assignedIds)->unique();

        // return Concert::whereIn('id', $allIds)
        //     ->orderBy('event_date', 'asc')
        //     ->get()
        //     ->map(function ($concert) {
        //         $concert->total_tickets = Ticket::whereHas('order', fn($q) => $q->where('concert_id',$concert->id))->count();
        //         $concert->checked_in_count = Ticket::whereHas('order', fn($q) => $q->where('concert_id',$concert->id))
        //             ->where('is_checked_in', true)
        //             ->count();
        //         return $concert;
        //     });

        $user = Auth::user();
        $assignedConcerts = is_callable([$user, 'assignedConcerts'])
            ? call_user_func([$user, 'assignedConcerts'])
            : collect();

        return $assignedConcerts
            ->orderBy('event_date', 'asc')
            ->get()
            ->map(function ($concert) {
                $concert->total_tickets = Ticket::whereHas('order', fn($q) => $q->where('concert_id', $concert->id))->count();
                $concert->checked_in_count = Ticket::whereHas('order', fn($q) => $q->where('concert_id', $concert->id))
                    ->where('is_checked_in', true)
                    ->count();
                return $concert;
            });
    }

    // Halaman 1: Dashboard Card Daftar Event yang Ditugaskan
    public function index()
    {
        $concerts =$this->getAccessibleConcerts();
        return view('scanner.index', compact('concerts'));
    }

    // Halaman 2: Ruang Kerja Pemindaian Aktif saat Tombol "Bertugas" Diklik
    public function duty(int $concertId)
    {
        $concerts = $this->getAccessibleConcerts();$selectedConcert = $concerts->firstWhere('id',$concertId);

        if (!$selectedConcert) {
            return redirect()->route('scanner.index')
                ->with('error', 'Anda tidak memiliki akses bertugas pada konser tersebut.');
        }

        $totalTickets =$selectedConcert->total_tickets;
        $checkedInCount =$selectedConcert->checked_in_count;

        return view('scanner.duty', compact('selectedConcert', 'totalTickets', 'checkedInCount'));
    }

    public function verify(Request $request)
    {
        $request->validate([
            'concert_id' => 'required|integer',
            'ticket_code' => 'required|string',
        ]);

        $concerts =$this->getAccessibleConcerts();
        $concertId = (int)$request->concert_id;

        if (!$concerts->contains('id',$concertId)) {
            return response()->json([
                'status' => 'INVALID',
                'title' => 'AKSES GATE DITOLAK',
                'message' => 'Anda tidak ditugaskan sebagai scanner pada konser ini.',
            ]);
        }

        $ticket = Ticket::with(['ticketTier', 'order.concert'])
            ->where('ticket_code', trim($request->ticket_code))
            ->first();

        if (!$ticket) {
            return response()->json([
                'status' => 'INVALID',
                'title' => 'TIKET TIDAK VALID',
                'message' => 'Kode QR tiket tidak ditemukan di dalam database.',
            ]);
        }

        if ((int) $ticket->order->concert_id !==$concertId) {
            return response()->json([
                'status' => 'INVALID',
                'title' => 'SALAH ACARA KONSER',
                'message' => "Tiket ini untuk konser {$ticket->order->concert->title}, bukan konser yang sedang Anda jaga.",
            ]);
        }

        if ($ticket->is_checked_in) {
            $jamMasuk = \Carbon\Carbon::parse($ticket->checked_in_at)->format('H:i:s');
            return response()->json([
                'status' => 'ALREADY_USED',
                'title' => 'TIKET SUDAH DIGUNAKAN',
                'message' => "Atas nama {$ticket->attendee_name} sudah check-in pada pukul {$jamMasuk} WIB.",
            ]);
        }

        $ticket->update([
            'is_checked_in' => true,
            'checked_in_at' => now(),
        ]);

        // Hitung ulang progres check-in terbaru untuk update counter real-time
        $newCheckedIn = Ticket::whereHas('order', fn($q) => $q->where('concert_id',$concertId))
            ->where('is_checked_in', true)
            ->count();

        return response()->json([
            'status' => 'VALID',
            'title' => 'AKSES DITERIMA',
            'message' => "{$ticket->attendee_name} — {$ticket->ticketTier->name}",
            'checked_in_count' => $newCheckedIn,
        ]);
    }
}
