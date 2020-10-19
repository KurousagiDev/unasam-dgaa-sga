<div class="panel">
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12 nano" style="min-height: 450px">
                <div class="nano-content">
                    <div class="row">
                        <div class="col-md-2" align="center">
                            <img src="/images/unasam-logo2.png" style="height: 55px;">
                        </div>
                        <div class="col-md-8" align="center">
                            <p><b><h5 style="color: midnightblue">UNIVERSIDAD NACIONAL SANTIAGO ANTÚNEZ DE MAYOLO</h5>
                                </b></p>
                            <p><b>FACULTAD DE {{$silabo->curso_programado->escuela->facultad->nombre}}</b></p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12" align="center">
                            <p><b>SILABO DE {{utf8_encode($silabo->curso_programado->datoscurso->Nombre)}}</b></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p><b>I. IDENTIFICACIÓN</b></p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-3">
                            <p><b>1.1. Escuela Profesional:</b></p>
                        </div>
                        <div class="col-md-6">
                            {{utf8_encode($silabo->curso_programado->escuela->nombre)}}
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-3">
                            <p><b>1.2. Semestre Académico:</b></p>
                        </div>
                        <div class="col-md-6">
                            {{$silabo->curso_programado->Semestre}}
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-3">
                            <p><b>1.3. Ciclo Académico:</b></p>
                        </div>
                        <div class="col-md-6">
                            {{$silabo->curso_programado->datoscurso->ciclo->Ciclo}}
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-3">
                            <p><b>1.4. Código del curso:</b></p>
                        </div>
                        <div class="col-md-6">
                            {{$silabo->curso_programado->datoscurso->Curso}}
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-3">
                            <p><b>1.5. Créditos:</b></p>
                        </div>
                        <div class="col-md-6">
                            {{$silabo->curso_programado->datoscurso->NumeroCreditos}}
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-3">
                            <p><b>1.6. Requisito(s):</b></p>
                        </div>
                        <div class="col-md-6">
                            {{implode($silabo->curso_programado->datoscurso->prerequisitos->pluck('CursoPre')->toArray(), ', ')}}                </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-3">
                            <p><b>1.7. Extensión horaria:</b></p>
                        </div>
                        <div class="col-md-6">
                            Teoría : {{$silabo->curso_programado->datoscurso->HorasTeoria}}
                            Practica: {{$silabo->curso_programado->datoscurso->HorasPractica}}
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-3">
                            <p><b>1.8. Duración:</b></p>
                        </div>
                        <div class="col-md-6">
                            Fecha de inicio: {{$silabo->duracion->fecha_inicio}}
                            Fecha de término: {{$silabo->duracion->fecha_fin}}
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-3">
                            <p><b>1.9. Sección:</b></p>
                        </div>
                        <div class="col-md-6">
                            {{$silabo->curso_programado->Seccion}}
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-3">
                            <p><b>1.10. Docente:</b></p>
                        </div>
                        <div class="col-md-6">
                            {{utf8_encode($silabo->curso_programado->trabajador->NombreCompleto)}}
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-3">
                            <p><b>1.11. Condición:</b></p>
                        </div>
                        <div class="col-md-6">
                            {{$silabo->curso_programado->trabajador->condicion->Descripcion}}
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-3">
                            <p><b>1.12. Categoría:</b></p>
                        </div>
                        <div class="col-md-6">
                            {{$silabo->curso_programado->trabajador->categoria->Descripcion}}
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-3">
                            <p><b>1.13. Dedicación:</b></p>
                        </div>
                        <div class="col-md-6">
                            {{$silabo->curso_programado->trabajador->dedicacion->Descripcion}}
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-3">
                            <p><b>1.14. Email:</b></p>
                        </div>
                        <div class="col-md-6">
                            {{$silabo->curso_programado->trabajador->Email}}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p><b>II. SUMILLA</b></p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-12">
                            <p><b>2.1. Resumen</b></p>
                        </div>
                        <div class="col-md-12">
                            <p>{{$silabo->sumilla->resumen}}</p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-12">
                            <p><b>2.2. Relación con el perfil del egresado</b></p>
                        </div>
                        <div class="col-md-12 mar-lft">
                            <p><b>2.2.1. Competencia genérica o específica</b></p>
                        </div>
                        <div class="col-md-12 mar-lft">
                            <p>{{$silabo->sumilla->competencia}}</p>
                        </div>
                        <div class="col-md-12">
                            <p><b>2.2.2. Unidad de competencia</b></p>
                        </div>
                        <div class="col-md-12">
                            <p>{{$silabo->sumilla->unidadCompetencia}}</p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-12">
                            <p><b>2.3. Capacidades</b></p>
                        </div>
                        <div class="col-md-12">
                            <ul>
                                @foreach($silabo->sumilla->sumilla_capacidades as $capacidad)
                                    <li>{{$capacidad->capacidad}}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-12">
                            <p><b>2.4. Problemas</b></p>
                        </div>
                        <div class="col-md-12">
                            <ul>
                                @foreach($silabo->sumilla->sumilla_problemas as $problema)
                                    <li>{{$problema->problema}}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p><b>III. PROGRAMACIÓN Y EVALUACIÓN</b></p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-12">
                            <p><b>3.1. Programación de contenidos y actividades</b></p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-12">
                            @foreach($silabo->unidades as $unidad)
                                <table class="table table-responsive table-bordered" style="font-size: 12px">
                                    <thead>
                                    <tr><b>Unidad Didáctica {{$unidad->numeroUnidad}}: {{$unidad->nombreUnidad}}</b>
                                    </tr>
                                    <tr>
                                        <th width="10%">Semana</th>
                                        <th width="15%">Saber</th>
                                        <th width="15%">Saber hacer</th>
                                        <th width="15%">Saber ser</th>
                                        <th width="22%">Actividad(es) de aprendizaje</th>
                                        <th width="22%">Recurso(s)</th>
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
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-12">
                            <p><b>3.2. Procedimientos de evaluación</b></p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-12">
                            <table class="table table-responsive table-bordered" style="font-size: 12px">
                                <thead>
                                <tr>
                                    <th width="10%">Unidad</th>
                                    <th width="20%">Indicadores de Evaluación</th>
                                    <th width="20%">Instrumento(s)</th>
                                    <th width="20%">Procedimiento</th>
                                    <th width="20%">Evidencia</th>
                                    <th width="15%">Peso</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($silabo->unidades as $unidad)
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
                    <div class="row mar-lft">
                        <div class="col-md-12">
                            <p><b>3.3. Sistema de evaluación</b></p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-12">
                            <p>El sistema de evaluación adoptado para la asignatura será:</p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-12">
                            <p class="text-center text-bold">
                                $$
                                PF = {
                                @foreach($formulas as $key=>$formula)
                                    @if($key==0)
                                        {{sprintf('%0.2f',$formula->peso)}}{{$formula->variable}}
                                    @else
                                        + {{sprintf('%0.2f',$formula->peso)}}{{$formula->variable}}
                                    @endif
                                @endforeach
                                \over {{$formulas->sum('peso')}}
                                }
                                $$
                            </p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-md-12">
                            @foreach($formulas as $formula)
                                <div class="row">
                                    <div class="col-md-12">
                                        <b>{{$formula->variable}}:</b> {{$formula->descripcion}}
                                        @if($formula->detalle->count() !=0)
                                            <p class="text-center text-bold">
                                                $$
                                                @foreach($formula->detalle as $key=>$detalle)
                                                    @if($key==0)
                                                        {{$detalle->peso}}{{$detalle->variable}}
                                                    @else
                                                        +  {{$detalle->peso}}{{$detalle->variable}}
                                                    @endif
                                                @endforeach
                                                \over
                                                {{$formula->detalle->sum('peso')}}
                                                $$
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                            <br>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p><b>IV. INVESTIGACIÓN FORMATIVA</b></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p>{{$silabo->investigacion}}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p><b>V. RESPONSABILIDAD SOCIAL</b></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p>{{$silabo->responsabilidad}}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p><b>VI. CONSEJERÍA/ORIENTACIÓN</b></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p>{{$silabo->consejeria}}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p><b>VII. REFERENCIAS BIBLIOGRÁFICAS</b></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <ul>
                                @foreach($silabo->bibliografias as $bibliografia)
                                    @if($bibliografia->tipoReferencia=='libro')
                                        <li>{{$bibliografia->referencia}}</li>
                                    @else
                                        <li>{{$bibliografia->referenciaelectronica}}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>