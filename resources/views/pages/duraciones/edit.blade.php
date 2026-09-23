@extends('layouts.nifty3.app')
@section('pagetitle', 'Editar duración')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('duraciones.index') }}">Duraciones</a></li>
            <li class="breadcrumb-item active" aria-current="page">Editar</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Editar duración {{ $duracion->semestre }}</h1>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-8">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('duraciones.update', $duracion->id) }}">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label" for="semestre">Semestre <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="semestre" name="semestre"
                                       value="{{ old('semestre', $duracion->semestre) }}" required maxlength="10">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="fecha_inicio">Fecha inicio <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio"
                                       value="{{ old('fecha_inicio', $duracion->fecha_inicio ? $duracion->fecha_inicio->format('Y-m-d') : '') }}"
                                       required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="fecha_fin">Fecha fin <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin"
                                       value="{{ old('fecha_fin', $duracion->fecha_fin ? $duracion->fecha_fin->format('Y-m-d') : '') }}"
                                       required>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Guardar cambios</button>
                            <a href="{{ route('duraciones.index') }}" class="btn btn-light">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
