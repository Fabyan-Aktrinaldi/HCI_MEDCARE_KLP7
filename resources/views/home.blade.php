@extends('layouts.app')
@section('title', 'Home')
@section('content')

{{-- Greeting --}}
<div class="card p-4 mb-4" style="background: linear-gradient(135deg, #e2ebf4, #e2ebf4); color: white; border-radius: 16px;">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            {{-- Avatar --}}
            <div style="width: 80px; height: 80px; border-radius: 50%; overflow: hidden; border: 2px solid #BBDEFB; margin: 0 auto 12px;">
                @if($user->photo)
                <img src="{{ asset('storage/' . $user->photo) }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                <div style="width: 100%; height: 100%; background: #E3F2FD; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-person fs-1 text-primary"></i>
                </div>
                @endif
            </div>            
            <div>
                <p class="mb-0 small" style="color: #004D99; font-weight: bold;">Haloo {{ Auth::user()->name }} 👋</p>
                <h5 class="fw-bold mb-0" style="color: #1f2224;">Mau periksa apa hari ini?</h5>
            </div>
        </div>
        <i class="bi bi-bell fs-4" style="color: #1f2224;"></i>
    </div>
</div>

{{-- Search Bar --}}
<div class="mb-4">
    <form method="GET" action="{{ route('dokter.index') }}">
        <div class="input-group-custom" style="border-radius: 12px; border: 1.5px solid #E3F2FD; background: #fff; display: flex; align-items: center; padding: 0 16px;">
            <i class="bi bi-search" style="color: #90CAF9; margin-right: 10px;"></i>
            <input type="text" name="search" placeholder="Cari Dokter / Spesialisasi..." style="border: none; background: transparent; padding: 12px 0; font-size: 14px; width: 100%; outline: none; color: #616161;">
        </div>
    </form>
</div>

{{-- Active Booking --}}
@if($activeBooking)
<div class="active-booking-banner mb-4 d-flex align-items-center gap-3">
    <i class="bi bi-calendar-event fs-4 text-warning"></i>
    <div>
        <p class="mb-0 fw-semibold small" style="color: #F57F17;">Jadwal Konsultasi Mendatang</p>
        <p class="mb-0 small text-muted">{{ $activeBooking->doctor->name }} · {{ \Carbon\Carbon::parse($activeBooking->date)->format('d M Y') }}, {{ \Carbon\Carbon::parse($activeBooking->time)->format('H:i') }} WITA</p>
    </div>
</div>
@endif

{{-- Spesialisasi --}}
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Spesialisasi</h6>
        <a href="{{ route('dokter.index') }}" class="small text-primary text-decoration-none">See All</a>
    </div>
    <div class="row g-3">
        @foreach([
            ['icon'=>'bi-heart-pulse', 'label'=>'Dokter Umum', 'q'=>'Dokter Umum'],
            ['icon'=>'bi-emoji-smile', 'label'=>'Dokter Gigi', 'q'=>'Dokter Gigi'],
            ['icon'=>'bi-eye', 'label'=>'Dokter Mata', 'q'=>'Dokter Mata'],
            ['icon'=>'bi-activity', 'label'=>'Dokter Saraf', 'q'=>'Dokter Saraf'],
        ] as $spec)
        <div class="col-3">
            <a href="{{ route('dokter.index', ['search' => $spec['q']]) }}" class="text-decoration-none">
                <div class="card p-3 text-center" style="border-radius: 16px;">
                    <div style="width: 52px; height: 52px; background: #1565C0; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 8px;">
                        <i class="bi {{ $spec['icon'] }} fs-4 text-white"></i>
                    </div>
                    <small class="text-dark fw-semibold" style="font-size: 11px;">{{ $spec['label'] }}</small>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>

{{-- Direkomendasikan --}}
<div class="mb-2">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Direkomendasikan</h6>
        <a href="{{ route('dokter.index') }}" class="small text-primary text-decoration-none">View All</a>
    </div>
    <div class="row g-3">
        @foreach($doctors as $doctor)
        <div class="col-md-6">
            <div class="card p-3 doctor-card">
                <div class="d-flex gap-3">
                    <div style="width: 70px; height: 70px; border-radius: 12px; background: #E3F2FD; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="bi bi-person fs-2 text-primary"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <a href="{{ route('dokter.show', $doctor->id) }}" class="text-decoration-none">
                                    <p class="mb-0 fw-bold" style="font-size: 14px; color: #212121;">{{ $doctor->name }}</p>
                                </a>
                                    <p class="mb-1 text-muted" style="font-size: 12px;">{{ $doctor->specialization }}</p>
                                    <p class="mb-1 text-muted" style="font-size: 11px;"><i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $doctor->location }}</p>
                            </div>
                            <span class="text-warning fw-semibold" style="font-size: 13px;">
                                <i class="bi bi-star-fill"></i> {{ $doctor->rating }}
                            </span>
                        </div>                        
                        <span class="badge mb-2" style="background: #E8F5E9; color: #2E7D32; border-radius: 20px; font-size: 10px; padding: 4px 10px;">
                            Tersedia Hari Ini
                        </span>
                        <div>
                            <a href="{{ route('booking.create', $doctor->id) }}" class="btn btn-primary w-100" style="border-radius: 10px; font-size: 13px;">
                                Booking Jadwal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection