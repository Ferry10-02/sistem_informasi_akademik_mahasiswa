<header class="topbar d-flex align-items-center justify-content-between gap-3 px-4 py-3 shadow-sm">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-soft-primary btn-sm d-xl-none" id="sidebarToggle"><i class="fa-solid fa-bars"></i></button>
        <div>
            <div class="breadcrumb breadcrumb-custom mb-1">
                <a href="{{ route('dashboard') }}">Home</a>
                <span class="active">{{ trim($__env->yieldContent('title')) }}</span>
            </div>
            <h1 class="h5 mb-0 fw-semibold">{{ trim($__env->yieldContent('title')) }}</h1>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3 flex-wrap">
        <div class="search-box d-none d-lg-flex align-items-center gap-2 px-3 shadow-soft">
            <i class="fa-solid fa-magnifying-glass text-muted"></i>
            <input type="search" class="form-control border-0 bg-transparent shadow-none p-0" placeholder="Search campus data...">
        </div>
        <button class="btn btn-icon btn-soft-primary position-relative">
            <i class="fa-solid fa-bell"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
        </button>
        <div class="dropdown">
            <button class="btn btn-white border shadow-sm rounded-pill px-3 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <span class="avatar bg-primary text-white rounded-circle me-2">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end py-2">
                <li class="px-3 py-2 text-muted small">{{ auth()->user()->role === 'admin' ? 'Administrator' : (auth()->user()->role === 'dosen' ? 'Dosen' : 'Mahasiswa') }}</li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fa-solid fa-user me-2"></i> Profil Saya</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
