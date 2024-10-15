@extends('layouts.nifty3.app')
@section('pagetitle', 'Solicitar retiro de materias')

@section('title')
    <h1 class="page-header text-overflow">Solicitud de retiro de materias</h1>
@endsection
@section('breadcrumb')
    <li class="active">{{ $alumno->NombreCompleto }}</li>
@endsection

@section('content')
    <form action="{{ route('tramites.alumnos.retiro_materias.store', $alumno->getId()) }}" method="POST">
        {{ csrf_field() }}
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
                                    <th>Código</th>
                                    <th>Curso</th>
                                    <th>Vez matriculada</th>
                                    <th>Revisado</th>
                                    <th>Ejecutado</th>
                                    <th>Observación</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($matriculas as $matricula)
                                    <tr>
                                        <td>{{ $matricula->codigo }}</td>
                                        <td>{{ $matricula->curso }}</td>
                                        <td>{{ $matricula->vez_matriculada }}</td>
                                        <td>
                                            @if ($matricula->revisado)
                                                <div class="badge bg-success">Revisado</div>
                                            @else
                                                <div class="badge bg-warning">Pendiente</div>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($matricula->revisado)
                                                @if ($matricula->ejecutado)
                                                    <div class="badge bg-success">Ejecutado</div>
                                                @else
                                                    <div class="badge bg-danger">Denegado</div>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            {{$matricula->observacion}}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('js')
<script>
    $('#tramites_alumno_retiro_materias').attr('class', 'active');
</script>
@endsection