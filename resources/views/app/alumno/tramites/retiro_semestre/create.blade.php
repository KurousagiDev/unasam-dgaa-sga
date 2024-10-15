@extends('layouts.nifty3.app')
@section('pagetitle', 'Solicitar retiro de semestre')

@section('title')
    <h1 class="page-header text-overflow">Solicitar retiro de semestre</h1>
@endsection
@section('breadcrumb')
    <li class="active">{{ $alumno->NombreCompleto }}</li>
@endsection

@section('content')
    <form action="{{ route('tramites.alumnos.retiro_semestre.store', $alumno->getId()) }}" method="POST">
        {{ csrf_field() }}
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
            </div>
            <div class="col-xs-12 col-sm-12 col-md-4">
                <div class="card card-bordered-primary">
                    <div class="card-header">
                        <h3 class="card-title">Acciones</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xs-12">
                                <h4 class="text-thin">Solicitará el retiro de todos los cursos del semestre {{ $semestre }}. Debe ingresar una justificación del motivo por el que solicita el
                                    retiro del semestre.</h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12">
                                <textarea name="justificacion" id="justificacion" cols="30" rows="10" class="form-control" required></textarea>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-xs-12 text-center">
                                <button type="submit" class="btn btn-primary">Solicitar retiro</button>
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
