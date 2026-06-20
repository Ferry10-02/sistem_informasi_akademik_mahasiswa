@php
    $role = auth()->user()->role;
    $isAdmin = auth()->user()->isAdmin();
    $isDosen = auth()->user()->isDosen();
    $isMahasiswa = auth()->user()->isMahasiswa();
@endphp

<div class="sidebar" id="sidebar">
    <div class="brand mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="brand-icon bg-white text-primary shadow-soft">
                <i class="fa-solid fa-school"></i>
            </div>
            <div>
                <h3 class="mb-0">SIAKAD</h3>
                <small class="text-muted">Academic Management System</small>
            </div>
        </div>
    </div>

    <div class="sidebar-scrollbar">
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="sidebar-link @if(request()->routeIs('dashboard')) active @endif">
                <span class="icon"><i class="fa-solid fa-gauge-high"></i></span>
                <span>Dashboard</span>
            </a>

            @if($isAdmin)
                <div class="sidebar-section">
                    <div class="sidebar-heading">Master Data</div>
                    <a href="{{ route('mahasiswa.index') }}" class="sidebar-link @if(request()->routeIs('mahasiswa.*')) active @endif">
                        <span class="icon"><i class="fa-solid fa-user-graduate"></i></span>
                        <span>Mahasiswa</span>
                    </a>
                    <a href="{{ route('dosen.index') }}" class="sidebar-link @if(request()->routeIs('dosen.*')) active @endif">
                        <span class="icon"><i class="fa-solid fa-chalkboard-user"></i></span>
                        <span>Dosen</span>
                    </a>
                    <a href="{{ route('mata-kuliah.index') }}" class="sidebar-link @if(request()->routeIs('mata-kuliah.*')) active @endif">
                        <span class="icon"><i class="fa-solid fa-book-open"></i></span>
                        <span>Mata Kuliah</span>
                    </a>
                </div>
                <div class="sidebar-section">
                    <div class="sidebar-heading">Akademik</div>
                    <a href="{{ route('nilai.index') }}" class="sidebar-link @if(request()->routeIs('nilai.*')) active @endif">
                        <span class="icon"><i class="fa-solid fa-chart-simple"></i></span>
                        <span>Nilai</span>
                    </a>
                    <a href="{{ route('krs.index') }}" class="sidebar-link @if(request()->routeIs('krs.*')) active @endif">
                        <span class="icon"><i class="fa-solid fa-list-check"></i></span>
                        <span>KRS</span>
                    </a>
                </div>
                <div class="sidebar-section">
                    <div class="sidebar-heading">Laporan</div>
                    <a href="#" class="sidebar-link">
                        <span class="icon"><i class="fa-solid fa-file-lines"></i></span>
                        <span>Laporan Mahasiswa</span>
                    </a>
                    <a href="#" class="sidebar-link">
                        <span class="icon"><i class="fa-solid fa-file-chart-line"></i></span>
                        <span>Laporan Nilai</span>
                    </a>
                </div>
            @elseif($isDosen)
                <div class="sidebar-section">
                    <div class="sidebar-heading">Akademik</div>
                    <a href="{{ route('mata-kuliah.index') }}" class="sidebar-link @if(request()->routeIs('mata-kuliah.*')) active @endif">
                        <span class="icon"><i class="fa-solid fa-book-open"></i></span>
                        <span>Mata Kuliah Saya</span>
                    </a>
                    <a href="{{ route('nilai.index') }}" class="sidebar-link @if(request()->routeIs('nilai.*')) active @endif">
                        <span class="icon"><i class="fa-solid fa-pen-to-square"></i></span>
                        <span>Input Nilai</span>
                    </a>
                    <a href="{{ route('krs.index') }}" class="sidebar-link @if(request()->routeIs('krs.*')) active @endif">
                        <span class="icon"><i class="fa-solid fa-users"></i></span>
                        <span>Mahasiswa Pengambil MK</span>
                    </a>
                </div>
                <div class="sidebar-section">
                    <div class="sidebar-heading">Mahasiswa</div>
                    <a href="{{ route('mahasiswa.index') }}" class="sidebar-link @if(request()->routeIs('mahasiswa.*')) active @endif">
                        <span class="icon"><i class="fa-solid fa-users"></i></span>
                        <span>Data Mahasiswa</span>
                    </a>
                </div>
            @else
                <div class="sidebar-section">
                    <div class="sidebar-heading">Akademik</div>
                    <a href="{{ route('mata-kuliah.index') }}" class="sidebar-link @if(request()->routeIs('mata-kuliah.*')) active @endif">
                        <span class="icon"><i class="fa-solid fa-book-open"></i></span>
                        <span>Mata Kuliah Saya</span>
                    </a>
                    <a href="{{ route('nilai.index') }}" class="sidebar-link @if(request()->routeIs('nilai.*')) active @endif">
                        <span class="icon"><i class="fa-solid fa-graduation-cap"></i></span>
                        <span>Nilai Saya</span>
                    </a>
                    <a href="{{ route('krs.create') }}" class="sidebar-link @if(request()->routeIs('krs.create') || request()->routeIs('krs.my')) active @endif">
                        <span class="icon"><i class="fa-solid fa-clipboard-list"></i></span>
                        <span>Isi KRS</span>
                    </a>
                </div>
            @endif

            <div class="sidebar-section">
                <div class="sidebar-heading">Pengaturan</div>
                <a href="{{ route('dashboard') }}" class="sidebar-link">
                    <span class="icon"><i class="fa-solid fa-user"></i></span>
                    <span>{{ $isAdmin ? 'Profil Saya' : ($isDosen ? 'Akun Saya' : 'Data Pribadi') }}</span>
                </a>
            </div>
        </nav>
    </div>

    <div class="sidebar-footer mt-auto pt-4 border-top border-white-10">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-soft-white w-100 d-flex align-items-center justify-content-center gap-2">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </button>
        </form>
    </div>
</div>
