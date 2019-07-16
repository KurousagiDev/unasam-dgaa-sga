@extends('print.layout')
@section('title', 'Tutorados - ' . $escuela->nombre . ', ' . $semestre)
@section('content')
    <div class="container">
        @include('layouts.tutoria.reportes._header')
        <div class="row">
            <div class="col-xs-8">
                <h1>Listado de tutorados {{$semestre}}
                </h1>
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
                    <small>{{$escuela->facultad->nombre}}</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>Alumnos</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed">
                    <thead>
                    <tr>
                        <th class="text-center">N°</th>
                        <th class="text-center">Código</th>
                        <th class="text-center">Apellidos y nombres</th>
                        <th class="text-center">Currícula</th>
                        <!--th class="text-center">Sexo</th>
                        <th class="text-center">Vez máxima</th-->
                        <th class="text-center">Cursos</th>
                        <th class="text-center">Créditos</th>
                        <th class="text-center">Tutor</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($alumnos as $key=>$alumno)
                        <tr>
                            <td class="text-center">{{$key+1}}</td>
                            <td>{{$alumno->codigo}}</td>
                            <td>{{$alumno->nombre_completo}}</td>
                            <td class="text-center">{{$alumno->curricula}}</td>
                            <!--td class="text-center">{{$alumno->sexo}}</td>
                            <td class="text-right">{{$alumno->vez_maxima}}</td-->
                            <td class="text-right">{{$alumno->cursos_matriculados}}</td>
                            <td class="text-right">{{$alumno->creditos_matriculados}}</td>
                            <td>{{$alumno->nombre_tutor}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection