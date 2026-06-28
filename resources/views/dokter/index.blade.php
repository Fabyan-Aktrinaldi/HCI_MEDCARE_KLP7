@extends('layouts.app')
@section('title', 'Cari Dokter')
@section('content')

{{-- Search Bar + Filter --}}
<div class="card p-3 mb-4" style="border-radius: 16px;">
    <form method="GET" action="{{ route('dokter.index') }}">
        <div class="d-flex gap-2 mb-3">
            <div class="input-group-custom flex-grow-1" style="border-radius: 12px; border: 1.5px solid #E3F2FD; background: #f8f9fa; display: flex; align-items: center; padding: 0 16px;">
                <i class="bi bi-search" style="color: #90CAF9; margin-right: 10px;"></i>
                <input type="text" name="search" placeholder="Search doctor, clinics..." value="{{ $search }}"
                    style="border: none; background: transparent; padding: 10px 0; font-size: 14px; width: 100%; outline: none; color: #616161;">
            </div>
            <button type="submit" class="btn btn-primary" style="border-radius: 12px; padding: 0 16px;">
                <i class="bi bi-sliders"></i>
            </button>
        </div>

        {{-- Filter Chips --}}
        <div class="d-flex gap-2 flex-wrap">
            @foreach(['Semua', 'Dokter Umum', 'Dokter Gigi', 'Dokter Mata', 'Dokter Saraf', 'Dokter Jantung'] as $filter)
            <a href="{{ route('dokter.index', $filter !== 'Semua' ? ['search' => $filter] : []) }}"
               class="text-decoration-none px-3 py-2 rounded-pill"
               style="font-size: 13px; font-weight: 500;
                      background: {{ ($search == $filter || ($filter == 'Semua' && !$search)) ? '#1565C0' : '#f0f4f8' }};
                      color: {{ ($search == $filter || ($filter == 'Semua' && !$search)) ? '#fff' : '#616161' }};">
                {{ $filter }}
            </a>
            @endforeach
        </div>
    </form>
</div>

{{-- Result Header --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold mb-0">Spesialis Yang Tersedia</h6>
    <span class="text-muted small">{{ $doctors->count() }} Hasil</span>
</div>

{{-- Doctor List --}}
<div class="d-flex flex-column gap-3">
    @forelse($doctors as $doctor)
    <div class="card p-3 doctor-card">
        <div class="d-flex gap-3 align-items-start">
            {{-- Avatar --}}
            <div style="width: 75px; height: 75px; border-radius: 12px; background: #E3F2FD; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="bi bi-person fs-1 text-primary"></i>
            </div>

            {{-- Info --}}
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-start">
                    <a href="{{ route('dokter.show', $doctor->id) }}" class="text-decoration-none">
                        <p class="mb-0 fw-bold" style="font-size: 15px; color: #212121;">{{ $doctor->name }}</p>
                    </a>
                    <span class="text-warning fw-semibold" style="font-size: 13px; white-space: nowrap;">
                        <i class="bi bi-star-fill"></i> {{ $doctor->rating }}
                    </span>
                </div>
                <p class="mb-1 fw-semibold" style="font-size: 13px; color: #1565C0;">{{ $doctor->specialization }}</p>
                <p class="mb-1 text-muted" style="font-size: 12px;">
                    <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $doctor->location }}
                </p>
                <div class="d-flex justify-content-between align-items-start">
                <p class="mb-2 text-muted" style="font-size: 12px;">
                    <i class="bi bi-cash me-1"></i>Rp{{ number_format($doctor->price, 0, ',', '.') }}/sesi
                </p>
                <a href="{{ route('booking.create', $doctor->id) }}"
                   class="btn btn-primary btn-sm px-4" style="border-radius: 8px; font-size: 13px;">
                    Booking Jadwal
                </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="card p-5 text-center text-muted">
        <i class="bi bi-search fs-1 mb-3 text-primary opacity-50"></i>
        <p class="fw-semibold">Dokter tidak ditemukan</p>
        <a href="{{ route('dokter.index') }}" class="btn btn-primary btn-sm">Lihat Semua Dokter</a>
    </div>
    @endforelse
</div>

@endsection