@extends('print.layout')

@section('title', 'Informe técnico - ' . ($curso_programado->datoscurso ? $curso_programado->datoscurso->Nombre : $curso_programado->Curso) . ' - ' . $curso_programado->Seccion)

@section('content')
    <div class="container">
        @include('auth._header')
        <div class="row">
            <div class="col-xs-9">
                <h2 class="mar-no">Informe técnico de auditoría</h2>
                <h3 class="mar-no">
                    {{ $curso_programado->datoscurso ? $curso_programado->datoscurso->Nombre : $curso_programado->Curso }}
                    <small>
                        Sección: {{ $curso_programado->Seccion }} · Semestre: {{ $curso_programado->Semestre }}
                        @if (!empty($rango['duracion']))
                            · Duración:
                            {{ \Carbon\Carbon::parse($rango['duracion']->fecha_inicio)->format('d/m/Y') }}
                            –
                            {{ \Carbon\Carbon::parse($rango['duracion']->fecha_fin)->format('d/m/Y') }}
                        @endif
                    </small>
                </h3>
            </div>
            <div class="col-xs-3 text-right">
                <div class="mar-no">{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</div>
                <div>{{ user()->getId() }}</div>
            </div>
        </div>
        <hr>
        @include('auditoria::pages.curso_programado._contenido')
    </div>
@endsection

@section('css')
    <style>
        td, th { vertical-align: middle !important; font-size: 11px; }
        h4 { font-size: 14px; margin-top: 14px; margin-bottom: 6px; }
        .label { font-size: 10px; padding: 2px 6px; }
        .mar-btm { margin-bottom: 4px; }
        p.small { font-size: 10px; }
    </style>
@endsection
