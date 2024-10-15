@extends('layouts.nifty3.app')
@section('pagetitle', 'Retiros de materias solicitadas')
@section('title')
    <h1 class="page-title mb-0 mt-2">Retiros de materias solicitadas</h1>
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
                    <h3 class="card-title">Mis solicitudes</h3>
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
                                <th class="text-center">Retiros solicitados</th>
                                <th class="text-center">Retiros revisados</th>
                                <th class="text-center">Retiros ejecutados</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($alumnos as $alumno)
                                <tr>
                                    <td class="text-center">{{ $alumno->codigo }}</td>
                                    <td>{{ $alumno->nombre_completo }}</td>
                                    <td class="text-center">{{ $alumno->retiros_solicitados }}</td>
                                    <td class="text-center">{{ $alumno->retiros_revisados }}</td>
                                    <td class="text-center">{{ $alumno->retiros_ejecutados }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('tramites.alumnos.retiro_materias.edit', [$alumno->codigo, $semestre]) }}" class="btn btn-primary btn-labeled">
                                            <i class="btn-label pli-letter-sent"></i> Ver detalles
                                        </a>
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
