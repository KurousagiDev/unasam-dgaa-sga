@extends('print.layout')
@section('title', 'Tutores - ' . $departamento->nombre . ', ' . $semestre)
@section('content')
    <div class="container">
        @include('layouts.tutoria.reportes._header')
        <div class="row">
            <div class="col-xs-8">
                <h1>Listado de tutores {{$semestre}}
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
                <h3>{{$departamento->nombre}}
                    <small>{{$departamento->facultad->nombre}}</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>Docentes</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th class="text-center">N°</th>
                        <th class="text-center">Código</th>
                        <th class="text-center">Apellidos y nombres</th>
                        <th class="text-center">Condición</th>
                        <th class="text-center">Tiene carga</th>
                        <th class="text-center">Tutorados</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($docentes as $key=>$docente)
                        <tr>
                            <td class="text-center">{{$key+1}}</td>
                            <td>{{$docente->codigo}}</td>
                            <td>{{$docente->nombre_completo}}</td>
                            <td class="text-center">{{$docente->condicion->nombre}}</td>
                            <td class="text-center">{{$docente->tiene_carga?'Sí':'No'}}</td>
                            <td class="text-right">{{$docente->tutorados or 0}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection