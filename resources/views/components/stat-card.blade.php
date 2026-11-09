@props(['title', 'value', 'icon', 'color' => 'primary', 'subtitle' => null])
<div class="card stat-card h-100">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <p class="text-muted small mb-1">{{ $title }}</p>
                <h4 class="fw-bold mb-0" style="color: var(--bs-{{ $color }})">{{ $value }}</h4>
                @if($subtitle)<p class="text-muted small mt-1 mb-0">{{ $subtitle }}</p>@endif
            </div>
            <div class="rounded-3 p-3" style="background: rgba(var(--bs-{{ $color }}-rgb), 0.1)">
                <i class="{{ $icon }} fa-lg" style="color: var(--bs-{{ $color }})"></i>
            </div>
        </div>
    </div>
</div>
