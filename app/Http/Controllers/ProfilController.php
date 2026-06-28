<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Booking;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $totalBooking = $user->bookings()->count();
        $upcoming = $user->bookings()->whereIn('status', ['pending', 'confirmed'])->count();
        $completed = $user->bookings()->where('status', 'completed')->count();
        $cancelled = $user->bookings()->where('status', 'cancelled')->count();

        return view('profil.index', compact('user', 'totalBooking', 'upcoming', 'completed', 'cancelled'));
    }

    public function update(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string',
        'address' => 'nullable|string',
        'photo' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('photo')) {
        // Hapus foto lama kalau ada
        if ($user->photo) {
            \Storage::disk('public')->delete($user->photo);
        }
        $path = $request->file('photo')->store('photos', 'public');
        $user->photo = $path;
    }

    $user->name = $request->name;
    $user->phone = $request->phone;
    $user->address = $request->address;
    $user->save();

    return back()->with('success', 'Profil berhasil diperbarui!');
}
}