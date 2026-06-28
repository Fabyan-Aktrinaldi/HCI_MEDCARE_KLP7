@extends('layouts.app')
@section('title', 'Profil Dokter')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        {{-- Header --}}
        <div class="d-flex align-items-center justify-content-between mb-4">
            <a href="{{ route('dokter.index') }}" class="text-primary text-decoration-none">
                <i class="bi bi-arrow-left fs-5"></i>
            </a>
            <h5 class="fw-bold mb-0">Profil Dokter</h5>
            <i class="bi bi-heart text-primary fs-5"></i>
        </div>

        {{-- Photo --}}
        <div class="card mb-3 overflow-hidden" style="border-radius: 20px;">
            <div style="height: 220px; background: linear-gradient(135deg, #E3F2FD, #BBDEFB); display: flex; align-items: center; justify-content: center;">
                @if($doctor->photo)
                    <img src="{{ asset('storage/' . $doctor->photo) }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <i class="bi bi-person" style="font-size: 80px; color: #1565C0; opacity: 0.4;"></i>
                @endif
            </div>

            {{-- Doctor Info --}}
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="fw-bold mb-1">{{ $doctor->name }}</h5>
                        <p class="mb-1" style="color: #1565C0; font-weight: 600; font-size: 14px;">{{ $doctor->specialization }}</p>
                        <p class="text-muted mb-0" style="font-size: 13px;">
                            <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $doctor->location }}
                        </p>
                    </div>
                    <span class="text-warning fw-bold" style="font-size: 15px;">
                        <i class="bi bi-star-fill"></i> {{ $doctor->rating }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Stats --}}
        <div class="card p-3 mb-3">
            <div class="row text-center">
                <div class="col-4" style="border-right: 1px solid #E3F2FD;">
                    <p class="fw-bold mb-0" style="color: #1565C0; font-size: 18px;">{{ number_format($doctor->total_patients) }}+</p>
                    <small class="text-muted">Pasien</small>
                </div>
                <div class="col-4" style="border-right: 1px solid #E3F2FD;">
                    <p class="fw-bold mb-0" style="color: #1565C0; font-size: 18px;">{{ $doctor->experience }}</p>
                    <small class="text-muted">Pengalaman</small>
                </div>
                <div class="col-4">
                    <p class="fw-bold mb-0" style="color: #1565C0; font-size: 18px;">{{ number_format($doctor->total_reviews) }}</p>
                    <small class="text-muted">Ulasan</small>
                </div>
            </div>
        </div>

        {{-- Tentang --}}
        @if($doctor->about)
        <div class="card p-4 mb-3">
            <h6 class="fw-bold mb-3">Tentang {{ $doctor->name }}</h6>
            <p class="text-muted mb-0" style="font-size: 14px; line-height: 1.7;">{{ $doctor->about }}</p>
        </div>
        @endif

        {{-- Pendidikan --}}
        @if($doctor->education)
        <div class="card p-4 mb-3">
            <h6 class="fw-bold mb-3">Pendidikan</h6>
            @foreach($doctor->education as $edu)
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #E3F2FD; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="bi bi-mortarboard text-primary"></i>
                </div>
                <div>
                    <p class="mb-0 fw-semibold" style="font-size: 14px;">{{ $edu['institution'] }}</p>
                    <p class="mb-0 text-muted" style="font-size: 12px;">{{ $edu['degree'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Jadwal Praktik --}}
        @if($doctor->schedule)
        <div class="card p-4 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Jadwal Praktik</h6>
                <span class="text-primary small fw-semibold">{{ now()->locale('id')->isoFormat('MMMM YYYY') }}</span>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                @php
                    $hariMap = [
                        'Senin' => 1, 'Selasa' => 2, 'Rabu' => 3,
                        'Kamis' => 4, 'Jumat' => 5, 'Sabtu' => 6, 'Minggu' => 0
                    ];
                    $jadwalDates = [];
                    $checkDate = now();
                    while(count($jadwalDates) < 5) {
                        $dayName = $checkDate->locale('id')->isoFormat('dddd');
                        if(in_array($dayName, $doctor->schedule)) {
                            $jadwalDates[] = $checkDate->copy();
                        }
                        $checkDate->addDay();
                    }
                @endphp
                @foreach($jadwalDates as $jadwal)
                <div class="text-center p-2" style="border: 1.5px solid #E3F2FD; border-radius: 10px; min-width: 56px;">
                    <small class="text-muted d-block" style="font-size: 11px;">{{ $jadwal->locale('id')->isoFormat('ddd') }}</small>
                    <span class="fw-bold" style="font-size: 16px; color: #1565C0;">{{ $jadwal->format('d') }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Reviews --}}
        @if($doctor->reviews)
        <div class="card p-4 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Reviews</h6>
                <a href="#" class="text-primary small text-decoration-none fw-semibold">See All</a>
            </div>
            @foreach($doctor->reviews as $review)
            <div class="mb-3 pb-3" style="border-bottom: 1px solid #f0f4f8;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 36px; height: 36px; border-radius: 50%; background: #E3F2FD; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-person text-primary"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-semibold" style="font-size: 13px;">{{ $review['name'] }}</p>
                            <div>
                                @for($i = 0; $i < $review['rating']; $i++)
                                    <i class="bi bi-star-fill text-warning" style="font-size: 11px;"></i>
                                @endfor
                            </div>
                        </div>
                    </div>
                    <small class="text-muted">{{ $review['time'] }}</small>
                </div>
                <p class="text-muted mb-0" style="font-size: 13px; line-height: 1.6; font-style: italic;">"{{ $review['comment'] }}"</p>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Lokasi --}}
        @if($doctor->address)
        <div class="card p-4 mb-4">
            <h6 class="fw-bold mb-3">Lokasi</h6>
            <div style="height: 140px; background: #E3F2FD; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                <i class="bi bi-map text-primary" style="font-size: 48px; opacity: 0.5;"></i>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-0 fw-semibold" style="font-size: 14px;">{{ $doctor->location }}</p>
                    <p class="mb-0 text-muted" style="font-size: 12px;">{{ $doctor->address }}</p>
                </div>
                <i class="bi bi-geo-alt-fill text-primary fs-4"></i>
            </div>
        </div>
        @endif

        {{-- Booking Button --}}
        <a href="{{ route('booking.create', $doctor->id) }}" class="btn btn-primary w-100 py-3 mb-4" style="border-radius: 14px; font-size: 15px; font-weight: 600;">
            Booking Jadwal
        </a>

    </div>
</div>

@endsection