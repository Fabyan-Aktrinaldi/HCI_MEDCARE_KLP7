<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $doctors = Doctor::when($search, function($query) use ($search) {
            $query->where('name', 'like', "%$search%")
                  ->orWhere('specialization', 'like', "%$search%");
        })->get();

        return view('dokter.index', compact('doctors', 'search'));
    }
    public function show(Doctor $doctor)
    {
        return view('dokter.show', compact('doctor'));
    }
}