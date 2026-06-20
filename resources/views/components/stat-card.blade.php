@props(['icon', 'title', 'value', 'trend' => null, 'note' => null, 'variant' => 'primary'])

<div class="col-lg-3 col-sm-6">
    <div class="card surface shadow-soft metric-card p-4 border-0">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="stat-ring {{ $variant }}"><i class="fa-solid {{ $icon }}"></i></div>
            <div>
                <div class="text-muted text-uppercase fs-xs">{{ $title }}</div>
                <h3 class="mb-0">{{ $value }}</h3>
            </div>
        </div>
        <div class="d-flex align-items-center justify-content-between">
            <span class="text-{{ $variant == 'danger' ? 'danger' : 'success' }}">{{ $trend }}</span>
            <span class="text-muted">{{ $note }}</span>
        </div>
    </div>
</div>
