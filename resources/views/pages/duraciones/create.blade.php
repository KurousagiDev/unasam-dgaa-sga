@extends('layouts.nifty3.app')
@section('pagetitle', 'Nueva duración')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('duraciones.index') }}">Duraciones</a></li>
            <li class="breadcrumb-item active" aria-current="page">Nueva</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Nueva duración</h1>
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
                    <form method="POST" action="{{ route('duraciones.store') }}">
                        {{ csrf_field() }}
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label" for="semestre">Semestre <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="semestre" name="semestre"
                                       value="{{ old('semestre') }}" required maxlength="10"
                                       placeholder="Ej. 2025-1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="fecha_inicio">Fecha inicio <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio"
                                       value="{{ old('fecha_inicio') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="fecha_fin">Fecha fin <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin"
                                       value="{{ old('fecha_fin') }}" required>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Guardar</button>
                            <a href="{{ route('duraciones.index') }}" class="btn btn-light">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
