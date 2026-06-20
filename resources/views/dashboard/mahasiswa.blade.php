@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="row g-4 mb-4">
    @include('components.stat-card', ['icon' => 'fa-book-open', 'title' => 'Mata Kuliah Diambil', 'value' => $totalMataKuliahDiambil, 'trend' => '+1.4%', 'note' => 'Progres semester', 'variant' => 'primary'])
    @include('components.stat-card', ['icon' => 'fa-layer-group', 'title' => 'Total SKS', 'value' => $totalSks, 'trend' => '+0.8%', 'note' => 'Beban kredit', 'variant' => 'success'])
    @include('components.stat-card', ['icon' => 'fa-chart-simple', 'title' => 'Rata-rata Nilai', 'value' => $avgNilai, 'trend' => '+2.2%', 'note' => 'Performa akademik', 'variant' => 'warning'])
    @include('components.stat-card', ['icon' => 'fa-award', 'title' => 'IPK', 'value' => $ipk, 'trend' => '+0.3%', 'note' => 'Target semester', 'variant' => 'danger'])
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="card surface shadow-soft chart-card p-4 border-0">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h5 class="mb-1">Perkembangan Nilai</h5>
                    <p class="text-muted mb-0">Nilai terakhir untuk semua mata kuliah.</p>
                </div>
                <span class="badge-pill bg-primary text-white">Progress</span>
            </div>
            <canvas id="nilaiTrendChart"></canvas>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card surface shadow-soft p-4 border-0">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h5 class="mb-1">Ringkasan Akademik</h5>
                    <p class="text-muted mb-0">Statistik perkuliahanmu tahun ini.</p>
                </div>
                <span class="badge-pill bg-secondary text-white">Personal</span>
            </div>
            <div class="row g-3">
                <div class="col-12">
                    <div class="p-4 surface-strong rounded-4">
                        <span class="text-muted d-block mb-2">Status</span>
                        <h5 class="mb-1">Aktif</h5>
                        <small class="text-success">Terdaftar di sistem</small>
                    </div>
                </div>
                <div class="col-12">
                    <div class="p-4 surface-strong rounded-4">
                        <span class="text-muted d-block mb-2">Semester</span>
                        <h5 class="mb-1">Genap/2026</h5>
                        <small class="text-muted">Jadwal akademik</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const labels = @json($nilaiTrendLabels);
    const values = @json($nilaiTrendValues);

    new Chart(document.getElementById('nilaiTrendChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Nilai Mata Kuliah',
                data: values,
                backgroundColor: '#3B82F6',
                borderRadius: 18,
                maxBarThickness: 36,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#64748B' } },
                y: { grid: { color: 'rgba(15,23,42,.06)' }, ticks: { color: '#64748B' }, suggestedMax: 100 }
            }
        }
    });
</script>
@endpush