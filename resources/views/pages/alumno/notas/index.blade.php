@extends('layout.principal')
@section('pagetitle', 'Boletas de notas - ' . $alumno->NombreCompleto)

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">
        {{$alumno->NombreCompleto}}
    </h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')

    <div class="row">
        <div class="panel panel-bordered-primary">
            <div class="panel-heading">
                <h2 class="panel-title">Boletas de notas por semestre</h2>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-bordered table-hover table-condensed">
                            <thead class="bg-gray-dark">
                            <tr>
                                <th>Semestre</th>
                                <th>Cursos</th>
                                <th>Control</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($semestres as $semestre)
                                <tr>
                                    <td>{{$semestre}}</td>
                                    <td>{{$alumno->rendimientosSinCurricula($semestre)->count()}}</td>
                                    <td>
                                        <a class="btn btn-labeled btn-xs btn-default btn-hover-mint fa fa-file-o"
                                           href="{{route('alumno.nota.show', [$alumno, $semestre])}}" target="_blank">
                                            Ver boleta
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')

@endsection
@section('js')

@endsection