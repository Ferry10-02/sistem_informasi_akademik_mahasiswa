@extends('layouts.base')

@section('title', 'Login SIAKAD')

@section('body')
<div class="auth-shell">
    <section class="auth-panel">
        <div class="pill"><i class="fa-solid fa-university"></i> Sistem Informasi Akademik</div>
        <div>
            <h1>Selamat Datang di SIAKAD</h1>
            <p class="mb-4">Akses data mahasiswa, mata kuliah, dan nilai dengan antarmuka yang profesional, responsif, dan enterprise-grade.</p>
        </div>
        <div class="d-flex gap-3 flex-wrap">
            <div class="p-4 surface-strong rounded-4">
                <h6 class="mb-2">Dashboard Analitik</h6>
                <p class="mb-0 text-muted">Ringkasan KPI dan laporan instan.</p>
            </div>
            <div class="p-4 surface-strong rounded-4">
                <h6 class="mb-2">Manajemen Nilai</h6>
                <p class="mb-0 text-muted">Nilai otomatis dan grade konversi.</p>
            </div>
        </div>
    </section>
    <section class="auth-card">
        <h2>Masuk ke Akun Anda</h2>
        <p class="text-muted mb-4">Masukkan email dan password untuk melanjutkan.</p>
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control" id="email" placeholder="name@company.com" value="{{ old('email') }}" required autofocus>
                <label for="email">Email</label>
            </div>
            <div class="form-floating mb-3 position-relative">
                <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                <label for="password">Password</label>
                <button type="button" class="btn btn-sm btn-soft-primary position-absolute top-50 end-0 translate-middle-y me-2" id="togglePassword">Tampilkan</button>
            </div>
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>
                <a href="#" class="link-secondary">Lupa password?</a>
            </div>
            <div class="d-grid">
                <button class="btn btn-primary btn-lg">Masuk</button>
            </div>
        </form>
        <div class="auth-footer">Masuk sebagai admin dengan akun terdaftar.</div>
    </section>
</div>
<script>
    document.getElementById('togglePassword')?.addEventListener('click', function() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
        this.textContent = input.type === 'password' ? 'Tampilkan' : 'Sembunyikan';
    });
</script>
@endsection
