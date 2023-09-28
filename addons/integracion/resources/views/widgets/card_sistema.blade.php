<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <h3 class="card-title">{{ $titulo }} @if(isset($dev) && $dev) <br><small class="text-muted">Modo demostración. Datos aleatorios.</small> @endif</h3>
            </div>
            <div class="col-12 text-center">
                <div class="h1 my-4">
                    <i class="{{ $icon }} display-1 text-head text-opacity-20"></i>
                    @if (isset($icon2))
                        <i class="{{ $icon2 }} display-2 text-head text-opacity-20"></i>
                    @endif
                </div>
            </div>
            <div class="col-12">
                <div class="d-block text-muted mb-3">
                    {{ $descripcion }}
                </div>
            </div>
            <div class="col-12 text-center">
                <a class="btn btn-outline-{{ isset($color) ? $color : 'primary' }}" target="_blank" href="{{ $url }}">Ver APIs</a>

                @if (isset($link))
                    <a class="btn btn-{{ isset($color) ? $color : 'primary' }}" target="_blank" href="{{ $link }}">Ir al sistema</a>
                @endif
            </div>
        </div>
    </div>
</div>
