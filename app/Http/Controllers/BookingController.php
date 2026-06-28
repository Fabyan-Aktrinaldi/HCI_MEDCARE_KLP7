<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create(Doctor $doctor)
    {
        $times = ['08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00'];
        return view('booking.create', compact('doctor', 'times'));
    }

    public function store(Request $request, Doctor $doctor)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required',
            'complaint' => 'nullable|string',
        ]);

        Booking::create([
            'user_id' => Auth::id(),
            'doctor_id' => $doctor->id,
            'date' => $request->date,
            'time' => $request->time,
            'complaint' => $request->complaint,
            'status' => 'confirmed',
        ]);

        return redirect()->route('riwayat.index')->with('success', 'Booking berhasil dikonfirmasi!');
    }
}