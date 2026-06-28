<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->filter ?? 'all';

        // Auto update status booking yang sudah lewat tanggalnya
        Booking::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('date', '<', now()->format('Y-m-d'))
            ->update(['status' => 'completed']);

        // Auto update kalau tanggalnya hari ini tapi jamnya sudah lewat
        Booking::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('date', now()->format('Y-m-d'))
            ->where('time', '<', now()->format('H:i:s'))
            ->update(['status' => 'completed']);

        $bookings = Booking::where('user_id', Auth::id())
            ->with('doctor')
            ->when($filter === 'upcoming', fn($q) => $q->whereIn('status', ['pending', 'confirmed']))
            ->when($filter === 'completed', fn($q) => $q->where('status', 'completed'))
            ->when($filter === 'cancelled', fn($q) => $q->where('status', 'cancelled'))
            ->latest()
            ->get();

        return view('riwayat.index', compact('bookings', 'filter'));
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) abort(403);
        $booking->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}