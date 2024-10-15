@extends('layouts.nifty3.app')
@section('pagetitle', 'Solicitar retiro de materias')

@section('title')
    <h1 class="page-header text-overflow">Solicitar retiro de materias</h1>
@endsection
@section('breadcrumb')
    <li class="active">{{ $alumno->NombreCompleto }}</li>
@endsection

@section('content')
<form action="{{route('tramites.alumnos.retiro_materias.store', $alumno->getId())}}" method="POST">
    {{ csrf_field() }}
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-8">
            <div class="card card-bordered-primary">
                <div class="card-header">
                    <h3 class="card-title">Mis cursos</h3>
                </div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-{{session('alert')}} mt-3" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <table class="table table-condensed">
                        <thead>
                            <tr>
                                <th class="text-center">Sel.</th>
                                <th>Código</th>
                                <th>Curso</th>
                                <th>Vez matriculada</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($matriculas as $matricula)
                                <tr>
                                    <td class="text-center">
                                            <input id="checkbox{{ $matricula->id }}" name="retirables[]" value="{{ $matricula->id }}" class="magic-checkbox" type="checkbox">
                                            <label for="checkbox{{ $matricula->id }}"></label>
                                       
                                    </td>
                                    <td>{{ $matricula->codigo }}</td>
                                    <td>{{ $matricula->curso }}</td>
                                    <td>{{ $matricula->vez_matriculada }}</td>
                                    <td>
                                        @if ($matricula->retirable)
                                            <div class="label label-success">Retirable</div>
                                        @else
                                            <div class="label label-danger">No se puede retirar</div>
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
                            <h4 class="text-thin">Seleccione hasta 3 cursos de los que desea retirarse y presione el botón "Solicitar retiro"</h5>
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
