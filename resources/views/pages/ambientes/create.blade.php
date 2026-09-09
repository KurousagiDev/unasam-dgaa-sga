@extends('layouts.nifty3.app')
@section('pagetitle', 'Nuevo ambiente')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('ambientes.index') }}">Ambientes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Nuevo</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Nuevo ambiente</h1>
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
                                <input type="text" class="form-control" name="Sede" value="01" maxlength="2">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Código <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="Ambiente" required maxlength="10">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Pabellón</label>
                                <input type="text" class="form-control" name="Pabellon" maxlength="10">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Descripción <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="Descripcion" required maxlength="100">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Capacidad <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="Capacidad" required min="1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tipo de ambiente <span class="text-danger">*</span></label>
                                <select class="form-select" name="TipoAmbiente" required>
                                    <option value="">Seleccione</option>
                                    @foreach ($tiposAmbiente as $tipo)
                                        <option value="{{ trim($tipo->TipoAmbiente) }}">{{ $tipo->Descripcion }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Lugar</label>
                                <select class="form-select" name="Lugar">
                                    <option value="">Sin lugar</option>
                                    @foreach ($lugares as $lugar)
                                        <option value="{{ trim($lugar->Lugar) }}">{{ $lugar->Descripcion }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Activo</label>
                                <select class="form-select" name="Activo">
                                    <option value="1">Sí</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Guardar</button>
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

            document.getElementById('form_ambiente').addEventListener('submit', function(e) {
                e.preventDefault();
                var form = e.target;
                var data = {};
                var elements = form.querySelectorAll('[name]');
                for (var i = 0; i < elements.length; i++) {
                    data[elements[i].name] = elements[i].value;
                }

                axios.post('/api/ambientes', data)
                    .then(function() {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire('Guardado', 'El ambiente se registró correctamente', 'success');
                        }
                    })
                    .catch(function(err) {
                        var msg = (err.response && err.response.data && err.response.data.message) ? err.response.data.message : 'No se pudo guardar';
                        if (typeof Swal !== 'undefined') {
                            Swal.fire('Error', msg, 'error');
                        }
                    });
            });
        })();
    </script>
@endsection
