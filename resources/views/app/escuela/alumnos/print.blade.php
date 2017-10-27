@extends('print.layout')

@section('title', $tipo_texto . ' - ' . $escuela->nombre)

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
            <div class="col-xs-8">
                <h2>{{$tipo_texto}}
                    <small>{{$semestre}}</small>
                </h2>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>{{$escuela->nombre}}
                </h3>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-12">
                <h4 class="text-lead">Alumnos</h4>
            </div>
        </div>
        <div class="row">
            @if($tipo != 2)
                <table class="table table-condensed" id="tabla_alumnos">
                    <thead>
                    <tr>
                        <th width="3%">N°</th>
                        <th>Cur.</th>
                        <th width="3%">Ci.</th>
                        <th>Curso</th>
                        <th>Nombre</th>
                        <th width="3%">Sec.</th>
                        <th width="3%">Gr.</th>
                        <th>Docente</th>
                        <th width="3%">Mat.</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($alumnos as $key=>$alumno)
                        <tr>
                            <td>{{ $key + 1  }}</td>
                            <td>{{ $alumno->curricula }}</td>
                            <td>{{ $alumno->ciclo }}</td>
                            <td>
                                {{ $alumno->curso }}
                            </td>
                            <td>
                                {{ $alumno->nombre }}
                            </td>
                            <td>{{ $alumno->seccion }}</td>
                            <td>{{ $alumno->grupo }}</td>
                            <td>{{ $alumno->docente }}</td>
                            <td>{{ $alumno->matriculados }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @else
                <table class="table table-condensed" id="tabla_alumnos">
                    <thead>
                    <tr>
                        <th width="3%">N°</th>
                        <th>Código</th>
                        <th>Alumno</th>
                        <th>Cred</th>
                        <th>Cursos.</th>
                        <th>Aprob.</th>
                        <th>Promedio</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($alumnos as $key=>$alumno)
                        <tr>
                            <td>{{ $key + 1  }}</td>
                            <td>{{$alumno->alumno}}</td>
                            <td>{{$alumno->nombrecompleto}}</td>
                            <td>{{$alumno->totalcreditos}}</td>
                            <td>{{$alumno->total}}</td>
                            <td>{{$alumno->aprobados}}</td>
                            <td class="text-right">{{round($alumno->promedio, 2)}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>
        <div class="row">
            {{--}}<h3 class="text-bold text-danger">El costo por crédito puede variar dependiendo del número de alumnos matriculados a los cursos seleccionados.</h3>
     --}}   </div>
    </div>
@endsection
@section('css')
    <style>
        td, th, tr, thead {
            page-break-inside: avoid !important;
        }
    </style>
@endsection