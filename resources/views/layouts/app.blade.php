<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedCare — @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/medcare.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-medcare px-4" style="padding-top: 12px; padding-bottom: 12px;">
        {{-- Logo --}}
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <div style="width: 34px; height: 34px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-plus text-white" style="font-size: 35px;"></i>
            </div>
            <span style="font-size: 18px; font-weight: 700; color: #fff;">MedCare</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="bi bi-list text-white fs-4"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            {{-- Nav Links --}}
            <ul class="navbar-nav mx-auto">
                <li class="nav-item mx-1">
                    <a class="nav-link px-3 py-2 rounded-pill {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}"
                       style="{{ request()->routeIs('home') ? 'background: rgba(255,255,255,0.2);' : '' }}">
                        <i class="bi bi-house me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link px-3 py-2 rounded-pill {{ request()->routeIs('dokter*') ? 'active' : '' }}"
                       href="{{ route('dokter.index') }}"
                       style="{{ request()->routeIs('dokter*') ? 'background: rgba(255,255,255,0.2);' : '' }}">
                        <i class="bi bi-search me-1"></i>Cari Dokter
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link px-3 py-2 rounded-pill {{ request()->routeIs('riwayat*') ? 'active' : '' }}"
                       href="{{ route('riwayat.index') }}"
                       style="{{ request()->routeIs('riwayat*') ? 'background: rgba(255,255,255,0.2);' : '' }}">
                        <i class="bi bi-calendar me-1"></i>Jadwal
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link px-3 py-2 rounded-pill {{ request()->routeIs('profil*') ? 'active' : '' }}"
                       href="{{ route('profil.index') }}"
                       style="{{ request()->routeIs('profil*') ? 'background: rgba(255,255,255,0.2);' : '' }}">
                        <i class="bi bi-person me-1"></i>Profil
                    </a>
                </li>
            </ul>

            {{-- User Dropdown --}}
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                        {{-- Avatar kecil di navbar --}}
                        <div style="width: 32px; height: 32px; border-radius: 50%; overflow: hidden; border: 2px solid rgba(255,255,255,0.4); flex-shrink: 0;">
                            @if(Auth::user()->photo)
                                <img src="{{ asset('storage/' . Auth::user()->photo) }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="width: 100%; height: 100%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-person text-white" style="font-size: 14px;"></i>
                                </div>
                            @endif
                        </div>
                        <span style="color: #fff; font-size: 14px; font-weight: 500;">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0" style="border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.12);">
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('profil.index') }}">
                                <i class="bi bi-person-circle me-2 text-primary"></i>Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container py-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>