@extends('layouts.nifty3.app')
@section('pagetitle', 'Validación de horarios - ' . $semestre)

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Escuelas</a></li>
            <li class="breadcrumb-item active" aria-current="page">Validación de horarios</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Validación de horarios</h1>
    <p class="lead">
        Validación directa de horarios por escuela y semestre. La validación bloquea la carga lectiva; quitar la validación la vuelve modificable.
    </p>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-10 offset-md-1">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Horarios por escuela</h5>

                    <form class="row g-3 align-items-center mb-4" id="form_semestre" method="GET"
                          action="{{ route('escuelas.validacion_horario.index') }}">
                        <div class="col-12 col-sm-4 col-md-3">
                            <div class="form-floating">
                                <select class="form-select" id="semestres" aria-label="Semestre" name="semestre"
                                        onchange="document.getElementById('form_semestre').submit();">
                                    @foreach ($semestres as $s)
                                        <option value="{{ $s->Semestre }}"
                                            {{ $s->Semestre === $semestre ? 'selected' : '' }}>
                                            {{ $s->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="semestres">Semestre</label>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm align-middle" id="tabla_horarios">
                            <thead>
                                <tr>
                                    <th class="text-center" width="5%">N°</th>
                                    <th>Escuela</th>
                                    <th class="text-center">Validado</th>
                                    <th class="text-center">Fecha de validación</th>
                                    @if(user()->administrador())
                                        <th>Validado por</th>
                                    @endif
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($escuelas as $index => $escuela)
                                    <?php $horario = $horarios->get($escuela->id); ?>
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>
                                            <span class="fw-semibold">{{ $escuela->nombre }}</span>
                                            <br>
                                            <small class="text-muted">{{ $escuela->abreviatura }}</small>
                                        </td>
                                        <td class="text-center">
                                            @if($horario && $horario->validado)
                                                <span class="badge bg-success">Validado</span>
                                            @else
                                                <span class="badge bg-danger">No validado</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            {{ $horario && $horario->fecha_validacion ? $horario->fecha_validacion : '--' }}
                                        </td>
                                        @if(user()->administrador())
                                            <td>
                                                {{ $horario && $horario->validador ? $horario->validador->getName() : '--' }}
                                            </td>
                                        @endif
                                        <td class="text-center">
                                            @if(!$horario || !$horario->validado)
                                                <form action="{{ route('api.escuelas.validacion_horario.validar', $escuela) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('¿Validar directamente el horario de {{ $escuela->abreviatura }}? La carga lectiva dejará de ser modificable.');">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="semestre" value="{{ $semestre }}">
                                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                                        Validar directamente
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('api.escuelas.validacion_horario.destroy', [$escuela, $horario]) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('¿Quitar la validación de {{ $escuela->abreviatura }}? La carga lectiva volverá a ser modificable.');">
                                                    {{ csrf_field() }}
                                                    {{ method_field('DELETE') }}
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        Quitar validación
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
