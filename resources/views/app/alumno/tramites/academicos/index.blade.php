@extends('layouts.nifty3.app')
@section('pagetitle', 'Solicitudes de administración académica')

@section('title')
    <h1 class="page-header text-overflow">Solicitudes de administración académica</h1>
@endsection
@section('breadcrumb')
    <li class="active">{{ $alumno->NombreCompleto }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-2"></div>
        <div class="col-xs-12 col-sm-12 col-md-8">
            <div class="card card-bordered-primary">
                <div class="card-body">
                    <div class="row">
                        <div class="col-xs-12">
                            <a class="btn btn-primary btn-labeled" href="{{route('tramites.alumnos.academicos.create', $alumno->getId())}}">
                                <i class="btn-label fa fa-plus"></i> Registrar solicitud
                            </a>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-xs-12">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Semestre</th>
                                        <th>Tipo</th>
                                        <th>Motivo</th>
                                        <th>Revisado</th>
                                        <th>Aprobado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($alumno->solicitudes_academicas as $solicitud)
                                        <tr>
                                            <td>{{ $solicitud->semestre_id }}</td>
                                            <td>{{ $solicitud->tipo }}</td>
                                            <td>{{ $solicitud->motivo }}</td>
                                            <td class="text-center">
                                                @if ($solicitud->revisado)
                                                    <div class="label label-success">Sí</div>
                                                @else
                                                    <div class="label label-danger">No</div>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($solicitud->revisado)
                                                    @if ($solicitud->aprobado)
                                                        <div class="label label-success">Sí</div>
                                                    @else
                                                        <div class="label label-danger">No</div>
                                                    @endif
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('tramites.alumnos.academicos.show', [$solicitud->id]) }}" class="btn btn-primary btn-labeled" target="_blank">
                                                    <i class="btn-label pli-letter-sent"></i> Ver detalles
                                                </a>
                                                @if ($solicitud->revisado)
                                                    @if ($solicitud->aprobado)
                                                        <a href="{{ route('tramites.alumnos.academicos.show', [$solicitud->id]) }}" class="btn btn-info btn-labeled" target="_blank">
                                                            <i class="btn-label pli-printer"></i> Imprimir constancia
                                                        </a>
                                                    @endif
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
        $('#tramites_alumno_academicos').attr('class', 'active');
    </script>
@endsection
