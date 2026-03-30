@php
    $label = $label ?? '';
    $value = $value ?? '';
    $color = $color ?? 'primary';
    $icon = $icon ?? 'pli-calendar-3 fs-1';
@endphp

<div class="col-12">
    <div class="card border-1 border-light mb-3 mb-xl-3 shadow-none">
        <div class="card-body py-3 d-flex align-items-stretch">
            <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-start text-{{ $color }}">
                <i class="{{ $icon }}"></i>
            </div>
            <div class="flex-grow-1 ms-3">
                <h5 class="h2 mb-0">{{ $value }}</h5>
                <p class="mb-0">{{ $label }}</p>
            </div>
        </div>
    </div>
</div>
