<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketTier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $myConcertIds = Concert::where('user_id', Auth::id())->pluck('id');

        if ($myConcertIds->isEmpty()) {
            return redirect()->route('admin.events')
                ->with('success', 'Buat konser pertamamu untuk mulai menjual tiket, atau buka tab Gate Scanner jika kamu ditugaskan sebagai petugas.');
        }

        $totalRevenue = Order::whereIn('concert_id', $myConcertIds)
            ->where('payment_status', 'PAID')
            ->sum('total_amount');

        $ticketsSold = Ticket::whereHas('order', fn($q) => $q->whereIn('concert_id', $myConcertIds))->count();
        $totalQuota = TicketTier::whereIn('concert_id', $myConcertIds)->sum('quota');
        $checkedInCount = Ticket::whereHas('order', fn($q) => $q->whereIn('concert_id', $myConcertIds))
            ->where('is_checked_in', true)
            ->count();

        $recentTickets = Ticket::with(['ticketTier', 'order.concert'])
            ->whereHas('order', fn($q) => $q->whereIn('concert_id', $myConcertIds))
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'ticketsSold',
            'totalQuota',
            'checkedInCount',
            'recentTickets'
        ));
    }

    public function events()
    {
        $concerts = Concert::with(['ticketTiers', 'scanners'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('admin.events', compact('concerts'));
    }

    public function storeEvent(Request $request)
    {
        $request->validate([
            'title' => 'required|string|unique:concerts,title|max:150',
            'headliner' => 'required|string|max:120',
            'venue' => 'required|string|max:150',
            'city' => 'required|string|max:80',
            'event_date' => 'required|date',
            'description' => 'required|string',
            'tiers' => 'required|array|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $user = Auth::user();

            $concert = Concert::create([
                'user_id' => $user->id,
                'title' => $request->title,
                'slug' => Str::slug($request->title) . '-' . strtolower(Str::random(4)),
                'headliner' => $request->headliner,
                'description' => $request->description,
                'venue' => $request->venue,
                'city' => $request->city,
                'event_date' => $request->event_date,
                'banner_url' => $request->banner_url,
                'status' => 'published',
            ]);

            foreach ($request->tiers as $tier) {
                if (!empty($tier['name'])) {
                    TicketTier::create([
                        'concert_id' => $concert->id,
                        'name' => $tier['name'],
                        'price' => $tier['price'],
                        'quota' => $tier['quota'],
                        'available_stock' => $tier['quota'],
                    ]);
                }
            }
        });

        return redirect()->route('admin.events')->with('success', 'Konser berhasil dipublikasikan!');
    }

    // public function assignScanner(Request $request, int $id)
    // {
    //     $request->validate(['email' => 'required|email']);

    //     $concert = Concert::where('user_id', Auth::id())->findOrFail($id);
    //     $scannerUser = User::where('email', trim($request->email))->first();

    //     if (!$scannerUser) {
    //         return back()->with('error', 'Email user tidak ditemukan. Pastikan petugas sudah mendaftar akun.');
    //     }

    //     $concert->scanners()->syncWithoutDetaching([$scannerUser->id]);

    //     return back()->with('success', "{$scannerUser->name} berhasil ditunjuk sebagai petugas Scanner.");
    // }

    public function removeScanner(int $id, int $userId)
    {
        $concert = Concert::where('user_id', Auth::id())->findOrFail($id);
        $concert->scanners()->detach($userId);

        return back()->with('success', 'Petugas scanner dihapus dari konser ini.');
    }

    public function destroyEvent(Request $request, int $id)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.required' => 'Password wajib diisi untuk menghapus konser.',
            'password.current_password' => 'Password salah! Penghapusan konser dibatalkan.',
        ]);

        $concert = Concert::where('user_id', Auth::id())->findOrFail($id);
        $title = $concert->title;
        $concert->delete();

        return redirect()->route('admin.events')
            ->with('success', "Konser \"{$title}\" berhasil dihapus.");
    }

    public function orders()
    {
        $myConcertIds = Concert::where('user_id', Auth::id())->pluck('id');
        $orders = Order::with('concert')
            ->whereIn('concert_id', $myConcertIds)
            ->latest()
            ->get();

        return view('admin.orders', compact('orders'));
    }

    public function scanners()
    {
        $myConcerts = Concert::with('scanners')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        // Daftar semua user dengan role scanner agar bisa ditugaskan
        $scannerUsers = User::where('role', 'scanner')->latest()->get();

        return view('admin.scanner', compact('myConcerts', 'scannerUsers'));
    }

    public function storeScannerAccount(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'concert_id' => 'nullable|exists:concerts,id',
        ]);

        $scanner = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'scanner',
        ]);

        // Jika organizer langsung memilih konser saat membuat akun scanner
        if (!empty($data['concert_id'])) {
            $concert = Concert::where('user_id', Auth::id())->find($data['concert_id']);
            $concert?->scanners()->syncWithoutDetaching([$scanner->id]);
        }

        return back()->with('success', "Akun Scanner ({$scanner->email}) berhasil dibuat dan siap digunakan login!");
    }

    public function assignScanner(Request $request, int $id)
    {
        $request->validate(['email' => 'required|email']);

        $concert = Concert::where('user_id', Auth::id())->findOrFail($id);
        $scannerUser = User::where('email', trim($request->email))
            ->where('role', 'scanner')
            ->first();

        if (!$scannerUser) {
            return back()->with('error', 'Akun dengan role Scanner tidak ditemukan. Buat akun scanner terlebih dahulu di tab Kelola Scanner.');
        }

        $concert->scanners()->syncWithoutDetaching([$scannerUser->id]);

        return back()->with('success', "{$scannerUser->name} berhasil ditugaskan ke konser {$concert->title}.");
    }

    public function editEvent(int $id)
    {
        $concert = Concert::with('ticketTiers')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('admin.edit-event', compact('concert'));
    }

    public function updateEvent(Request $request, int $id)
    {
        $concert = Concert::with('ticketTiers')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $request->validate([
            'title' => 'required|string|unique:concerts,title|max:150',
            'headliner' => 'required|string|max:120',
            'venue' => 'required|string|max:150',
            'city' => 'required|string|max:80',
            'event_date' => 'required|date',
            'status' => 'required|in:published,draft',
            'description' => 'required|string',
            'tiers' => 'required|array|min:1',
            'tiers.*.name' => 'required|string|max:80',
            'tiers.*.price' => 'required|numeric|min:0',
            'tiers.*.quota' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $concert) {
            // Update slug hanya jika judul konser berubah
            $slug = $concert->title !== $request->title
                ? Str::slug($request->title) . '-' . strtolower(Str::random(4))
                : $concert->slug;

            $concert->update([
                'title' => $request->title,
                'slug' => $slug,
                'headliner' => $request->headliner,
                'description' => $request->description,
                'venue' => $request->venue,
                'city' => $request->city,
                'event_date' => $request->event_date,
                'banner_url' => $request->banner_url,
                'status' => $request->status,
            ]);

            // Update kategori tiket yang sudah ada & tambah kategori baru jika ada
            foreach ($request->tiers as $tierData) {
                if (!empty($tierData['id'])) {
                    $tier = TicketTier::where('concert_id', $concert->id)->find($tierData['id']);
                    if ($tier) {
                        $soldCount = max(0, $tier->quota - $tier->available_stock);
                        $newQuota = max($soldCount, (int) $tierData['quota']);
                        $newAvailable = max(0, $newQuota - $soldCount);

                        $tier->update([
                            'name' => $tierData['name'],
                            'price' => $tierData['price'],
                            'quota' => $newQuota,
                            'available_stock' => $newAvailable,
                        ]);
                    }
                } else {
                    TicketTier::create([
                        'concert_id' => $concert->id,
                        'name' => $tierData['name'],
                        'price' => $tierData['price'],
                        'quota' => $tierData['quota'],
                        'available_stock' => $tierData['quota'],
                    ]);
                }
            }
        });

        return redirect()->route('admin.events')
            ->with('success', 'Perubahan konser dan kategori tiket berhasil disimpan!');
    }
}
