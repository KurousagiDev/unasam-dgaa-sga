@extends('layouts.nifty3.app')
@section('pagetitle', 'Editar ambiente')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('ambientes.index') }}">Ambientes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Editar</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Editar ambiente {{ trim($item->Ambiente) }}</h1>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form id="form_ambiente">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Sede</label>
                                <input type="text" class="form-control" value="{{ trim($item->Sede) }}" disabled>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Código</label>
                                <input type="text" class="form-control" value="{{ trim($item->Ambiente) }}" disabled>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Pabellón</label>
                                <input type="text" class="form-control" name="Pabellon" value="{{ $item->Pabellon }}" maxlength="10">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Descripción <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="Descripcion" value="{{ $item->Descripcion }}" required maxlength="100">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Capacidad <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="Capacidad" value="{{ $item->Capacidad }}" required min="1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tipo de ambiente <span class="text-danger">*</span></label>
                                <select class="form-select" name="TipoAmbiente" required>
                                    @foreach ($tiposAmbiente as $tipo)
                                        <option value="{{ trim($tipo->TipoAmbiente) }}"
                                            {{ trim($tipo->TipoAmbiente) === trim($item->TipoAmbiente) ? 'selected' : '' }}>
                                            {{ $tipo->Descripcion }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Lugar</label>
                                <select class="form-select" name="Lugar">
                                    <option value="">Sin lugar</option>
                                    @foreach ($lugares as $lugar)
                                        <option value="{{ trim($lugar->Lugar) }}"
                                            {{ trim($lugar->Lugar) === trim($item->Lugar) ? 'selected' : '' }}>
                                            {{ $lugar->Descripcion }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Activo</label>
                                <select class="form-select" name="Activo">
                                    <option value="1" {{ $item->Activo ? 'selected' : '' }}>Sí</option>
                                    <option value="0" {{ !$item->Activo ? 'selected' : '' }}>No</option>
                                </select>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Guardar cambios</button>
                            <a href="{{ route('ambientes.index') }}" class="btn btn-light">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        (function() {
            var token = document.head.querySelector('meta[name="token"]');
            if (token) {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('value');
            }

            var sede = {!! json_encode(trim($item->Sede)) !!};
            var ambiente = {!! json_encode(trim($item->Ambiente)) !!};

            document.getElementById('form_ambiente').addEventListener('submit', function(e) {
                e.preventDefault();
                var form = e.target;
                var data = {};
                var elements = form.querySelectorAll('[name]');
                for (var i = 0; i < elements.length; i++) {
                    data[elements[i].name] = elements[i].value;
                }

                axios.patch('/api/ambientes/' + encodeURIComponent(sede) + '/' + encodeURIComponent(ambiente), data)
                    .then(function() {
                        window.location.href = '{{ route('ambientes.index') }}';
                    })
                    .catch(function(err) {
                        var msg = (err.response && err.response.data && err.response.data.message) ? err.response.data.message : 'No se pudo guardar';
                        if (typeof swal !== 'undefined') {
                            swal('Error', msg, 'error');
                        }
                    });
            });
        })();
    </script>
@endsection
