@extends('layout.principal')
@section('content')
    <div class="panel panel-bordered-primary">
        <div class="panel-heading">
            <h3 class="panel-title">Formato de regularización de asistencia a clases</h3>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table class="table table-bordered table-condensed" style="font-size: 11px">
                    <thead>
                    <tr>
                        <th colspan="1" rowspan="3" class="text-center" width="15%">
                            <img src="/images/unasam-logo-bw.png" style="height: 90px">
                        </th>
                        <th class="text-center" colspan="6">FORMATO DE CONTROL DE ASISTENCIA A CLASES</th>
                    </tr>
                    <tr>
                        <th style="text-align: right;" colspan="3">FACULTAD:</th>
                        <th colspan="3">{{$curso->escuela->facultad->nombre}}</th>
                    </tr>
                    <tr>
                        <th style="text-align: right;" colspan="3" width="45%">DEPARTAMENTO ACADÉMICO:</th>
                        <th colspan="3">{{$curso->datoscurso->departamento->nombre}}</th>
                    </tr>
                    <tr>
                        <th class="bg-gray-dark">SEMESTRE</th>
                        <td class="bg-gray-dark" width="10%">{{$curso->Semestre}}</td>
                        <td colspan="5"></td>
                    </tr>
                    <tr>
                        <th>Docente</th>
                        <td colspan="6">{{utf8_encode($trabajador->NombreCompleto)}}</td>
                    </tr>
                    <tr>
                        <th>Asignatura</th>
                        <td colspan="4" width="60%">{{utf8_encode($curso->datoscurso->Nombre)}}</td>
                        <th>Créditos</th>
                        <td>{{utf8_encode($curso->datoscurso->NumeroCreditos)}}</td>
                    </tr>
                    <tr>
                        <th>Escuela</th>
                        <td colspan="4" width="60%">{{strtoupper($curso->escuela->nombre)}}</td>
                        <th>Grupo</th>
                        <td>{{$curso->Seccion}} {{$curso->Grupo}}</td>
                    </tr>
                    <tr>
                        <th>Facultad</th>
                        <td colspan="4" width="60%">{{$curso->escuela->facultad->nombre}}</td>
                        <th width="15%">Matriculados</th>
                        <td width="15%">{{$curso->Matriculado}}</td>
                    </tr>
                    </thead>
                </table>
                <div class="row">
                    <div class="col-md-12">
                        <h4>Programación de clases</h4>
                    </div>
                </div>
                @if($clases)
                    <div class="row">
                        <div class="col-md-8">
                            <table class="table table-bordered table-condensed" style="font-size: 11px">
                                <thead>
                                <tr>
                                    <th class="text-center" width="15%">Semana</th>
                                    @foreach($clases->first() as $numero_sesion=>$clase)
                                        @if($clase->curso_programado->Grupo==null)
                                            <th class="text-center">Sesión {{$clase->sesion}}
                                                | Teoría <a href="#"
                                                            class="add-tooltip fa fa-info-circle fa-lg unselectable"
                                                            data-html="true"
                                                            data-title="<h4>Hora de clase</h4><p style='width:150px'> {{Carbon::parse($clase->fecha_inicio)->formatLocalized('%A')}}
                                                            {{Carbon::parse($clase->fecha_inicio)->format('H:i a')}}-{{Carbon::parse($clase->fecha_fin)->format('H:i a')}} </p>"
                                                            data-original-title="" title=""></a></th>
                                        @else
                                            <th class="text-center">Sesión {{$clase->sesion}}
                                                |Practica|Grupo {{$clase->curso_programado->Grupo}}
                                                <a href="#" class="add-tooltip fa fa-info-circle fa-lg unselectable"
                                                   data-html="true"
                                                   data-title="<h4>Hora de clase</h4><p style='width:150px'> <?php setLocale(LC_TIME, 'es_ES.utf8'); Carbon::setLocale('es_ES.utf8'); echo Carbon::parse($clase->fecha_inicio)->formatLocalized('%A');?>
                                                   {{Carbon::parse($clase->fecha_inicio)->format('H:i a')}}-{{Carbon::parse($clase->fecha_fin)->format('H:i a')}} </p>"
                                                   data-original-title="" title=""></a></th>

                                        @endif
                                    @endforeach
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($clases as $numero_semana=>$semanas)
                                    <tr>
                                        <td class="text-center">
                                            {{$numero_semana}}
                                        </td>
                                        @foreach($semanas as $clase)

                                            <td class="text-center">
                                             {{--   @if(user()->administrador())--}}
                                                    @unless(Carbon::parse($clase->fecha_inicio)->isFuture())
                                                        @if($clase->estado != 'pendiente')
                                                            <a href="{{route('asistencia.trabajador.clase.regularizar', [$trabajador->Trabajador, $clase->curso_programado->getId(),
                                 'curso_programado_type'=>get_class($clase->curso_programado),'clase_id'=>$clase->id,'tipo'=>$clase->curso_programado->tipo?:'N'])}}"
                                                               class="btn btn-mint btn-rounded btn-xs" target="_blank">
                                                                Asistencia regularizada
                                                            </a>
                                                            @if($curso->escuela->id=='18' || $curso->escuela->id=='24' || $curso->escuela->id=='27' || $curso->escuela->id=='26' || $curso->escuela->id=='29'
                                                            || $curso->escuela->id=='21'|| $curso->escuela->id=='34'|| $curso->escuela->id=='19' || $curso->escuela->id=='28')
                                                                <a href="{{route('asistencia.curso.s02_padre', [$trabajador->Trabajador,'clase_id'=>$clase->id,
                                 'curso_programado_type'=>get_class($clase->curso_programado),'curso_programado_id'=>$clase->curso_programado->getId(),'tipo'=>$clase->curso_programado->tipo?:'N'])}}"
                                                                   class="btn btn-xs btn-default btn-hover-primary">
                                                                    <i class="ti-printer icon-lg"></i></a>
                                                            @endif
                                                        @else
                                                            <a href="{{route('asistencia.trabajador.clase.regularizar', [$trabajador->Trabajador, $clase->curso_programado->getId(),
                                 'curso_programado_type'=>get_class($clase->curso_programado),'clase_id'=>$clase->id,'tipo'=>$clase->curso_programado->tipo?:'N'])}}"
                                                               class="btn btn-danger btn-rounded btn-xs"
                                                               target="_blank">
                                                                Regularización pendiente
                                                            </a>
                                                        @endif
                                                    @endunless
                                               {{-- @else
                                                    @if(
                                               Carbon::parse($clase->fecha_fin)< Carbon::now() && Carbon::now() < Carbon::parse($clase->fecha_fin)->addHour('24')
                                                )
                                                        @if($clase->estado != 'pendiente')
                                                            <a href="{{route('asistencia.trabajador.clase.regularizar', [$trabajador->Trabajador, $clase->curso_programado->getId(),
                                 'curso_programado_type'=>get_class($clase->curso_programado),'clase_id'=>$clase->id,'tipo'=>$clase->curso_programado->tipo?:'N'])}}"
                                                               class="btn btn-mint btn-rounded btn-xs" target="_blank">
                                                                Asistencia regularizada
                                                            </a>
                                                            @if($curso->escuela->id=='18' || $curso->escuela->id=='24' || $curso->escuela->id=='27' || $curso->escuela->id=='26' || $curso->escuela->id=='29'
                                                            || $curso->escuela->id=='21'|| $curso->escuela->id=='34'|| $curso->escuela->id=='19' || $curso->escuela->id=='28')
                                                                <a href="{{route('asistencia.curso.s02_padre', [$trabajador->Trabajador,'clase_id'=>$clase->id,
                                 'curso_programado_type'=>get_class($clase->curso_programado),'curso_programado_id'=>$clase->curso_programado->getId(),'tipo'=>$clase->curso_programado->tipo?:'N'])}}"
                                                                   class="btn btn-xs btn-default btn-hover-primary">
                                                                    <i class="ti-printer icon-lg"></i></a>
                                                            @endif
                                                        @else
                                                            <a href="{{route('asistencia.trabajador.clase.regularizar', [$trabajador->Trabajador, $clase->curso_programado->getId(),
                                 'curso_programado_type'=>get_class($clase->curso_programado),'clase_id'=>$clase->id,'tipo'=>$clase->curso_programado->tipo?:'N'])}}"
                                                               class="btn btn-danger btn-rounded btn-xs"
                                                               target="_blank">
                                                                Regularización pendiente
                                                            </a>
                                                        @endif
                                                    @endif
                                                @endif--}}

                                            </td>

                                        @endforeach
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection