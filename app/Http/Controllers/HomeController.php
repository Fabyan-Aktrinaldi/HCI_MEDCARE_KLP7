<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
public function index()
{
    $doctors = Doctor::limit(4)->get();
    $user = Auth::user();
    $activeBooking = Booking::where('user_id', Auth::id())
        ->whereIn('status', ['pending', 'confirmed'])
        ->with('doctor')
        ->latest()
        ->first();

    return view('home', compact('doctors', 'activeBooking', 'user'));
}
}