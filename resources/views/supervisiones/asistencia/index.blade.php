@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Formato de supervisión de docentes</h1>
    <p class="text-light">Cumplimiento de asistencia a clases {{$semestre}}</p>
@endsection
{{--Contenido--}}
@section('content')
    @foreach($clases->chunk(3) as $grupo)
        <div class="row">
            @foreach($grupo as $clase)
                <div class="col-md-4 col-xs-12 col-sm-6">
                    <div class="panel panel-bordered-primary">
                        <div class="panel-heading">
                            @if($clase->supervisado)
                                <div class="panel-control">
                                    <span class="label label-success"><i class="fa fa-check"></i> Supervisado</span>
                                </div>
                            @endif
                            <h3 class="panel-title">{{$clase->escuela->nombre}}</h3>
                        </div>
                        <div class="panel-body" data-match-height="paneles">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>{{$clase->curso->nombre}}<br>
                                        <small>{{$clase->curso->codigo}}</small>
                                    </h4>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <h5>{{$clase->docente->nombre_completo}}</h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 col-xs-4 text-center">
                                    <div class="label label-info">
                                        {{$clase->hora->hora_inicio}} - {{$clase->hora->hora_fin}}
                                    </div>
                                </div>
                                <div class="col-md-4 col-xs-4 text-center">
                                    <div class="label label-success">
                                        {{--}} Sección: {{$clase->seccion}}, Grupo: {{$clase->grupo}}--}}
                                        {{$clase->ambiente}}
                                    </div>
                                </div>
                                <div class="col-md-4 col-xs-4 text-center">
                                    <div class="label label-danger">
                                        {{$clase->tipo_hora=='T'?'Teoría':'Práctica'}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="panel-footer">
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <a href="{{route('supervision.asistencia.create', ['clase' => $clase->id])}}"
                                       class="btn btn-default btn-labeled">
                                        <i class="btn-label pli-calendar-4"></i> Ir a supervisión</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach

@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        .breadcrumb {
            padding: 0;
            margin: 0;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/match-height.js')}}"></script>
@endsection
