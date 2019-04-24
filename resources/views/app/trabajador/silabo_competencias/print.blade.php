@extends('print.layout')
@section('content')
    <div class="panel panel-bordered-primary">
        <div class="panel-body" style="font-size: 22px">
            <div class="row">
                <div class="col-xs-8" align="center">
                    <p><b><h2>UNIVERSIDAD NACIONAL</h2></b></p>
                    <p><b><h2>SANTIAGO ANTÚNEZ DE MAYOLO</h2></b></p>
                    <div class="col-xs-2" align="center">
                        <img src="{{ public_path() .'/images/unasam-logo2.png'}}" style="height: 105px;">
                    </div>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-xs-12" align="center">
                    <h3><b>SÍLABO DE {{$cursoprogramado->datoscurso->Nombre}}</b></h3>
                </div>
            </div>
            <br>
            <br>

            <div class="row espacio4">
                <p><b>I. IDENTIFICACIÓN</b></p>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.1. Facultad</b></p>
                </div>
                <div class="">
                    : {{$cursoprogramado->escuela->facultad->nombre}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.2. Carrera Profesional</b></p>
                </div>
                <div class="">
                    : {{$cursoprogramado->escuela->nombre}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.3. Semestre Académico</b></p>
                </div>
                <div class="">
                    : {{$cursoprogramado->Semestre}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.4. Ciclo Académico</b></p>
                </div>
                <div class="">
                    : {{$cursoprogramado->datoscurso->ciclo->Ciclo}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.5. Código del curso</b></p>
                </div>
                <div class="">
                    : {{$cursoprogramado->datoscurso->Curso}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.6. Créditos</b></p>
                </div>
                <div class="">
                    : {{$cursoprogramado->datoscurso->NumeroCreditos}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.7. Requisito(s)</b></p>
                </div>
                <div class="">
                    : {{implode($cursoprogramado->datoscurso->prerequisitos->pluck('CursoPre')->toArray(), ', ')}}                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.8. Extensión horaria</b></p>
                </div>
                <div class="">
                    : <b>Teoría :</b> {{$cursoprogramado->datoscurso->HorasTeoria}}
                    <b>Practica:</b> {{$cursoprogramado->datoscurso->HorasPractica}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.9. Duración</b></p>
                </div>
                <div class="">
                    : Fecha de inicio: {{$duracion->fecha_inicio}}
                    Fecha de término: {{$duracion->fecha_fin}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.10. Docente</b></p>
                </div>
                <div class="">
                    : {{utf8_encode(ucwords(strtoupper($trabajador->NombreCompleto)))}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.11. Condición</b></p>
                </div>
                <div class="">
                    : {{ucwords(strtolower($trabajador->condicion->Descripcion))}} <b> Categoría: </b>
                    {{ucwords(strtolower($trabajador->categoria->Descripcion))}}
                    <b>Dedicación: </b> {{(ucwords(strtolower($trabajador->dedicacion->Descripcion)))}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3 espacio1">
                    <p><b>1.13. Email</b></p>
                </div>
                <div class="">
                    : {{$trabajador->Email}}
                </div>
            </div>
            <br>
            <div class="row espacio4">
                <p><b>II. SUMILLA</b></p>
            </div>
            <div class="row">
                <div class="col-xs-12 espacio1">
                    <p><b>2.1. Resumen</b></p>
                </div>
                <div class="espacio2 derecha1" style="text-align: justify;">
                    {{$cursoprogramado->silaboCompetencia->sumilla->resumen}}
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-xs-12 espacio1">
                    <p><b>2.2. Relación con el perfil de egreso</b></p>
                </div>
                <div class="col-xs-12 espacio2">
                    <p><b>2.2.1. Competencia genérica o específica</b></p>
                </div>
                <div class="espacio3 derecha1" style="text-align: justify;">
                    {{$cursoprogramado->silaboCompetencia->sumilla->competencia}}
                </div>
                <div class="col-xs-12 espacio2">
                    <p><b>2.2.2. Unidad de competencia</b></p>
                </div>
                <div class="espacio3 derecha1" style="text-align: justify;">
                    {{$cursoprogramado->silaboCompetencia->sumilla->unidadCompetencia}}
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-xs-12 espacio1">
                    <p><b>2.3. Capacidades</b></p>
                </div>
                @foreach($cursoprogramado->silaboCompetencia->sumilla->sumilla_capacidades as $capacidad)
                    <div class="espacio2 derecha1" style="text-align: justify;">
                        - {{$capacidad->capacidad}}
                    </div>
                @endforeach
            </div>
            <br>
            <div class="row">
                <div class="col-xs-12 espacio1">
                    <p><b>2.4. Problemas</b></p>
                </div>
                @foreach($cursoprogramado->silaboCompetencia->sumilla->sumilla_problemas as $problema)
                    <div class="espacio2 derecha1" style="text-align: justify;">
                        - {{$problema->problema}}
                    </div>
                @endforeach
            </div>
            <br>
            <div class="row espacio4">
                <p><b>III. PROGRAMACIÓN Y EVALUACIÓN</b></p>
            </div>
            <div class="row">
                <div class="col-xs-12 espacio1">
                    <p><b>3.1. Programación de contenidos y actividades</b></p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-10 espacio1">
                    @foreach($cursoprogramado->silaboCompetencia->unidades as $unidad)
                        <table class="table table-bordered">
                            <thead>
                            <tr><b>Unidad Didáctica {{$unidad->numeroUnidad}}: {{$unidad->nombreUnidad}}</b>
                            </tr>
                            <tr>
                                <th>Semana</th>
                                <th>Saber</th>
                                <th>Saber hacer</th>
                                <th>Saber ser</th>
                                <th>Actividad(es) de aprendizaje</th>
                                <th>Recurso(s)</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($unidad->unidad_semanas as $semana)
                                <tr>
                                    <td style="text-align: center">{{$semana->semana}}</td>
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
                        <b>EXAMEN SUSTITUTORIO Y APLAZADOS: Semana 17</b>
                    </div>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-xs-12 espacio1">
                    <p><b>3.2. Procedimientos de evaluación</b></p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-10 espacio1">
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
                <br>
                <div class="row">
                    <div class="col-xs-12">
                        <p class="text-center text-bold">PF:
                            <ins>@foreach($formulas as $key=>$formula)
                                    @if($key==0)
                                        {{sprintf('%0.2f',$formula->peso)}}*{{$formula->variable}}
                                    @else
                                        + {{sprintf('%0.2f',$formula->peso)}}*{{$formula->variable}}
                                    @endif
                                @endforeach</ins>
                            <br>
                            {{$formulas->sum('peso')}}

                        </p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xs-6 espacio2">
                        @foreach($formulas as $formula)
                            <b>{{$formula->variable}}:</b> {{$formula->descripcion}} <br>
                            @if($formula->detalle->count() !=0)
                                <p class="text-center text-bold">
                                    <ins> @foreach($formula->detalle as $key=>$detalle)
                                            @if($key==0)
                                                {{$detalle->peso}}*{{$detalle->variable}}
                                            @else
                                                +  {{$detalle->peso}}*{{$detalle->variable}}
                                            @endif
                                        @endforeach
                                    </ins>
                                    <br>
                                    {{$formula->detalle->sum('peso')}}<br>
                                </p>
                            @endif
                        @endforeach
                        <br>
                    </div>
                </div>


            </div>
            <br>
            <div class="row espacio4">
                <p><b>IV. INVESTIGACIÓN FORMATIVA</b></p>
            </div>
            <div class="row">
                <div class="espacio1 derecha1" style="text-align: justify;">
                    {{$cursoprogramado->silaboCompetencia->investigacion}}
                </div>
            </div>
            <br>
            <div class="row espacio4">
                <p><b>V. RESPONSABILIDAD SOCIAL</b></p>
            </div>
            <div class="row">
                <div class="espacio1 derecha1" style="text-align: justify;">
                    {{$cursoprogramado->silaboCompetencia->responsabilidad}}
                </div>
            </div>
            <br>
            <div class="row espacio4">
                <p><b>VI. CONSEJERÍA/ORIENTACIÓN</b></p>
            </div>
            <div class="row">
                <div class="espacio1 derecha1" style="text-align: justify;">
                    {{$cursoprogramado->silaboCompetencia->consejeria}}
                </div>
            </div>
            <br>
            <div class="row espacio4">
                <p><b>VII. REFERENCIAS BIBLIOGRÁFICAS</b></p>
            </div>
            <div class="row">
                @foreach($cursoprogramado->silaboCompetencia->bibliografias as $bibliografia)
                    @if($bibliografia->tipoReferencia=='libro')
                        <div class="col-xs-12 espacio1">
                            - {{$bibliografia->referencia}}.
                        </div>
                    @else
                        <div class="col-xs-12 espacio1">
                            - {{$bibliografia->referenciaelectronica}}.
                        </div>
                    @endif
                @endforeach
            </div>
            <div class="row">
                <div class="col-xs-11 text-right">
                    Huaraz, {{\Carbon\Carbon::parse($cursoprogramado->silaboCompetencia->fecha_creacion)->format('d/m/Y')}}
                            {{--$cursoprogramado->silaboCompetencia->created_at--}}
                </div>
            </div>

            <div class="row" style="padding-top: 120px">
                <div class="col-xs-6 col-xs-offset-6 text-center" style="border-top: 2px solid">
                    {{utf8_encode(trim($trabajador->NombreCompleto))}}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-6 col-xs-offset-6 text-center">
                    DOCENTE DE LA ASIGNATURA
                </div>
            </div>
        </div>
    </div>
    <div style="text-align: right">
        {{\Carbon\Carbon::now()}}
    </div>
@endsection
@section('css')
    <style>
        .espacio1 {
            margin-left: 165px;
        }

        .espacio2 {
            margin-left: 205px;
        }

        .espacio3 {
            margin-left: 280px;
        }

        .espacio4 {
            margin-left: 140px;
        }

        .derecha1 {
            margin-right: 110px;
        }

        .izquierda1 {
            margin-left: 700px;
        }
    </style>
@endsection