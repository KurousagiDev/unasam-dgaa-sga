@extends('print.layout')

@section('title', 'Lista de Matriculadps - ' . $curso_programado->datoscurso->Nombre)

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-10">
                <h2>{{$escuela->nombre}}
                    <small>Escuela: {{$escuela->nombre}}</small>
                </h2>
            </div>
            <div class="col-xs-2 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>Semestre
                    <small>{{$semestre->Semestre}}</small>
                </h3>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-6">
                <h4>Seccion: {{$curso_progrmado->Seccion}}</h4>
            </div>
            @if($tipo=='P')
                <div class="col-xs-6">
                    <h4>Grupo: {{$curso_progrmado->Grupo}}</h4>
                </div>
            @endif
        </div>
        <div class="row" style="page-break-after: always">
            <div class="col-md-12">
                <table class="table table-bordered table-hover table-condensed" id="docentes_table"
                       style="width: 100%">
                    <thead class="bg-gray-dark">
                    <tr>
                        <th>N°</th>
                        <th>Código</th>
                        <th>Alumno</th>
                        <th>Vez</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($alumnos as $key=>$alumno)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>{{$alumno->Alumno}}</td>
                            <td>{{utf8_encode($alumno->NombreCompleto)}}</td>
                            <td>{{$alumno->Vez}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
@section('css')
    <style>
        td {
            border-color: #7f7f7f !important;
        }
    </style>
@endsection