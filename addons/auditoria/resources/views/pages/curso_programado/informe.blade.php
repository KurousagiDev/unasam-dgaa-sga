@extends('auditoria::layouts.app')

@section('pagetitle', 'Informe técnico de auditoría')
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('auditoria.curso_programado.show', $curso_programado->CursoProgramado) }}">Curso programado</a></li>
            <li class="breadcrumb-item active" aria-current="page">Informe técnico</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Informe técnico</h1>
    <p class="lead">
        Historial de sílabo, fórmula, notas y accesos —
        @if ($curso_programado->datoscurso)
            {{ $curso_programado->datoscurso->Nombre }}
        @else
            {{ $curso_programado->Curso }}
        @endif
        ({{ $curso_programado->Seccion }})
    </p>
@endsection

@section('content')
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('auditoria.curso_programado.show', $curso_programado->CursoProgramado) }}" class="btn btn-sm btn-default">Volver al hub</a>
            <a href="{{ route('auditoria.curso_programado.informe', array_filter([
                'curso_programado' => $curso_programado->CursoProgramado,
                'fecha_inicio' => $rango['fecha_inicio'],
                'fecha_fin' => $rango['fecha_fin'],
                'print' => 1,
            ])) }}" class="btn btn-sm btn-primary" target="_blank" rel="noopener">Descargar PDF</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @include('auditoria::pages.curso_programado._contenido')
        </div>
    </div>
@endsection

@section('css')
    <style>
        h4 { margin-top: 1.5rem; margin-bottom: 0.75rem; }
        .table th, .table td { vertical-align: middle; font-size: 13px; }
        .label { font-size: 11px; padding: 2px 6px; }
    </style>
@endsection
