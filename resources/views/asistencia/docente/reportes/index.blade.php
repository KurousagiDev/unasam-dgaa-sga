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
                            Tipo: {{$curso->curso_programado_type=='App\CursoProgramado'?'Teoría':'Práctica'}}<br> {{--Seccion: {{$curso->seccion}}--}}
                        </p>
                        <div class="text-center pad-to">
                            <div class="row">
                                <div class="btn-group">

                                    <a href="{{route('asistencia.curso.s01.index', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type])}}"
                                       class="btn btn-sm btn-default btn-hover-primary">
                                        <i class="pli-consulting icon-lg icon-fw"></i>Formato S01</a>

                                    <a href="{{route('asistencia.curso.s02.index', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type])}}"
                                       class="btn btn-sm btn-default btn-hover-primary">
                                        <i class="pli-consulting icon-lg icon-fw"></i>Formato S02</a>

                                        <a href="{{route('asistencia.curso.s03.ant_s03', ['curso'=>$curso->curso,'seccion'=>$curso->seccion,'curricula'=>$curso->Curricula,
                            'escuela'=>$curso->escuela_id,'semestre'=>$semestre,'tipo' => $curso->curso_programado_type,'trabajador'=>$docente,'tipo_integracion'=>$curso->tipo_integracion])}}"
                                           class="btn btn-sm btn-default btn-hover-primary">
                                            <i class="pli-consulting icon-lg icon-fw"></i>Formato S03</a>

                                </div>
                            </div>
                        </div>
                        <br>
                    @if(user()->administrador())
                        <div class="text-center pad-to">
                            <div class="row">
                                <div class="btn-group">
                                    @if($curso->tipo_integracion != 'H')
                                        <a href="{{route('asistencia.curso.s02.regularizar', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type])}}"
                                           class="btn btn-sm btn-default btn-hover-mint">
                                            <i class="pli-consulting icon-lg icon-fw"></i>Regularizar asistencia</a>
                                    @else
                                        <h5>No puede regularizar las asistencias de un curso hijo. Regularízelas en el curso padre</h5>
                                    @endif
                                </div>
                            </div>
                        </div>
@endif
                        {{--
                        <div class="text-center pad-to">
                            <div class="row">
                                <div class="btn-group">
                                  <div class="row">
                                <div class="btn-group">
                                    <a href="{{route('asistencia.curso.historial_asistencia.index', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type])}}"
                                       class="btn btn-sm btn-default btn-hover-primary">
                                        <i class="pli-notepad icon-lg icon-fw"></i>Historial de asistencias</a>
                                </div>
                            </div>
                                    <a href="{{route('asistencia.curso.s01.index', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type])}}"
                                       class="btn btn-sm btn-default btn-hover-primary">
                                        <i class="pli-consulting icon-lg icon-fw"></i>Formato S01</a>

                                    <a href="{{route('asistencia.curso.s03.index', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type])}}"
                                       class="btn btn-sm btn-default btn-hover-primary">
                                        <i class="pli-consulting icon-lg icon-fw"></i>Formato S03</a>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="btn-group">
                                    <a href="{{route('asistencia.curso.reprogramacion.index', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type])}}"
                                       class="btn btn-sm btn-default btn-hover-info">
                                        <i class="pli-pen-4 icon-lg icon-fw"></i>Reprogramación</a>
                                    <a href="{{route('asistencia.curso.s02.index', [$curso->curso_programado_id, 'tipo' => $curso->curso_programado_type])}}"
                                       class="btn btn-sm btn-default btn-hover-primary">
                                        <i class="pli-consulting icon-lg icon-fw"></i>Registro de asistencias</a>
                                </div>
                            </div>
                        </div>
                        --}}
                    </div>
                    <br>

                </div>
            </div>
        @endforeach
    </div>
@endsection