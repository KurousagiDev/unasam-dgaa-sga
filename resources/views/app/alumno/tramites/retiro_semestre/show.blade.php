@extends('layouts.nifty3.app')
@section('pagetitle', 'Solicitar retiro de semestre')

@section('title')
    <h1 class="page-header text-overflow">Solicitud de retiro de semestre {{ $semestre->Semestre }}</h1>
@endsection
@section('breadcrumb')
    <li class="active">{{ $alumno->NombreCompleto }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-8">
            <div class="card card-bordered-primary">
                <div class="card-heading">
                    <h3 class="card-title">Mis cursos</h3>
                </div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-{{ session('alert') }} mt-3" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-xs-12">
                            <table class="table table-condensed">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Curso</th>
                                        <th class="text-center">Veces matriculadas</th>
                                        <th class="text-center">Veces que se retiró del curso</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($matriculas as $matricula)
                                        <tr>
                                            <td>{{ $matricula->codigo }}</td>
                                            <td>{{ $matricula->curso }}</td>
                                            <td class="text-center">{{ $matricula->vez_matriculada }}</td>
                                            <td class="text-center">
                                                @if ($matricula->retirable)
                                                    <div class="label label-success">{{ $matricula->veces_retiradas }}</div>
                                                @else
                                                    <div class="label label-danger">{{ $matricula->veces_retiradas }}</div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-xs-12">
                            @if ($solicitud->revisado)
                                @if ($solicitud->ejecutado)
                                    <div class="alert alert-success">
                                        Su solicitud ha sido aprobada
                                    </div>
                                @else
                                    <div class="alert alert-danger">
                                        Su solicitud ha sido denegada
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-warning">
                                    Su solicitud está pendiente de revisión
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12">
                            @if ($solicitud->revisado)
                                <h5>Observación</h5>
                                {{ $solicitud->observacion }}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#tramites_alumno_retiro_semestre').attr('class', 'active');
    </script>
@endsection
