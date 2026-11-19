@extends('layouts.nifty3.app')
@section('pagetitle', 'Editar clase')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Docentes</a></li>
            <li class="breadcrumb-item"><a
                   href="{{ route('trabajador.show', $trabajador) }}">{{ $trabajador->NombreCompleto }}</a></li>
            <li class="breadcrumb-item"><a
                   href="{{ route('asistencia.curso.s02.diagnostico', [$curso_programado, 'tipo' => $tipo]) }}">Diagnóstico</a></li>
            <li class="breadcrumb-item active" aria-current="page">Editar clase #{{ $clase->id }}</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Editar clase</h1>
    <p class="lead">
        {{ encode($curso->datoscurso->Nombre) }} · Sección {{ $curso->Seccion }}{{ $curso->Grupo ? ' · Grupo '.$curso->Grupo : '' }}
        · Clase #{{ $clase->id }}
    </p>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Datos de la clase</h5>

                    @include('layouts.nifty3.common.form_errors')

                    <form action="{{ route('asistencia.curso.clase.update', [$curso_programado, $clase->id]) }}"
                          method="POST">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input type="hidden" name="tipo" value="{{ $tipo }}">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="fecha_inicio" class="form-label">Fecha y hora de inicio</label>
                                <input type="datetime-local"
                                       class="form-control"
                                       id="fecha_inicio"
                                       name="fecha_inicio"
                                       required
                                       value="{{ old('fecha_inicio', Carbon::parse($clase->fecha_inicio)->format('Y-m-d\TH:i')) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="fecha_fin" class="form-label">Fecha y hora de fin</label>
                                <input type="datetime-local"
                                       class="form-control"
                                       id="fecha_fin"
                                       name="fecha_fin"
                                       required
                                       value="{{ old('fecha_fin', Carbon::parse($clase->fecha_fin)->format('Y-m-d\TH:i')) }}">
                            </div>
                            <div class="col-md-4">
                                <label for="numero_semana" class="form-label">Número de semana</label>
                                <input type="number"
                                       class="form-control"
                                       id="numero_semana"
                                       name="numero_semana"
                                       min="1"
                                       max="52"
                                       required
                                       value="{{ old('numero_semana', $clase->numero_semana) }}">
                            </div>
                            <div class="col-md-4">
                                <label for="estado" class="form-label">Estado</label>
                                <select class="form-select" id="estado" name="estado" required>
                                    @foreach (['pendiente', 'COMPLETADO', 'RECUPERADO'] as $estado)
                                        <option value="{{ $estado }}"
                                            {{ old('estado', $clase->estado) == $estado ? 'selected' : '' }}>
                                            {{ $estado }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="ambiente" class="form-label">Ambiente</label>
                                <input type="text"
                                       class="form-control"
                                       id="ambiente"
                                       name="ambiente"
                                       maxlength="100"
                                       value="{{ old('ambiente', $clase->ambiente) }}">
                            </div>
                        </div>

                        <div class="mt-4 d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary">Guardar cambios</button>
                            <a href="{{ route('asistencia.curso.s02.diagnostico', [$curso_programado, 'tipo' => $tipo]) }}"
                               class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Referencia</h5>
                    <dl class="row mb-0 small">
                        <dt class="col-5">Sesión ID</dt>
                        <dd class="col-7">{{ $clase->sesion_id }}</dd>
                        <dt class="col-5">N° sesión</dt>
                        <dd class="col-7">{{ $clase->sesion ? $clase->sesion->numero_sesion : '—' }}</dd>
                        <dt class="col-5">Validado</dt>
                        <dd class="col-7">{{ $clase->validado ? 'Sí' : 'No' }}</dd>
                        <dt class="col-5">Regularizado</dt>
                        <dd class="col-7">{{ $clase->regularizado ? 'Sí' : 'No' }}</dd>
                        <dt class="col-5">Tema</dt>
                        <dd class="col-7">{{ $clase->tema ?: '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
@endsection
@section('js')
@endsection
