@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">S04: Registro del monitoreo al docente</h1>
    <p class="text-light">Avance académico y asistencia a clases. {{$semestre}}</p>
@endsection
{{--Contenido--}}
@section('content')
    @foreach($cursos->chunk(3) as $grupo)
        <div class="row">
            @foreach($grupo as $curso)
                <div class="col-md-4 col-xs-12 col-sm-6">
                    <div class="panel panel-bordered-primary">
                        <div class="panel-heading">
                            @if($curso->supervisado)
                                <div class="panel-control">
                                    <span class="label label-success"><i class="fa fa-check"></i> Supervisado</span>
                                </div>
                            @endif
                            <h3 class="panel-title">{{$curso->escuela->nombre}}</h3>
                        </div>
                        <div class="panel-body" data-match-height="paneles">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>{{$curso->nombre}}<br>
                                        <small>{{$curso->codigo}}</small>
                                    </h4>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <h5>{{$curso->docente->nombre_completo}}</h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 col-xs-4 text-center">
                                    <div class="label label-info">
                                        {{$curso->fecha_inicio}} - {{$curso->fecha_fin}}
                                    </div>
                                </div>
                                <div class="col-md-4 col-xs-4 text-center">
                                    <div class="label label-success">
                                        {{--}} Sección: {{$curso->seccion}}, Grupo: {{$curso->grupo}}--}}
                                        {{$curso->ambiente}}
                                    </div>
                                </div>
                                <div class="col-md-4 col-xs-4 text-center">
                                    <div class="label label-danger">
                                        {{$curso->tipo_sesion=='T'?'Teoría':'Práctica'}}
                                        {{--=='T'?'Teoría':'Práctica'--}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="panel-footer">
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <a href="{{route('supervision.departamento.s04.edit', [$departamento, $curso->id])}}"
                                       class="btn btn-default btn-labeled">
                                        <i class="btn-label pli-calendar-4"></i>Registrar supervisión</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach

@endsection

@section('containerclass','aside-bright  aside-in')
@section('aside')
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{user()->departamentos()->count()}}</span>Departamentos
    </p>
    <!--Family-->
    <div class="list-group bg-trans">
        @foreach(user()->departamentos as $esc)
            <a href="{{route('supervision.departamento.s04.create', $esc)}}" class="list-group-item">
                <div class="media-left pos-rel">
                    <img class="img-circle img-xs" src="{{asset('images/square.png')}}" alt="{{$esc->nombre}}">
                </div>
                <div class="media-body">
                    <p class="mar-no">{{$esc->nombre}}</p>
                    <small class="text-muted">{{$esc->facultad->nombre}}</small>
                </div>
            </a>
        @endforeach
    </div>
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
