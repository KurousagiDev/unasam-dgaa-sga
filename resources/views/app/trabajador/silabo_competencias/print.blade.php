@extends('print.layout')
@section('content')
    <div class="panel panel-bordered-primary">
        <div class="panel-body">
            <div class="row">
                <div class="col-md-2" align="center">
                    <img src="{{ public_path() .'/images/unasam-logo2.png'}}" style="height: 55px;">
                </div>
                <div class="col-md-8" align="center">
                    <p><b><h5 style="color: midnightblue">UNIVERSIDAD NACIONAL SANTIAGO ANTÚNEZ DE MAYOLO</h5></b></p>
                    <p><b>FACULTAD DE {{$cursoprogramado->escuela->facultad->nombre}}</b></p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-12" align="center">
                    <p><b>SILABO DE {{utf8_encode($cursoprogramado->datoscurso->Nombre)}}</b></p>
                </div>
            </div>
            <div class="row">
                <p><b>I. DATOS GENERALES</b></p>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.1. Carrera Profesional</b></p>
                </div>
                <div class="col-xs-6">
                    : {{$cursoprogramado->escuela->nombre}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.2. Semestre Académico</b></p>
                </div>
                <div class="col-xs-6">
                    : {{$cursoprogramado->Semestre}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.3. Ciclo Académico</b></p>
                </div>
                <div class="col-xs-6">
                   : {{$cursoprogramado->datoscurso->ciclo->Ciclo}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.4. Código del curso</b></p>
                </div>
                <div class="col-xs-6">
                    : {{$cursoprogramado->datoscurso->Curso}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.5. Créditos</b></p>
                </div>
                <div class="col-xs-6">
                    : {{$cursoprogramado->datoscurso->NumeroCreditos}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.6. Requisito(s)</b></p>
                </div>
                <div class="col-xs-6">
                    : {{implode($cursoprogramado->datoscurso->prerequisitos->pluck('CursoPre')->toArray(), ', ')}}                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.7. Extensión horaria</b></p>
                </div>
                <div class="col-xs-6">
                    : Teoría : {{$cursoprogramado->datoscurso->HorasTeoria}}
                    Practica: {{$cursoprogramado->datoscurso->HorasPractica}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.8. Duración</b></p>
                </div>
                <div class="col-xs-6">
                    : Fecha de inicio: {{$duracion->fecha_inicio}}
                    Fecha de término: {{$duracion->fecha_fin}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.9. Sección</b></p>
                </div>
                <div class="col-xs-6">
                    : {{$cursoprogramado->Seccion}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.10. Docente</b></p>
                </div>
                <div class="col-xs-6">
                    : {{utf8_encode($trabajador->NombreCompleto)}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.11. Condición</b></p>
                </div>
                <div class="col-xs-6">
                    : {{$trabajador->condicion->Descripcion}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.12. Categoría</b></p>
                </div>
                <div class="col-xs-6">
                    : {{$trabajador->categoria->Descripcion}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.13. Dedicación</b></p>
                </div>
                <div class="col-xs-6">
                   : {{$trabajador->dedicacion->Descripcion}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.14. Email</b></p>
                </div>
                <div class="col-xs-6">
                    : {{$trabajador->Email}}
                </div>
            </div>
            <div class="row">
                <p><b>II. SUMILLA</b></p>
            </div>
            <div class="row">
                <div class="col-xs-12 espacio1">
                    <p><b>2.1. Resumen</b></p>
                </div>
                <div class="col-xs-12 espacio2" style="text-align: justify;">
                    {{$cursoprogramado->silaboCompetencia->sumilla->resumen}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12 espacio1">
                    <p><b>2.2. Relación con el perfil del egresado</b></p>
                </div>
                <div class="col-xs-12 espacio2">
                    <p><b>2.2.1. Competencia genérica o específica</b></p>
                </div>
                <div class="col-xs-12 espacio3" style="text-align: justify;">
                    {{$cursoprogramado->silaboCompetencia->sumilla->competencia}}
                </div>
                <div class="col-xs-12 espacio2">
                    <p><b>2.2.2. Unidad de competencia</b></p>
                </div>
                <div class="col-xs-12 espacio3" style="text-align: justify;">
                    {{$cursoprogramado->silaboCompetencia->sumilla->unidadCompetencia}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12 espacio1">
                    <p><b>2.3. Capacidades</b></p>
                </div>
                @foreach($cursoprogramado->silaboCompetencia->sumilla->sumilla_capacidades as $capacidad)
                    <div class="col-xs-12 espacio2" style="text-align: justify;">
                        - {{$capacidad->capacidad}}
                    </div>
                @endforeach
            </div>
            <div class="row">
                <div class="col-xs-12 espacio1">
                    <p><b>2.4. Problemas</b></p>
                </div>
                @foreach($cursoprogramado->silaboCompetencia->sumilla->sumilla_problemas as $problema)
                    <div class="col-xs-12 espacio2" style="text-align: justify;">
                        - {{$problema->problema}}
                    </div>
                @endforeach
            </div>
            <div class="row">
                <p><b>III. PROGRAMACIÓN Y EVALUACIÓN</b></p>
            </div>
            <div class="row">
                <div class="col-xs-12 espacio1">
                    <p><b>3.1. Programación de contenidos y actividades</b></p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12 espacio2">
                    @foreach($cursoprogramado->silaboCompetencia->unidades as $unidad)
                        <table class="table table-responsive table-bordered">
                            <thead>
                            <tr><b>Unidad Didáctica {{$unidad->numeroUnidad}}: {{$unidad->nombreUnidad}}</b>
                            </tr>
                            <tr>
                                <th width="6%">Semana</th>
                                <th width="14%">Saber</th>
                                <th width="15%">Saber hacer</th>
                                <th width="15%">Saber ser</th>
                                <th width="18%">Actividad(es) de aprendizaje</th>
                                <th width="12%">Recurso(s)</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($unidad->unidad_semanas as $semana)
                                <tr>
                                    <td>{{$semana->semana}}</td>
                                    <td>{{$semana->saber}}</td>
                                    <td>{{$semana->saberHacer}}</td>
                                    <td>{{$semana->saberSer}}</td>
                                    <td>{{$semana->actividad}}</td>
                                    <td>{{$semana->recurso}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @endforeach
                    <div class="row">
                        <div class="col-xs-12 espacio1">
                            <p><b>3.2. Procedimientos de evaluación</b></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12">
                            <table class="table table-responsive table-bordered">
                                <thead>
                                <tr>
                                    <th width="7%">Unidad</th>
                                    <th width="20%">Indicadores de Evaluación</th>
                                    <th width="20%">Instrumento(s)</th>
                                    <th width="20%">Procedimiento(s)</th>
                                    <th width="20%">Evidencia o producto</th>
                                    <th width="15%">Peso</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($cursoprogramado->silaboCompetencia->unidades as $unidad)
                                    <tr>
                                        <td>{{$unidad->numeroUnidad}}</td>
                                        <td>{{$unidad->indicador}}</td>
                                        <td>{{$unidad->instrumento}}</td>
                                        <td>{{$unidad->procedimiento}}</td>
                                        <td>{{$unidad->evidencia}}</td>
                                        <td>{{$unidad->peso}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 espacio1">
                            <p><b>3.3. Sistema de evaluación</b></p>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 espacio2">
                                El sistema de evaluación adoptado para la asignatura será:
                            </div>
                        </div>
                        <div class="row">
                            <br>
                        @foreach($cursoprogramado->silaboCompetencia->unidades as $unidad)
                            <div class="col-xs-2 espacio3">
                                - Unidad Didáctica {{$unidad->numeroUnidad}}
                            </div>
                            <div class="col-xs-8">
                                : UD{{$unidad->numeroUnidad}}
                            </div>
                        @endforeach
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-xs-12 espacio3">
                                <b>PF:</b> @foreach($cursoprogramado->silaboCompetencia->unidades as $key=>$unidad)
                                    @if($key==0)
                                        {{$unidad->peso/100}}UD{{$unidad->numeroUnidad}} +
                                    @else
                                        {{$unidad->peso/100}}UD{{$unidad->numeroUnidad}}
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                        <br>
                    <div class="row">
                        <p><b>IV. INVESTIGACIÓN FORMATIVA</b></p>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 espacio1" style="text-align: justify;">
                            {{$cursoprogramado->silaboCompetencia->investigacion}}
                        </div>
                    </div>
                    <div class="row">
                        <p><b>V. RESPONSABILIDAD SOCIAL</b></p>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 espacio1" style="text-align: justify;">
                            {{$cursoprogramado->silaboCompetencia->responsabilidad}}
                        </div>
                    </div>
                    <div class="row">
                        <p><b>VI. CONSEJERÍA/ORIENTACIÓN</b></p>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 espacio1" style="text-align: justify;">
                            {{$cursoprogramado->silaboCompetencia->consejeria}}
                        </div>
                    </div>
                    <div class="row">
                        <p><b>VII. REFERENCIAS BIBLIOGRÁFICAS</b></p>
                    </div>
                    <div class="row">
                        @foreach($cursoprogramado->silaboCompetencia->bibliografias as $bibliografia)
                            @if($bibliografia->tipoReferencia=='libro')
                                <div class="col-xs-12 espacio1">
                                    - {{$bibliografia->autor}} ({{$bibliografia->año}}) <b><i>{{$bibliografia->titulo}}.</i></b>
                                    {{$bibliografia->pais}}; Editorial: {{$bibliografia->editorial}}.
                                </div>
                            @else
                                <div class="col-xs-12 espacio1">
                                    - {{$bibliografia->direccionPagina}}; {{$bibliografia->nombrePagina}}. Fecha de consulta:
                                    {{$bibliografia->fechaConsulta}}.
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
@section('css')
    <style>
        .espacio1 {
            margin-left: 10px;
        }
        .espacio2{
            margin-left: 40px;
        }
        .espacio3{
            margin-left: 85px;
        }
    </style>
    @endsection