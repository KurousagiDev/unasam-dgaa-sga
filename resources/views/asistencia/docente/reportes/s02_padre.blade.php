@extends('layout.principal')
@section('content')
    <div class="panel panel-bordered-primary">
        <div class="panel-heading">
            <div class="panel-control">
                <div class="input-group-wrap">
                    <div class="input-group text-right">
                        <span class="input-group-btn">
                            <a target="_blank"
                               href="{{route('asistencia.curso.s02_padre', [$trabajador->Trabajador,'clase_id'=>$clase->id,
                                 'curso_programado_type'=>get_class($clase->sesion->curso_programado),'curso_programado_id'=>$clase->sesion->curso_programado_id,'tipo'=>$clase->sesion->curso_programado->tipo?:'N', 'pdf' => true])}}"
                               class="btn btn-primary" type="button"><i class="fa fa-print"> </i> Imprimir</a>
                        </span>
                    </div>
                </div>
            </div>
            <h3 class="panel-title">Formato de supervisión S02</h3>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table class="table table-bordered" style="font-size: 11px">
                    <thead>
                    <tr>
                        <th colspan="2" rowspan="3" class="text-center">
                            <img src="/images/ESCUDO_OFICIAL_UNASAM.png" style="height: 90px">
                        </th>
                        <th class="text-center" colspan="6">FORMATO DE CONTROL DE ASISTENCIA A CLASES</th>
                    </tr>
                    <tr>
                        <th style="text-align: right;" colspan="3">FACULTAD:</th>
                        <th colspan="3">{{$curso->escuela->facultad->nombre}}</th>
                    </tr>
                    <tr>
                        <th style="text-align: right;" colspan="3">DEPARTAMENTO ACADÉMICO:</th>
                        <th colspan="3">{{$curso->datoscurso->departamento->nombre}}</th>
                    </tr>
                    <tr>
                        <th class="bg-gray-dark">SEMESTRE</th>
                        <td class="bg-gray-dark">{{$curso->Semestre}}</td>
                        <th></th>
                        <th>SEMANA LECTIVA N°</th>
                        <td colspan="2">{{$clase->numero_semana}}</td>
                        <th>SESION DE CLASE N°</th>
                        <td>{{$clase->sesion->numero_sesion}}</td>
                    </tr>
                    <tr>
                        <th>FECHA</th>
                        <td>{{Carbon::parse($clase->fecha_inicio)->format('d/m/Y')}}</td>
                        <th>DOCENTE</th>
                        <td colspan="5">{{utf8_encode($trabajador->NombreCompleto)}}</td>
                    </tr>
                    <tr>
                        <th>HORA</th>
                        <td>{{Carbon::parse($clase->fecha_inicio)->format('h:i A')}}
                            - {{Carbon::parse($clase->fecha_fin)->format('h:i A')}}</td>
                        <th>ASIGNATURA</th>
                        <td colspan="5">{{$curso->datoscurso->Nombre}}</td>
                    </tr>
                    <tr>
                        <th>AULA</th>
                        <td>{{$clase->ambiente}}</td>
                        <th>ESCUELA</th>
                        <td colspan="5">{{$curso->escuela->nombre}}</td>
                    </tr>
                    <tr>
                        <th>ASISTENTES</th>
                        <td>{{count($alumnos) - $alumnos->whereLoose('asistio', true)->count()}}</td>
                        <th>TEMA</th>
                        <td colspan="5">{{utf8_decode($clase->tema)}}</td>
                    </tr>
                    <tr class="bg-gray-dark">
                        <th class="text-center">N°</th>
                        <th class="text-center">Escuela</th>
                        <th colspan="4" class="text-center">Apellidos y Nombres</th>
                        <th class="text-center">Código</th>
                        <th class="text-center">Firma</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($alumnos as $key=>$alumno)
                        <tr>
                            <td class="text-center">{{$key+1}}</td>
                            <td class="text-left"
                                style="white-space: nowrap">{{$alumno->escuela->nombre}}</td>
                            <td colspan="4" class="text-left"
                                style="white-space: nowrap">{{$alumno->alumno->nombre}}</td>
                            <td class="text-center">{{$alumno->alumno->codigo}}</td>
                            <td class="text-center">{{$alumno->asistio?'AUSENTE':'PRESENTE'}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot ng-repeat="d in datos">
                    <tr>
                        <td colspan="8"></td>
                    </tr>
                    <tr>
                        <td rowspan="2" class="text-center" style="vertical-align: middle">CLASE REGULAR</td>
                        <td colspan="2" class="text-center">HORA INICIO</td>
                        <td colspan="3"
                            class="text-center">{{Carbon::parse($clase->fecha_inicio)->format('h:i A')}}</td>
                        <td class="text-center">VALIDADO</td>
                        <td class="text-center">VALIDADO</td>
                    </tr>
                    <tr>
                        <td colspan="2" class="text-center">HORA CULMINACION</td>
                        <td colspan="3" class="text-center">{{Carbon::parse($clase->fecha_fin)->format('h:i A')}}</td>
                        <td class="text-center">FIRMA DELEGADO</td>
                        <td class="text-center">FIRMA DOCENTE</td>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
