@extends('layouts.app')
@section('title', 'Riwayat Konsultasi')
@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">
        <i class="bi bi-calendar2-heart text-primary me-2"></i>Riwayat Konsultasi
    </h5>
    <i class="bi bi-search text-muted fs-5"></i>
</div>

@if(session('success'))
    <div class="alert border-0 rounded-3 mb-3" style="background: #E8F5E9; color: #2E7D32;">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

{{-- Filter Chips --}}
<div class="d-flex gap-2 flex-wrap mb-4">
    @foreach(['all' => 'All', 'upcoming' => 'Akan Datang', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $key => $label)
    <a href="{{ route('riwayat.index', ['filter' => $key]) }}"
       class="text-decoration-none px-3 py-2 rounded-pill"
       style="font-size: 13px; font-weight: 500;
              background: {{ $filter == $key ? '#1565C0' : '#f0f4f8' }};
              color: {{ $filter == $key ? '#fff' : '#616161' }};">
        {{ $label }}
    </a>
    @endforeach
</div>

{{-- Booking List --}}
<div class="d-flex flex-column gap-3">
    @forelse($bookings as $booking)
    <div class="card p-3">
        <div class="d-flex gap-3 align-items-start">
            {{-- Avatar --}}
            <div style="width: 65px; height: 65px; border-radius: 12px; background: #E3F2FD; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="bi bi-person fs-2 text-primary"></i>
            </div>

            {{-- Info --}}
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <div>
                        <p class="mb-0 fw-bold" style="font-size: 15px;">{{ $booking->doctor->name }}</p>
                        <p class="mb-0" style="font-size: 12px; color: #1565C0;">{{ $booking->doctor->specialization }}</p>
                    </div>
                    {{-- Badge Status --}}
                    @if($booking->status == 'pending')
                        <span class="badge rounded-pill" style="background: #E3F2FD; color: #1565C0; font-size: 11px; padding: 6px 12px;">Menunggu</span>
                    @elseif($booking->status == 'confirmed')
                        @php
                            $daysLeft = (int) \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($booking->date), false);
                        @endphp
                        <span class="badge rounded-pill" style="background: #e1f3ff; color: #000000; font-size: 11px; padding: 6px 12px;">
                            {{ $daysLeft > 0 ? $daysLeft . ' HARI LAGI' : 'HARI INI' }}
                        </span>
                    @elseif($booking->status == 'completed')
                        <span class="badge rounded-pill" style="background: #E8F5E9; color: #2E7D32; font-size: 11px; padding: 6px 12px;">SELESAI</span>
                    @elseif($booking->status == 'cancelled')
                        <span class="badge rounded-pill" style="background: #FFEBEE; color: #C62828; font-size: 11px; padding: 6px 12px;">DIBATALKAN</span>
                    @endif
                </div>

            {{-- Date & Time + Cancel Button --}}
            <div class="d-flex justify-content-between align-items-center mt-2">
                <div class="d-flex gap-3">
                    <small class="text-muted">
                        <i class="bi bi-calendar3 me-1" style="color: #1565C0;"></i>
                        {{ \Carbon\Carbon::parse($booking->date)->locale('id')->isoFormat('D MMMM YYYY') }}
                    </small>
                    <small class="text-muted">
                        <i class="bi bi-clock me-1" style="color: #1565C0;"></i>
                        {{ \Carbon\Carbon::parse($booking->time)->format('H:i') }} WITA
                    </small>
                </div>

                @if(in_array($booking->status, ['pending', 'confirmed']))
                <form method="POST" action="{{ route('riwayat.cancel', $booking->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm px-3"
                        style="border-radius: 20px; font-size: 12px; border: 1px solid #FFCDD2; color: #C62828; background: #fff;"
                        onclick="return confirm('Batalkan booking ini?')">
                        <i class="bi bi-x-circle me-1"></i>Batalkan
                    </button>
                </form>
                @endif
            </div>
            </div>
        </div>
    </div>
    @empty
    <div class="card p-5 text-center">
        <i class="bi bi-calendar-x fs-1 mb-3 text-primary opacity-50"></i>
        <p class="fw-semibold text-muted">Belum ada riwayat konsultasi</p>
        <a href="{{ route('dokter.index') }}" class="btn btn-primary btn-sm mx-auto" style="width: fit-content; border-radius: 20px;">
            <i class="bi bi-search me-1"></i>Cari Dokter
        </a>
    </div>
    @endforelse
</div>

@endsection