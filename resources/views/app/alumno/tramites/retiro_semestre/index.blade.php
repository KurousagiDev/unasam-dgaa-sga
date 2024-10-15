@extends('layouts.nifty3.app')
@section('pagetitle', 'Retiros de semestre solicitados')

@section('title')
    <h1 class="page-title mb-0 mt-2">Retiros de semestre solicitadas</h1>
    <p class="lead">
        {{ $escuela->nombre }}
    </p>
@endsection
@section('content')
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-2"></div>
        <div class="col-xs-12 col-sm-12 col-md-8">
            <div class="card card-bordered-primary">
                <div class="card-header">
                    <h3 class="card-title">Mis cursos</h3>
                </div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-{{ session('alert') }} mt-3" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <table class="table table-condensed">
                        <thead>
                            <tr>
                                <th class="text-center">Código</th>
                                <th>Alumno</th>
                                <th class="text-center">Cursos</th>
                                <th class="text-center">Revisado</th>
                                <th class="text-center">Ejecutado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($alumnos as $alumno)
                                <tr>
                                    <td class="text-center">{{ $alumno->codigo }}</td>
                                    <td>{{ $alumno->nombre_completo }}</td>
                                    <td class="text-center">{{ $alumno->cursos }}</td>
                                    <td class="text-center">
                                        @if ($alumno->revisado)
                                            <div class="label label-success">Sí</div>
                                        @else
                                            <div class="label label-danger">No</div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($alumno->revisado)
                                            @if ($alumno->ejecutado)
                                                <div class="label label-success">Sí</div>
                                            @else
                                                <div class="label label-danger">No</div>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($alumno->revisado)
                                            <a href="{{ route('tramites.alumnos.retiro_semestre.show', [$alumno->codigo, $semestre]) }}" class="btn btn-primary btn-labeled">
                                                <i class="btn-label pli-letter-sent"></i> Ver detalles
                                            </a>
                                        @else
                                            <a href="{{ route('tramites.escuelas.retiro_semestre.edit', [$alumno->solicitud_id]) }}" class="btn btn-primary btn-labeled">
                                                <i class="btn-label pli-letter-sent"></i> Ver detalles
                                            </a>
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
@endsection
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !important;
        }

    </style>
@endsection
@section('js')
    <script>
        $('#tramites_escuela_retiro_materias').attr('class', 'active');
    </script>
@endsection
