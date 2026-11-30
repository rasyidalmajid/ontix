<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketTier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $concert = Concert::findOrFail($request->concert_id);
        $tiersInput = $request->input('tiers', []);

        $selectedItems = [];
        $summaryLines = [];
        $totalAmount = 0;

        foreach ($tiersInput as $tierId => $qty) {
            $qty = (int) $qty;
            if ($qty > 0) {
                $tier = TicketTier::where('concert_id', $concert->id)->findOrFail($tierId);
                $subtotal = $tier->price * $qty;
                $totalAmount += $subtotal;

                $summaryLines[] = [
                    'name' => $tier->name,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ];

                for ($i = 0; $i < $qty; $i++) {
                    $selectedItems[] = ['tier' => $tier];
                }
            }
        }

        if (empty($selectedItems)) {
            return redirect()->route('concerts.show', $concert->slug)
                ->with('error', 'Pilih minimal 1 tiket terlebih dahulu.');
        }

        return view('orders.checkout', compact('concert', 'selectedItems', 'summaryLines', 'totalAmount'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'concert_id' => 'required|exists:concerts,id',
            'customer_name' => 'required|string|min:3|max:100',
            'customer_email' => 'required|email:rfc|max:150',
            'items' => 'required|array|min:1',
            'items.*.ticket_tier_id' => 'required|exists:ticket_tiers,id',
            'items.*.attendee_name' => 'required|string|min:3|max:100',
        ]);

        $totalAmount = 0;
        foreach ($request->items as $item) {
            $tier = TicketTier::findOrFail($item['ticket_tier_id']);
            $totalAmount += $tier->price;
        }

        $invoiceNumber = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

        $order = Order::create([
            'invoice_number' => $invoiceNumber,
            'user_id' => null, // Guest checkout tanpa akun pembeli
            'concert_id' => $request->concert_id,
            'customer_name' => trim($request->customer_name),
            'customer_email' => strtolower(trim($request->customer_email)),
            'total_amount' => $totalAmount,
            'payment_status' => 'PENDING',
        ]);

        // Simpan detail calon pemegang tiket sementara di session sebelum dilunasi
        session()->put("order_items_{$invoiceNumber}", $request->items);

        return redirect()->route('orders.payment', $order->invoice_number);
    }

    public function payment(string $invoiceNumber)
    {
        $order = Order::with('concert')->where('invoice_number', $invoiceNumber)->firstOrFail();

        if ($order->payment_status === 'PAID') {
            return redirect()->route('orders.eticket', $order->invoice_number);
        }

        return view('orders.payment', compact('order'));
    }

    public function pay(Request $request, string $invoiceNumber)
    {
        $order = Order::where('invoice_number', $invoiceNumber)->firstOrFail();

        if ($order->payment_status === 'PAID') {
            return redirect()->route('orders.eticket', $order->invoice_number);
        }

        $items = session()->get("order_items_{$invoiceNumber}", []);

        DB::transaction(function () use ($order, $request, $items) {
            // Kelompokkan jumlah per tier untuk pengurangan stok yang aman (Anti-Overselling)
            $qtyByTier = collect($items)->groupBy('ticket_tier_id')->map->count();

            foreach ($qtyByTier as $tierId => $qtyNeeded) {
                $tier = TicketTier::where('id', $tierId)->lockForUpdate()->firstOrFail();
                if ($tier->available_stock < $qtyNeeded) {
                    abort(400, "Maaf, kuota tiket {$tier->name} sudah habis.");
                }
                $tier->decrement('available_stock', $qtyNeeded);
            }

            // Update status pesanan menjadi PAID
            $order->update([
                'payment_method' => $request->input('payment_method', 'QRIS Dummy'),
                'payment_status' => 'PAID',
                'paid_at' => now(),
            ]);

            // Terbitkan E-Ticket individual dengan UUID
            foreach ($items as $item) {
                Ticket::create([
                    'order_id' => $order->id,
                    'ticket_tier_id' => $item['ticket_tier_id'],
                    'ticket_code' => (string) Str::uuid(),
                    'attendee_name' => $item['attendee_name'],
                    'is_checked_in' => false,
                ]);
            }
        });

        session()->forget("order_items_{$invoiceNumber}");

        return redirect()->route('orders.eticket', $order->invoice_number)
            ->with('success', 'Pembayaran dummy berhasil dikonfirmasi!');
    }

    public function eticket(string $invoiceNumber)
    {
        $order = Order::with(['concert', 'tickets.ticketTier'])
            ->where('invoice_number', $invoiceNumber)
            ->firstOrFail();

        if ($order->payment_status !== 'PAID') {
            return redirect()->route('orders.payment', $order->invoice_number);
        }

        return view('orders.eticket', compact('order'));
    }

    public function trackForm()
    {
        return view('orders.track');
    }

    public function trackSearch(Request $request)
    {
        $request->validate([
            'invoice_number' => 'required|string',
            'customer_email' => 'required|email',
        ]);

        $order = Order::where('invoice_number', trim($request->invoice_number))
            ->where('customer_email', trim($request->customer_email))
            ->first();

        if (!$order) {
            return back()->with('error', 'Pesanan tidak ditemukan. Periksa kembali Nomor Invoice dan Email Anda.');
        }

        return $order->payment_status === 'PAID'
            ? redirect()->route('orders.eticket', $order->invoice_number)
            : redirect()->route('orders.payment', $order->invoice_number);
    }

    // public function myTickets()
    // {
    //     $orders = Order::with('concert')
    //         ->where('user_id', Auth::id())
    //         ->orWhere('customer_email', Auth::user()->email)
    //         ->latest()
    //         ->get();

    //     return view('tickets.index', compact('orders'));
    // }
}
