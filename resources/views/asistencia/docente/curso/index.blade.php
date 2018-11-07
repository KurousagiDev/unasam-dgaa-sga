@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Registro de asistencia de estudiantes</small>
    </h1>
@endsection
@section('content')
    <div class="row" id="app">
        @foreach($cursos->whereInLoose('tipo',['P','N']) as $curso)
            <div class="col-sm-4 col-md-4">

                <div class="panel pos-rel  panel-bordered-primary">
                    {{--}}
                    <div class="widget-control text-right">
                        <a href="#" class="add-tooltip btn btn-trans" data-original-title="Favorite"><span
                                    class="favorite-color"><i class="psi-star icon-lg"></i></span></a>
                        <div class="btn-group dropdown">
                            <a href="#" class="dropdown-toggle btn btn-trans" data-toggle="dropdown"
                               aria-expanded="false"><i class="psi-dot-vertical icon-lg"></i></a>
                            <ul class="dropdown-menu dropdown-menu-right" style="">
                                <li><a href="#"><i class="icon-lg icon-fw psi-pen-5"></i> Edit</a></li>
                                <li><a href="#"><i class="icon-lg icon-fw pli-recycling"></i> Remove</a></li>
                                <li class="divider"></li>
                                <li><a href="#"><i class="icon-lg icon-fw pli-mail"></i> Send a Message</a></li>
                                <li><a href="#"><i class="icon-lg icon-fw pli-calendar-4"></i> View Details</a>
                                </li>
                                <li><a href="#"><i class="icon-lg icon-fw pli-lock-user"></i> Lock</a></li>
                            </ul>
                        </div>
                    </div>
                    --}}
                    <div class="pad-all">
                        <div class="media pad-ver">
                            <div class="media-left">
                                <a href="#" class="box-inline">
                                    <div class="icon-wrap icon-wrap-xs icon-circle {{$curso->tipo_sesion=='P'?'bg-success':'bg-danger'}}">
                                        <span class="text-2x">&nbsp;{{$curso->tipo_sesion}}&nbsp;</span>
                                    </div>
                                </a>
                            </div>
                            <div class="media-body pad-top">
                                <a href="#" class="box-inline">
                                    <span class="text-lg text-semibold text-main">{{$curso->nombre_curso}}</span>
                                    <p class="text-sm">{{$curso->nombre_escuela}}</p>
                                </a>
                            </div>
                        </div>
                        <p class="pad-btm bord-bt text-sm">Código: {{$curso->curso_id}}<br> Seccion: {{$curso->seccion}}
                        </p>
                        <div class="text-center pad-to">
                            <div class="btn-group">
                                @if($curso->estado=='pendiente' || $curso->estado=='COMPLETADO')
                                <a href="{{route('asistencia.trabajador.clase.edit', [$docente->Trabajador, $curso->curso_programado_id,
                                 'curso_programado_type'=>$curso->curso_programado_type,'clase_id'=>$curso->id,'tipo'=>$curso->tipo])}}"
                                   class="btn btn-sm btn-default btn-hover-primary">
                                    <i class="pli-consulting icon-lg icon-fw"></i>Registrar asistencia</a>
                                    @else
                                <div class="alert-danger" style="border-radius: 5px">
                                    {{utf8_decode($curso->estado)}}
                                </div>
                                    @endif
                            </div>
                        </div>
                    </div>
                </div>
                <!---------------------------------->


            </div>
        @endforeach
    </div>
@endsection