@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-sm-6">
        <div class="card surface shadow-soft metric-card p-4 border-0">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="stat-ring primary"><i class="fa-solid fa-user-graduate"></i></div>
                <div>
                    <div class="text-muted text-uppercase fs-xs">Total Mahasiswa</div>
                    <h3 class="mb-0">{{ $totalMahasiswa }}</h3>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <span class="text-success">+4.8%</span>
                <span class="text-muted">vs last month</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="card surface shadow-soft metric-card p-4 border-0">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="stat-ring success"><i class="fa-solid fa-book"></i></div>
                <div>
                    <div class="text-muted text-uppercase fs-xs">Total Mata Kuliah</div>
                    <h3 class="mb-0">{{ $totalMataKuliah }}</h3>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <span class="text-success">+1.2%</span>
                <span class="text-muted">vs last month</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="card surface shadow-soft metric-card p-4 border-0">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="stat-ring warning"><i class="fa-solid fa-star"></i></div>
                <div>
                    <div class="text-muted text-uppercase fs-xs">Total Nilai</div>
                    <h3 class="mb-0">{{ $totalNilai }}</h3>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <span class="text-danger">-0.8%</span>
                <span class="text-muted">vs last month</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="card surface shadow-soft metric-card p-4 border-0">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="stat-ring danger"><i class="fa-solid fa-users"></i></div>
                <div>
                    <div class="text-muted text-uppercase fs-xs">Total User</div>
                    <h3 class="mb-0">{{ $totalUsers }}</h3>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <span class="text-success">+2.3%</span>
                <span class="text-muted">vs last month</span>
            </div>
        </div>
    </div>
</div>
<div class="row g-4 mb-4">
    <div class="col-xl-7">
        <div class="card surface shadow-soft chart-card p-4 border-0">
            <div class="card-header-compact mb-4">
                <div>
                    <h5>Mahasiswa per Jurusan</h5>
                    <p class="text-muted mb-0">Distribusi mahasiswa berdasarkan jurusan aktif.</p>
                </div>
                <span class="badge-pill bg-primary text-white">Realtime</span>
            </div>
            <canvas id="jurusanChart"></canvas>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card surface shadow-soft chart-card p-4 border-0">
            <div class="card-header-compact mb-4">
                <div>
                    <h5>Distribusi Grade</h5>
                    <p class="text-muted mb-0">Perbandingan nilai A–E untuk semester ini.</p>
                </div>
                <span class="badge-pill bg-success text-white">Performance</span>
            </div>
            <canvas id="gradeChart"></canvas>
        </div>
    </div>
</div>
<div class="row g-4">
    <div class="col-xl-6">
        <div class="card surface shadow-soft p-4 border-0">
            <div class="card-header-compact mb-3">
                <h5>Ringkasan Sistem</h5>
            </div>
            <div class="row gy-3">
                <div class="col-md-6">
                    <div class="p-4 surface-strong rounded-4">
                        <span class="text-muted d-block mb-2">Rasio Kelulusan</span>
                        <h4 class="mb-1">89.6%</h4>
                        <small class="text-success">Stabil naik</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-4 surface-strong rounded-4">
                        <span class="text-muted d-block mb-2">Rata-rata Nilai</span>
                        <h4 class="mb-1">78.4</h4>
                        <small class="text-success">Performa baik</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-4 surface-strong rounded-4">
                        <span class="text-muted d-block mb-2">Aktivitas Pengguna</span>
                        <h4 class="mb-1">320</h4>
                        <small class="text-muted">Mesin LMS terhubung</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-4 surface-strong rounded-4">
                        <span class="text-muted d-block mb-2">Waktu Respon</span>
                        <h4 class="mb-1">142 ms</h4>
                        <small class="text-muted">Stabil & cepat</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card surface shadow-soft p-4 border-0">
            <div class="card-header-compact mb-3">
                <div>
                    <h5>Aktivitas Terbaru</h5>
                    <p class="text-muted mb-0">Entri nilai terbaru dan update kelas.</p>
                </div>
                <span class="badge-pill bg-secondary text-white">Latest</span>
            </div>
            <div class="list-group">
                @foreach($recentActivities as $activity)
                    <div class="list-group-item surface-strong border-0 rounded-4 mb-2">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="fw-semibold">{{ $activity->mahasiswa->nama }} - {{ $activity->mataKuliah->nama_mk }}</div>
                                <small class="text-muted">Nilai: {{ $activity->nilai }} • Grade {{ $activity->grade }}</small>
                            </div>
                            <span class="badge-pill bg-primary text-white">{{ $activity->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const jurusanLabels = @json($jurusanData->pluck('jurusan'));
    const jurusanValues = @json($jurusanData->pluck('total'));
    const gradeLabels = @json($gradeData->pluck('grade'));
    const gradeValues = @json($gradeData->pluck('total'));

    new Chart(document.getElementById('jurusanChart'), {
        type: 'bar',
        data: {
            labels: jurusanLabels,
            datasets: [{
                label: 'Jumlah Mahasiswa',
                data: jurusanValues,
                backgroundColor: '#2563EB',
                borderRadius: 18,
                maxBarThickness: 28,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#64748B' } },
                y: { grid: { color: 'rgba(15,23,42,.06)' }, ticks: { color: '#64748B' } }
            }
        }
    });

    new Chart(document.getElementById('gradeChart'), {
        type: 'doughnut',
        data: {
            labels: gradeLabels,
            datasets: [{
                data: gradeValues,
                backgroundColor: ['#10B981', '#3B82F6', '#F59E0B', '#F97316', '#EF4444'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom', labels: { color: '#64748B' } } },
        }
    });
</script>
@endpush
