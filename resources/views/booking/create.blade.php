@extends('layouts.app')
@section('title', 'Booking Jadwal')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        {{-- Header --}}
        <div class="d-flex align-items-center gap-2 mb-4">
            <a href="{{ route('dokter.index') }}" class="text-primary text-decoration-none">
                <i class="bi bi-arrow-left fs-5"></i>
            </a>
            <h5 class="fw-bold mb-0">Booking Jadwal</h5>
        </div>

        {{-- Doctor Card --}}
        <div class="card p-3 mb-4">
            <div class="d-flex gap-3 align-items-center">
                <div style="width: 65px; height: 65px; border-radius: 12px; background: #E3F2FD; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="bi bi-person fs-2 text-primary"></i>
                </div>
                <div>
                    <p class="mb-0 fw-bold" style="font-size: 15px;">{{ $doctor->name }}</p>
                    <p class="mb-0" style="font-size: 13px; color: #1565C0;">{{ $doctor->specialization }}</p>
                    <p class="mb-0 text-muted" style="font-size: 12px;"><i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $doctor->location }}</p>
                    <span class="text-warning fw-semibold" style="font-size: 13px;">
                        <i class="bi bi-star-fill"></i> {{ $doctor->rating }}
                    </span>
                </div>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger small border-0 rounded-3">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('booking.store', $doctor->id) }}" id="bookingForm">
            @csrf

            {{-- Pilih Tanggal --}}
            <div class="card p-3 mb-3">
                <h6 class="fw-bold mb-3">Pilih Tanggal</h6>
                <div class="d-flex gap-2 flex-wrap" id="dateButtons">
                    @for($i = 0; $i < 7; $i++)
                        @php
                            $date = \Carbon\Carbon::now()->addDays($i);
                            $dayName = $date->locale('id')->isoFormat('ddd');
                            $dayNum = $date->format('d');
                            $dateVal = $date->format('Y-m-d');
                        @endphp
                        <div>
                            <input type="radio" name="date" id="date_{{ $i }}" value="{{ $dateVal }}"
                                class="d-none date-radio" {{ $i == 0 ? 'checked' : '' }} required>
                            <label for="date_{{ $i }}" class="date-btn {{ $i == 0 ? 'active' : '' }}"
                                style="display: flex; flex-direction: column; align-items: center; padding: 10px 14px; border-radius: 12px; cursor: pointer; border: 1.5px solid #E3F2FD; background: {{ $i == 0 ? '#1565C0' : '#f8f9fa' }}; color: {{ $i == 0 ? '#fff' : '#616161' }}; min-width: 52px;">
                                <small style="font-size: 11px;">{{ $dayName }}</small>
                                <span style="font-size: 18px; font-weight: 700; line-height: 1.2;">{{ $dayNum }} {{ $date->format('M') }}</span>
                            </label>
                        </div>
                    @endfor
                </div>
            </div>

            {{-- Pilih Jam --}}
            <div class="card p-3 mb-3">
                <h6 class="fw-bold mb-3">Pilih Jam</h6>
                <div class="d-flex gap-2 flex-wrap">
                    @foreach($times as $time)
                    <div>
                        <input type="radio" name="time" id="time_{{ $loop->index }}" value="{{ $time }}"
                            class="d-none time-radio" {{ $loop->first ? 'checked' : '' }} required>
                        <label for="time_{{ $loop->index }}" class="time-btn {{ $loop->first ? 'active' : '' }}"
                            style="padding: 8px 16px; border-radius: 20px; cursor: pointer; border: 1.5px solid {{ $loop->first ? '#1565C0' : '#E3F2FD' }}; background: {{ $loop->first ? '#1565C0' : '#f8f9fa' }}; color: {{ $loop->first ? '#fff' : '#616161' }}; font-size: 13px; font-weight: 500;">
                            {{ $time }} WITA
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Keluhan --}}
            <div class="card p-3 mb-3">
                <h6 class="fw-bold mb-3">Keluhan</h6>
                <textarea name="complaint" class="form-control border-0 bg-light" rows="3"
                    placeholder="Jelaskan Keluhan Anda..." style="border-radius: 10px; font-size: 14px; resize: none;">{{ old('complaint') }}</textarea>
            </div>

            {{-- Ringkasan --}}
            <div class="card p-3 mb-4" style="background: #E3F2FD; border-radius: 16px;">
                <h6 class="fw-bold mb-3" style="color: #1565C0;">Ringkasan Booking Jadwal</h6>
                <div class="d-flex justify-content-between mb-2">
                    <small class="text-muted">Dokter</small>
                    <small class="fw-semibold">{{ $doctor->name }}</small>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <small class="text-muted">Tanggal dan Waktu</small>
                    <small class="fw-semibold" id="summaryDateTime">-</small>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <small class="text-muted">Lokasi</small>
                    <small class="fw-semibold">{{ $doctor->location }}</small>
                </div>
                <hr style="border-color: #BBDEFB;">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">Biaya Konsultasi</small>
                    <span class="fw-bold" style="color: #1565C0; font-size: 18px;">Rp{{ number_format($doctor->price, 0, ',', '.') }}</span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3" style="border-radius: 14px; font-size: 15px; font-weight: 600;">
                Konfirmasi Booking Jadwal
            </button>
        </form>

    </div>
</div>

<script>
// Date button toggle
document.querySelectorAll('.date-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('label.date-btn').forEach(l => {
            l.style.background = '#f8f9fa';
            l.style.color = '#616161';
            l.style.borderColor = '#E3F2FD';
        });
        const label = document.querySelector(`label[for="${this.id}"]`);
        label.style.background = '#1565C0';
        label.style.color = '#fff';
        label.style.borderColor = '#1565C0';
        updateSummary();
    });
});

// Time button toggle
document.querySelectorAll('.time-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('label.time-btn').forEach(l => {
            l.style.background = '#f8f9fa';
            l.style.color = '#616161';
            l.style.borderColor = '#E3F2FD';
        });
        const label = document.querySelector(`label[for="${this.id}"]`);
        label.style.background = '#1565C0';
        label.style.color = '#fff';
        label.style.borderColor = '#1565C0';
        updateSummary();
    });
});

function updateSummary() {
    const dateRadio = document.querySelector('.date-radio:checked');
    const timeRadio = document.querySelector('.time-radio:checked');
    if (dateRadio && timeRadio) {
        const date = new Date(dateRadio.value);
        const options = { day: '2-digit', month: 'long', year: 'numeric' };
        const dateStr = date.toLocaleDateString('id-ID', options);
        document.getElementById('summaryDateTime').textContent = `${dateStr}, ${timeRadio.value} WITA`;
    }
}

updateSummary();
</script>

@endsection