@extends('layouts.nifty3.app')
@section('pagetitle', 'Solicitar retiro de materias')

@section('title')
    <h1 class="page-header text-overflow">Solicitud de retiro de materias</h1>
@endsection
@section('breadcrumb')
    <li class="active">{{ $alumno->NombreCompleto }}</li>
@endsection

@section('content')
    <form action="{{ route('tramites.alumnos.retiro_materias.update', [$alumno->getId(), $semestre]) }}" method="POST">
        {{ csrf_field() }}
        {{method_field('PATCH')}}
        <div class="row">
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
                                    <th>Observacion</th>
                                    <th>Ejecutar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($matriculas as $matricula)
                                    <tr>
                                        <td>{{ $matricula->codigo }}</td>
                                        <td>{{ $matricula->curso }}</td>
                                        <td class="text-center">{{ $matricula->vez_matriculada }}</td>
                                        <td>
                                            <input type="text" class="form-control" name="retirables[{{ $matricula->id }}][observacion]">
                                        </td>
                                        <td class="text-center">
                                            <input id="checkbox{{ $matricula->id }}" name="retirables[{{ $matricula->id }}][id]" value="{{ $matricula->id }}" class="magic-checkbox" type="checkbox">
                                            <label for="checkbox{{ $matricula->id }}"></label>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-4">
                <div class="card card-bordered-primary">
                    <div class="card-heading">
                        <h3 class="card-title">Acciones</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xs-12">
                                <h4 class="text-thin">
                                    Seleccione todas las solicitudes que desea aprobar, luego presione el botón "Ejecutar" para procesar sus selecciones. 
                                    <br>
                                    Puede ingresar una observación al lado de cada solicitud en caso lo desee.
                                 </h5>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-xs-12 text-center">
                                <button type="submit" class="btn btn-primary">Procesar retiros</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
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
        $('#tramites_alumno_retiro_materias').attr('class', 'active');
    </script>
@endsection
