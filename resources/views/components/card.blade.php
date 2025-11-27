<div class="card shadow-sm border-0 mb-4">
    @if(isset($header))
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0 fw-bold">{{ $header }}</h5>
        </div>
    @endif

    <div class="card-body p-4">
        {{ $slot }}
    </div>

    @if(isset($footer))
        <div class="card-footer bg-light border-top py-3">
            {{ $footer }}
        </div>
    @endif
</div>
