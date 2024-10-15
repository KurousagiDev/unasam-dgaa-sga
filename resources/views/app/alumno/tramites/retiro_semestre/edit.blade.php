@extends('layouts.nifty3.app')
@section('pagetitle', 'Solicitar retiro de semestre')

@section('title')
    <h1 class="page-header text-overflow">Solicitud de retiro de semestre {{ $solicitud->semestre->Semestre }}</h1>
@endsection
@section('breadcrumb')
    <li class="active">{{ $solicitud->alumno->NombreCompleto }}</li>
@endsection

@section('content')
    <form action="{{ route('tramites.escuelas.retiro_semestre.update', [$solicitud]) }}" method="POST">
        {{ method_field('PATCH') }}
        {{ csrf_field() }}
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
                        <hr>
                        <div class="row">
                            <div class="col-xs-12">
                                @if ($solicitud->revisado)
                                    @if ($solicitud->ejecutado)
                                        <div class="alert alert-success">
                                            Solicitud ha sido aprobada
                                        </div>
                                    @else
                                        <div class="alert alert-danger">
                                            Solicitud ha sido denegada
                                        </div>
                                    @endif
                                @else
                                    <div class="alert alert-warning">
                                        Solicitud pendiente de revisión
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col -xs-12">
                                @if ($solicitud->revisado)
                                    @if ($solicitud->ejecutado)
                                        {{ $solicitud->observacion }}
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-4">
                <div class="card card-bordered-primary">
                    <div class="card-heading">
                        <h3 class="card-title">Justificación presentada:</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xs-12">
                                <h5 class="text-thin">{{ $solicitud->justificacion }}</h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-heading">
                        <h3 class="card-title">Observación</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xs-12">
                                <textarea name="observacion" id="observacion" cols="30" rows="10" class="form-control" required></textarea>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-xs-12 text-center">
                                <button type="submit" class="btn btn-primary btn-labeled" name="ejecutado" value="1">
                                    <i class="btn-label fa fa-check"></i> Aprobar retiro
                                </button>
                                <button type="submit" class="btn btn-bordered-danger btn-labeled" name="ejecutado" value="0">
                                    <i class="btn-label fa fa-remove"></i> Denegar retiro
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
@section('js')
    <script>
        $('#tramites_alumno_retiro_semestre').attr('class', 'active');
    </script>
@endsection
