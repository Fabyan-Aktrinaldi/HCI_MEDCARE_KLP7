@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        {{-- Header --}}
        <div class="d-flex align-items-center gap-2 mb-4">
            <a href="{{ route('home') }}" class="text-primary text-decoration-none">
                <i class="bi bi-arrow-left fs-5"></i>
            </a>
            <h5 class="fw-bold mb-0" style="color: #1565C0;">Profil Saya</h5>
        </div>

        {{-- Alert Success --}}
        @if(session('success'))
        <div class="alert border-0 rounded-3 mb-3" style="background: #E8F5E9; color: #2E7D32; font-size: 13px;">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        </div>
        @endif

        {{-- Avatar + Info --}}
        <div class="card p-4 mb-3 text-center">
            <div style="width: 80px; height: 80px; border-radius: 50%; overflow: hidden; border: 3px solid #BBDEFB; margin: 0 auto 12px;">
                @if($user->photo)
                    <img src="{{ asset('storage/' . $user->photo) }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div style="width: 100%; height: 100%; background: #E3F2FD; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-person fs-1 text-primary"></i>
                    </div>
                @endif
            </div>
            <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
            <p class="text-muted mb-1" style="font-size: 13px;">Pasien</p>
            @if($user->address)
            <p class="text-muted mb-0" style="font-size: 13px;">
                <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $user->address }}
            </p>
            @endif
        </div>

        {{-- Stats --}}
        <div class="card p-3 mb-4">
            <div class="row text-center">
                <div class="col-4" style="border-right: 1px solid #E3F2FD;">
                    <p class="fw-bold mb-0" style="color: #1565C0; font-size: 20px;">{{ $totalBooking }}</p>
                    <small class="text-muted">Konsultasi</small>
                </div>
                <div class="col-4" style="border-right: 1px solid #E3F2FD;">
                    <p class="fw-bold mb-0" style="color: #1565C0; font-size: 20px;">{{ $upcoming }}</p>
                    <small class="text-muted">Akan Datang</small>
                </div>
                <div class="col-4">
                    <p class="fw-bold mb-0" style="color: #1565C0; font-size: 20px;">{{ $cancelled }}</p>
                    <small class="text-muted">Dibatalkan</small>
                </div>
            </div>
        </div>

        {{-- Menu Akun --}}
        <p class="fw-bold mb-2" style="color: #1565C0; font-size: 15px;">Akun</p>
        <div class="card mb-3">
            <div class="list-group list-group-flush">
                <a href="#" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3"
                   data-bs-toggle="modal" data-bs-target="#modalEditProfil">
                    <div style="width: 38px; height: 38px; border-radius: 10px; background: #E3F2FD; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="bi bi-person-circle text-primary"></i>
                    </div>
                    <span style="font-size: 14px; font-weight: 500;">Edit Profil</span>
                    <i class="bi bi-chevron-right ms-auto text-muted" style="font-size: 12px;"></i>
                </a>
                <a href="{{ route('riwayat.index') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3">
                    <div style="width: 38px; height: 38px; border-radius: 10px; background: #E3F2FD; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="bi bi-calendar2-check text-primary"></i>
                    </div>
                    <span style="font-size: 14px; font-weight: 500;">Riwayat Konsultasi</span>
                    <i class="bi bi-chevron-right ms-auto text-muted" style="font-size: 12px;"></i>
                </a>
            </div>
        </div>

        {{-- Menu Lainnya --}}
        <p class="fw-bold mb-2" style="color: #1565C0; font-size: 15px;">Lainnya</p>
        <div class="card mb-4">
            <div class="list-group list-group-flush">
                <a href="#" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3">
                    <div style="width: 38px; height: 38px; border-radius: 10px; background: #E3F2FD; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="bi bi-question-circle text-primary"></i>
                    </div>
                    <span style="font-size: 14px; font-weight: 500;">Bantuan</span>
                    <i class="bi bi-chevron-right ms-auto text-muted" style="font-size: 12px;"></i>
                </a>
            </div>
        </div>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn w-100 py-3"
                style="border-radius: 14px; font-size: 15px; font-weight: 600; border: 1.5px solid #FFCDD2; color: #C62828; background: #fff;">
                Keluar
            </button>
        </form>

    </div>
</div>

{{-- Modal Edit Profil --}}
<div class="modal fade" id="modalEditProfil" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: #1565C0;">Edit Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
                    @csrf

                    {{-- Upload Foto --}}
                    <div class="text-center mb-4">
                        <div style="width: 80px; height: 80px; border-radius: 50%; overflow: hidden; border: 3px solid #BBDEFB; margin: 0 auto 10px; cursor: pointer;"
                             onclick="document.getElementById('photoInput').click()">
                            @if($user->photo)
                                <img src="{{ asset('storage/' . $user->photo) }}" id="photoPreview" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div id="photoPreview" style="width: 100%; height: 100%; background: #E3F2FD; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-person fs-1 text-primary"></i>
                                </div>
                            @endif
                        </div>
                        <input type="file" id="photoInput" name="photo" accept="image/*" class="d-none" onchange="previewPhoto(this)">
                        <small class="text-primary" style="cursor: pointer;" onclick="document.getElementById('photoInput').click()">
                            <i class="bi bi-camera me-1"></i>Ganti foto
                        </small>
                    </div>

                    {{-- Nama --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 13px;">Nama Lengkap</label>
                        <div class="input-group-custom">
                            <i class="bi bi-person"></i>
                            <input type="text" name="name" value="{{ $user->name }}" required>
                        </div>
                    </div>

                    {{-- Phone --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 13px;">Nomor HP</label>
                        <div class="input-group-custom">
                            <i class="bi bi-telephone"></i>
                            <input type="text" name="phone" value="{{ $user->phone }}" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 13px;">Lokasi</label>
                        <div class="input-group-custom">
                            <i class="bi bi-geo-alt"></i>
                            <input type="text" name="address" value="{{ $user->address }}" placeholder="Kota, Provinsi">
                        </div>
                    </div>

                    <button type="submit" class="btn-login">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const container = document.getElementById('photoPreview').parentElement;
            container.innerHTML = `<img src="${e.target.result}" id="photoPreview" style="width: 100%; height: 100%; object-fit: cover;">`;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

@if(session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        new bootstrap.Modal(document.getElementById('modalEditProfil')).show();
    });
@endif
</script>

@endsection