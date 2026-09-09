@extends('layouts.nifty3.app')
@section('pagetitle', 'Reporte de asignación de ambientes')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('ambientes.index') }}">Ambientes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Reporte</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Reporte de asignación de ambientes</h1>
    <p class="lead">Genere un PDF con ambientes por escuela o escuelas por ambiente.</p>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('ambientes.reporte.pdf') }}" method="POST" target="_blank">
                        {{ csrf_field() }}

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Tipo de reporte</label>
                                <select class="form-select" name="modo" id="modo">
                                    <option value="escuela" {{ $modo === 'escuela' ? 'selected' : '' }}>
                                        Ambientes por escuela
                                    </option>
                                    <option value="ambiente" {{ $modo === 'ambiente' ? 'selected' : '' }}>
                                        Escuelas por ambiente
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Semestre</label>
                                <select class="form-select" name="semestre" required>
                                    @foreach ($semestres as $s)
                                        <option value="{{ $s->Semestre }}"
                                            {{ $s->Semestre === $semestre ? 'selected' : '' }}>
                                            {{ $s->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tipo de horario</label>
                                <select class="form-select" name="tipo_horario" required>
                                    @foreach ($tiposHorario as $tipo)
                                        <option value="{{ trim($tipo->TipoHorario) }}"
                                            {{ trim($tipo->TipoHorario) === trim($tipoHorario) ? 'selected' : '' }}>
                                            {{ $tipo->Descripcion }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6" id="campo_escuela">
                                <label class="form-label">Escuela</label>
                                <select class="form-select" name="escuela_id">
                                    <option value="">Todas las escuelas</option>
                                    @foreach ($escuelas as $escuela)
                                        <option value="{{ $escuela->id }}">
                                            {{ $escuela->nombre }} ({{ $escuela->abreviatura }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6" id="campo_ambiente" style="display: none;">
                                <label class="form-label">Ambiente</label>
                                <select class="form-select" name="ambiente">
                                    <option value="">Todos los ambientes</option>
                                    @foreach ($ambientes as $ambiente)
                                        <option value="{{ trim($ambiente->Ambiente) }}">
                                            {{ trim($ambiente->Ambiente) }} — {{ $ambiente->Descripcion }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <hr>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="pli-printer"></i> Generar PDF
                            </button>
                            <a href="{{ route('ambientes.asignacion.index') }}" class="btn btn-light">Volver</a>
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
            var modo = document.getElementById('modo');
            var campoEscuela = document.getElementById('campo_escuela');
            var campoAmbiente = document.getElementById('campo_ambiente');

            function actualizarCampos() {
                if (modo.value === 'escuela') {
                    campoEscuela.style.display = '';
                    campoAmbiente.style.display = 'none';
                } else {
                    campoEscuela.style.display = 'none';
                    campoAmbiente.style.display = '';
                }
            }

            modo.addEventListener('change', actualizarCampos);
            actualizarCampos();
        })();
    </script>
@endsection
