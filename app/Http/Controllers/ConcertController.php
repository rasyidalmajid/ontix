<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use Illuminate\Http\Request;

class ConcertController extends Controller
{
    public function index(Request $request)
    {
        $query = Concert::with('ticketTiers')
            ->where('status', 'published')
            ->orderBy('event_date', 'asc');

        if ($request->filled('search')) {
        $search = trim($request->input('search'));

        $query->where(function ($q) use ($search) {
            $q->where('title', 'ILIKE', '%' . $search . '%')
              ->orWhere('headliner', 'ILIKE', '%' . $search . '%');
        });
    }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $concerts = $query->get();

        return view('home', compact('concerts'));
    }

    public function show(string $slug)
    {
        $concert = Concert::with('ticketTiers')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('concerts.show', compact('concert'));
    }
}
