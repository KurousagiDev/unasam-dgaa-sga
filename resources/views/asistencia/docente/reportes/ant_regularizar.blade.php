@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Reportes QQQde asistencia</small>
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
                                    <div class="icon-wrap icon-wrap-sm icon-circle {{$curso->curso_programado_type=='App\CursoProgramado'?'bg-primary':'bg-danger'}}">
                                        <i class="ti-agenda"></i>
                                    </div>
                                </a>
                            </div>
                            <div class="media-body pad-top">
                                <a href="#" class="box-inline">
                                    <span class="text-lg text-semibold text-main">{{$curso->nombre}}</span>
                                    <p class="text-sm">{{$curso->nombre_escuela}}</p>
                                </a>
                            </div>
                        </div>
                        <p class="pad-btm bord-bt text-sm">Código: {{$curso->curso}},
                            Tipo: {{$curso->curso_programado_type?'Teoría':'Práctica'}}<br> Seccion: {{$curso->seccion}}
                        </p>
                        <div class="text-center pad-to">
                            <div class="row">
                                <div class="btn-group">
                                    <a href="{{route('asistencia.curso.s02.regularizar', [$curso->curso_programado_id,'tipo'=>$curso->curso_programado_type])}}"
                                       class="btn btn-sm btn-default btn-hover-mint">
                                        <i class="ti-pencil-alt icon-lg icon-fw"></i>Regularizar asistencia</a>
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