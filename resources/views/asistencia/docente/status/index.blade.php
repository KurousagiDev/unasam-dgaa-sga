@extends('layouts.nifty3.app')
@section('pagetitle', 'Status asistencia docente')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Docentes</a></li>
            <li class="breadcrumb-item"><a
                    href="{{ route('trabajador.show', $trabajador) }}">{{ $trabajador->NombreCompleto }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Asistencia</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Diagnóstico de asistencia</h1>
    <p class="lead">
        Revisa si la programación de la asistencia del docente es correcta.
    </p>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <h5 class="card-title">Información</h5>

                        </div>
                        <div class="col-12 table-responsive">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
@endsection
@section('js')
@endsection
