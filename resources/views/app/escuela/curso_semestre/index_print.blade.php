@extends('print.layout')

{{--Titulo--}}
@section('title','Requerimientos de materias - ' . $escuela->nombre . ' - ' . $semestre)

{{--Contenido--}}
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
                <h2>{{$escuela->nombre}}</h2>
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
                <h3>Requerimientos de materias
                    <small>{{$semestre}}</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <table id="tabla_cruces" style="font-size: 12px; width: 100%"
                   class="table table-condensed table-bordered">
                <thead>
                <tr>
                    <th width="3%">N°</th>
                    <th>Código</th>
                    <th width="3%">Cur.</th>
                    <th>Curso</th>
                    <th width="3%">Ciclo</th>
                    <th width="3%">Tipo</th>
                    <th width="3%">Cred</th>
                    <th width="3%">HT</th>
                    <th width="3%">HP</th>
                    <th>Departamento <br> Académico</th>
                    {{--}} <th>Matri.</th>--}}
                    <th>Matriculados</th>
                    <th>Solicitar</th>
                </tr>
                </thead>
                <tbody>
                @foreach($cursos as $key=>$curso)
                    <tr>
                        <td>
                            {{$key+1}}
                        </td>
                        <td>{{ $curso->codigo}}</td>
                        <td>{{ $curso->curricula}}</td>
                        <td>
                            {{ $curso->curso}}
                        </td>
                        <td class="text-center">{{ $curso->ciclo}}</td>
                        <td class="text-center">{{ $curso->tipo_curso}}</td>
                        <td class="text-center">{{ $curso->creditos}}</td>
                        <td class="text-center">{{ $curso->horas_teoria}}</td>
                        <td class="text-center">{{ $curso->horas_practica}}{{ $curso->horas_reales==$curso->horas_practica?'':('('.$curso->horas_reales.')') }}</td>
                        <td>{{ $curso->departamento}}</td>
                        <td class="text-center">{{ $curso->alumnos}}</td>
                        <td>
                            @if($curso->solicitado)
                                <div class="label label-success">
                                    <i class="fa fa-check"></i> Solicitado
                                </div>
                            @else
                                <div class="label label-danger">
                                    <i class="fa fa-remove"></i> No solicitado
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection