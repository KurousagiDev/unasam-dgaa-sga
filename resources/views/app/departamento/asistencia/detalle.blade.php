@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Detalle del Uso del sistema de Registro de Asistencia')
{{--Contenido--}}

@section('content')

    <div class="col-md-12">
        <div class="panel panel-bordered-primary" id="panel_docentes">
            <div class="panel-heading">
                <h3 class="panel-title text-center">Detalle del registro de asistencia</h3>
            </div>
            <a class="list-group-item">
                <i class="pli-students icon-lg icon-fw"></i>
                <span class="pull-right text-bold"></span>
                Docente : {{$trabajador->NombreCompleto}}
            </a>
            <!--Bordered Accordion-->
            <!--===================================================-->

            <div class="panel-group accordion" id="demo-acc-info-outline">
                @foreach($cursos as $key=>$curso)
                    <div class="panel panel-bordered panel-info">
                        <!--Accordion title-->
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <a data-parent="#demo-acc-info-outline" data-toggle="collapse"
                                   href="#demo-acd-info-outline-{{$key}}" aria-expanded="true" class="">
                                    {{$curso->first()->curso_programado->datoscurso->Nombre}}
                                    - {{$curso->first()->curso_programado->escuela->nombre}}
                                    <i class="ti-arrow-circle-down"></i>
                                </a>
                            </h4>
                        </div>

                        <!--Accordion content-->
                        <div class="panel-collapse collapse" id="demo-acd-info-outline-{{$key}}" aria-expanded="true"
                             style="">
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table class="table table-condensed table-hover" style="font-size: 10px"
                                               id="tab">
                                            <thead>
                                            <tr>
                                                <th class="text-center" width="1%">Semana</th>
                                                <th class="text-center" width="1%">Sesión</th>
                                                <th class="text-center" width="1%">Tipo de Sesión</th>
                                                <th class="text-center" width="12%">Curso</th>
                                                <th class="text-center" width="3%">Horario</th>
                                                <th class="text-center" width="2%">Matriculados</th>
                                                <th class="text-center" width="2%">Ausentes</th>
                                                <th class="text-center" width="10%">Tema</th>
                                                <th class="text-center" width="5%">Fecha de registro</th>
                                            </tr>
                                            </thead>
                                            <tbody>

                                            @foreach($curso as $sesion)
                                                @foreach($sesion->clases as $clase)
                                                    @unless(
                                                        Carbon::parse($clase->fecha_inicio)->isFuture()
                                                        )
                                                        <tr>
                                                            <td class="text-center">{{$clase->numero_semana}}</td>
                                                            <td class="text-center">{{$sesion->numero_sesion}}</td>
                                                            <td class="text-center">{{$sesion->tipo_sesion}}</td>
                                                            <td>{{$sesion->curso_programado->datoscurso->Nombre}}
                                                                - {{$sesion->curso_programado->escuela->nombre}}</td>
                                                            <td class="text-center">{{Carbon::parse($clase->fecha_inicio)->format('H:i')}}
                                                                -{{Carbon::parse($clase->fecha_fin)->format('H:i')}}</td>
                                                            <td class="text-center">{{($sesion->curso_programado->matriculados($sesion->curso_programado,$semestre)->count())}}</td>
                                                            <td class="text-center">{{count($clase->inasistencias)}}</td>
                                                            <td>{{$clase->tema?$clase->tema:'No ingresó tema'}}</td>
                                                            <td class="text-center">{{$clase->fecha_ingreso}}</td>
                                                        </tr>
                                                    @endunless
                                                @endforeach
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                @endforeach

            </div>
            <!--===================================================-->
            <!--End Bordered Accordion-->
        </div>
    </div>
@endsection