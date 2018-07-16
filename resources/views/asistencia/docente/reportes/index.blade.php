@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Reportes de asistencia</small>
    </h1>
@endsection
@section('content')
    <div class="row" id="app">
        @foreach($cursos as $curso)
            <div class="col-sm-4 col-md-4">
                <div class="panel pos-rel panel-bordered-primary">
                    <div class="pad-all">
                        <div class="media pad-ver">
                            <div class="media-left">
                                <a href="#" class="box-inline">
                                    <div class="icon-wrap icon-wrap-sm icon-circle {{$curso->CursoProgramado?'bg-primary':'bg-danger'}}">
                                        <i class="ti-agenda"></i>
                                    </div>
                                </a>
                            </div>
                            <div class="media-body pad-top">
                                <a href="#" class="box-inline">
                                    <span class="text-lg text-semibold text-main">{{$curso->Nombre}}</span>
                                    <p class="text-sm">{{$curso->Escuela}}</p>
                                </a>
                            </div>
                        </div>
                        <p class="pad-btm bord-bt text-sm">Código: {{$curso->Curso}},
                            Tipo: {{$curso->CursoProgramado?'Teoría':'Práctica'}}<br> Seccion: {{$curso->Seccion}}
                        </p>
                        <div class="text-center pad-to">
                            <div class="row">
                                <div class="btn-group">
                                    <a href="{{route('asistencia.curso.s01.index', [$curso->CursoProgramado?:$curso->CursoProgramadoGrupo, 'tipo' => $curso->CursoProgramado?'T':'P'])}}"
                                       class="btn btn-sm btn-default btn-hover-primary">
                                        <i class="pli-consulting icon-lg icon-fw"></i>Formato S01</a>
                                    <a href="{{route('asistencia.curso.s02.index', [$curso->CursoProgramado?:$curso->CursoProgramadoGrupo, 'tipo' => $curso->CursoProgramado?'T':'P'])}}"
                                       class="btn btn-sm btn-default btn-hover-primary">
                                        <i class="pli-consulting icon-lg icon-fw"></i>Formato S02</a>
                                    <a href="{{route('asistencia.curso.s03.index', [$curso->CursoProgramado?:$curso->CursoProgramadoGrupo, 'tipo' => $curso->CursoProgramado?'T':'P'])}}"
                                       class="btn btn-sm btn-default btn-hover-primary">
                                        <i class="pli-consulting icon-lg icon-fw"></i>Formato S03</a>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="btn-group">
                                    <a href="{{route('asistencia.curso.reprogramacion.index', [$curso->CursoProgramado?:$curso->CursoProgramadoGrupo, 'tipo' => $curso->CursoProgramado?'T':'P'])}}"
                                       class="btn btn-sm btn-default btn-hover-info">
                                        <i class="pli-pen-4 icon-lg icon-fw"></i>Reprogramación</a>
                                    <a href="{{route('asistencia.curso.s02.index', [$curso->CursoProgramado?:$curso->CursoProgramadoGrupo, 'tipo' => $curso->CursoProgramado?'T':'P', 'asist' => true])}}"
                                       class="btn btn-sm btn-default btn-hover-primary">
                                        <i class="pli-consulting icon-lg icon-fw"></i>Registro de asistencias</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!---------------------------------->


            </div>
        @endforeach
    </div>
@endsection