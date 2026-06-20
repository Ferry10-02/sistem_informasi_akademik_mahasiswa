@extends('layouts.app')

@section('title', 'Dashboard Dosen')

@section('content')
<div class="row g-4 mb-4">
    @include('components.stat-card', ['icon' => 'fa-book-open', 'title' => 'Mata Kuliah Diampu', 'value' => $totalMataKuliahDiampu, 'trend' => '+1.1%', 'note' => 'Kelas aktif', 'variant' => 'primary'])
    @include('components.stat-card', ['icon' => 'fa-users', 'title' => 'Mahasiswa Aktif', 'value' => $totalMahasiswaAktif, 'trend' => '+3.4%', 'note' => 'Peserta aktif', 'variant' => 'success'])
    @include('components.stat-card', ['icon' => 'fa-pen-to-square', 'title' => 'Nilai Diinput', 'value' => $totalNilaiDiinput, 'trend' => '+2.6%', 'note' => 'Update nilai', 'variant' => 'warning'])
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-7">
        <div class="card surface shadow-soft chart-card p-4 border-0">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h5 class="mb-1">Grafik Nilai Mahasiswa</h5>
                    <p class="text-muted mb-0">Distribusi nilai per grade untuk mata kuliah.</p>
                </div>
                <span class="badge-pill bg-primary text-white">Insight</span>
            </div>
            <canvas id="gradeChart"></canvas>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card surface shadow-soft p-4 border-0">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h5 class="mb-1">Aktivitas Pengajaran</h5>
                    <p class="text-muted mb-0">Ringkasan entri nilai dan kelas terbaru.</p>
                </div>
                <span class="badge-pill bg-secondary text-white">Live</span>
            </div>
            <div class="list-group">
                @foreach($recentActivities as $activity)
                    <div class="list-group-item surface-strong border-0 rounded-4 mb-2">
                        <div class="d-flex align-items-center justify-content-between gap-3">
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
    const gradeLabels = @json($gradeData->pluck('grade'));
    const gradeValues = @json($gradeData->pluck('total'));

    new Chart(document.getElementById('gradeChart'), {
        type: 'line',
        data: {
            labels: gradeLabels,
            datasets: [{
                label: 'Distribusi Grade',
                data: gradeValues,
                borderColor: '#2563EB',
                backgroundColor: 'rgba(37,99,235,.18)',
                fill: true,
                tension: 0.4,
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
</script>
@endpush