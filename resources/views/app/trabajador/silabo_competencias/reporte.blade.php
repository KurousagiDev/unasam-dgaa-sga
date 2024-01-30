@extends('layout.principal')
@section('pagetitle', 'Silabo por Competencias')

{{-- Cabecera --}}
@section('title')

    <div class="panel panel-bordered-primary">
        <div class="panel-body">
            <div class="panel-control">
                <div class="input-group-wrap">
                    <div class="input-group text-right">
                        <span class="input-group-btn">
                            <a target="_blank"
                               href="{{ route('trabajador.silabo_competencias.show', [$trabajador->Trabajador, $cursoprogramado->CursoProgramado, 'pdf' => true]) }}"
                               class="btn btn-primary" type="button"><i class="fa fa-print"> </i> Imprimir</a>
                        </span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-2" align="center">
                    <img src="/images/unasam-logo2.png" style="height: 55px;">
                </div>
                <div class="col-md-8" align="center">
                    <p><b>
                            <h5 style="color: midnightblue">UNIVERSIDAD NACIONAL SANTIAGO ANTÚNEZ DE MAYOLO</h5>
                        </b></p>
                    <p><b>FACULTAD DE {{ $cursoprogramado->escuela->facultad->nombre }}</b></p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-12" align="center">
                    <p><b>SILABO DE {{ encode($cursoprogramado->datoscurso->Nombre) }}</b></p>
                </div>
            </div>
            <div class="row">
                <p><b>I. IDENTIFICACIÓN</b></p>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.1. Facultad:</b></p>
                </div>
                <div class="col-md-6">
                    {{ encode($cursoprogramado->escuela->facultad->nombre) }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.2. Escuela Profesional:</b></p>
                </div>
                <div class="col-md-6">
                    {{ encode($cursoprogramado->escuela->nombre) }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.3. Semestre Académico:</b></p>
                </div>
                <div class="col-md-6">
                    {{ $cursoprogramado->Semestre }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.4. Plan de estudios:</b></p>
                </div>
                <div class="col-md-6">
                    {{ $cursoprogramado->datoscurso->Curricula }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.5. Ciclo Académico:</b></p>
                </div>
                <div class="col-md-6">
                    {{ $cursoprogramado->datoscurso->ciclo->Ciclo }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.6. Código del curso:</b></p>
                </div>
                <div class="col-md-6">
                    {{ $cursoprogramado->datoscurso->Curso }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.7. Créditos:</b></p>
                </div>
                <div class="col-md-6">
                    {{ $cursoprogramado->datoscurso->NumeroCreditos }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.8. Tipo de curso:</b></p>
                </div>
                <div class="col-md-6">
                    {{ $cursoprogramado->datoscurso->TipoCurso == 'O' ? 'Obligatorio' : 'Electivo' }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.9. Modalidad:</b></p>
                </div>
                <div class="col-md-6">
                    {{ $cursoprogramado->datoscurso->virtual == 0 ? 'Presencial' : ($cursoprogramado->datoscurso->virtual == 1 ? 'No presencial' : 'Semipresencial') }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.10. Requisito(s):</b></p>
                </div>
                <div class="col-md-6">
                    {{ implode($cursoprogramado->datoscurso->prerequisitos->pluck('CursoPre')->toArray(), ', ') }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.11. Extensión horaria:</b></p>
                </div>
                <div class="col-md-6">
                    Teoría : {{ $cursoprogramado->datoscurso->HorasTeoria }}
                    Practica: {{ $cursoprogramado->datoscurso->HorasPractica }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.12. Duración:</b></p>
                </div>
                <div class="col-md-6">
                    Fecha de inicio: {{ $duracion->fecha_inicio }}
                    Fecha de término: {{ $duracion->fecha_fin }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.13. Sección:</b></p>
                </div>
                <div class="col-md-6">
                    {{ $cursoprogramado->Seccion }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.14. Docente:</b></p>
                </div>
                <div class="col-md-6">
                    {{ encode($trabajador->NombreCompleto) }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.15. Condición:</b></p>
                </div>
                <div class="col-md-6">
                    {{ $trabajador->condicion->Descripcion }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.16. Categoría:</b></p>
                </div>
                <div class="col-md-6">
                    {{ $trabajador->categoria->Descripcion }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.17. Dedicación:</b></p>
                </div>
                <div class="col-md-6">
                    {{ $trabajador->dedicacion->Descripcion }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <p><b>1.18. Email:</b></p>
                </div>
                <div class="col-md-6">
                    {{ $trabajador->Email }}
                </div>
            </div>
            @if ($cursoprogramado->datoscurso->resultados->count() > 0)
                <div class="row">
                    <div class="col-md-3">
                        <p><b>1.19. Resultado del estudiante:</b></p>
                    </div>
                    <div class="col-md-6">
                        {{ implode($cursoprogramado->datoscurso->resultados->pluck('codigo')->toArray(), ', ') }}
                    </div>
                </div>
            @endif
            <div class="row">
                <p><b>II. SUMILLA</b></p>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <p><b>2.1. Resumen</b></p>
                </div>
                <div class="col-md-12">
                    {{ $cursoprogramado->silaboCompetencia->sumilla->resumen }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <p><b>2.2. Relación con el perfil del egresado</b></p>
                </div>
                <div class="col-md-12">
                    <p><b>2.2.1. Competencia genérica o específica</b></p>
                </div>
                <div class="col-md-12">
                    {{ $cursoprogramado->silaboCompetencia->sumilla->competencia }}
                </div>
                <div class="col-md-12">
                    <p><b>2.2.2. Unidad de competencia</b></p>
                </div>
                <div class="col-md-12">
                    {{ $cursoprogramado->silaboCompetencia->sumilla->unidadCompetencia }}
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <p><b>2.3. Capacidades</b></p>
                </div>
                @foreach ($cursoprogramado->silaboCompetencia->sumilla->sumilla_capacidades as $capacidad)
                    <div class="col-md-12">
                        - {{ $capacidad->capacidad }}
                    </div>
                @endforeach
            </div>
            @if($cursoprogramado->silaboCompetencia->sumilla->sumilla_problemas->count() > 0)
            <div class="row">
                <div class="col-md-12">
                    <p><b>2.4. Problemas</b></p>
                </div>
                @foreach ($cursoprogramado->silaboCompetencia->sumilla->sumilla_problemas as $problema)
                    <div class="col-md-12">
                        - {{ $problema->problema }}
                    </div>
                @endforeach
            </div>
            @endif
            <div class="row">
                <p><b>III. PROGRAMACIÓN Y EVALUACIÓN</b></p>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <p><b>3.1. Programación de contenidos y actividades</b></p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    @foreach ($cursoprogramado->silaboCompetencia->unidades as $unidad)
                        <table class="table table-responsive table-bordered">
                            <thead>
                                <tr><b>Unidad Didáctica {{ $unidad->numeroUnidad }}: {{ $unidad->nombreUnidad }}</b>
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
                                @foreach ($unidad->unidad_semanas as $semana)
                                    <tr>
                                        <td>{{ $semana->semana }}</td>
                                        <td>{{ $semana->saber }}</td>
                                        <td>{{ $semana->saberHacer }}</td>
                                        <td>{{ $semana->saberSer }}</td>
                                        <td>{{ $semana->actividad }}</td>
                                        <td>{{ $semana->recurso }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endforeach
                    <div class="row">
                        <div class="col-md-12">
                            <p><b>3.2. Procedimientos de evaluación</b></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-responsive table-bordered">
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
                                    @foreach ($cursoprogramado->silaboCompetencia->unidades as $unidad)
                                        <tr>
                                            <td>{{ $unidad->numeroUnidad }}</td>
                                            <td>{{ $unidad->indicador }}</td>
                                            <td>{{ $unidad->instrumento }}</td>
                                            <td>{{ $unidad->procedimiento }}</td>
                                            <td>{{ $unidad->evidencia }}</td>
                                            <td>{{ $unidad->peso }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p><b>3.3. Sistema de evaluación</b></p>
                        </div>
                        <div class="row">
                            <div class="col-md-12 espacio1">
                                El sistema de evaluación adoptado para la asignatura será:
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-center text-bold">PF:
                                    <ins>
                                        @foreach ($formulas as $key => $formula)
                                            @if ($key == 0)
                                                {{ sprintf('%0.2f', $formula->peso) }}*{{ $formula->variable }}
                                            @else
                                                + {{ sprintf('%0.2f', $formula->peso) }}*{{ $formula->variable }}
                                            @endif
                                        @endforeach
                                    </ins>
                                    <br>
                                    {{ $formulas->sum('peso') }}

                                </p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 espacio2">
                                @foreach ($formulas as $formula)
                                    <b>{{ $formula->variable }}:</b> {{ $formula->descripcion }} <br>
                                    @if ($formula->detalle->count() != 0)
                                        <p class="text-center text-bold">
                                            <ins>
                                                @foreach ($formula->detalle as $key => $detalle)
                                                    @if ($key == 0)
                                                        {{ $detalle->peso }}*{{ $detalle->variable }}
                                                    @else
                                                        + {{ $detalle->peso }}*{{ $detalle->variable }}
                                                    @endif
                                                @endforeach
                                            </ins>
                                            <br>
                                            {{ $formula->detalle->sum('peso') }}<br>
                                        </p>
                                    @endif
                                @endforeach
                                <br>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <p><b>IV. INVESTIGACIÓN FORMATIVA</b></p>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            {{ $cursoprogramado->silaboCompetencia->investigacion }}
                        </div>
                    </div>
                    <div class="row">
                        <p><b>V. RESPONSABILIDAD SOCIAL</b></p>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            {{ $cursoprogramado->silaboCompetencia->responsabilidad }}
                        </div>
                    </div>
                    <div class="row">
                        <p><b>VI. CONSEJERÍA/ORIENTACIÓN</b></p>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            {{ $cursoprogramado->silaboCompetencia->consejeria }}
                        </div>
                    </div>
                    <div class="row">
                        <p><b>VII. REFERENCIAS BIBLIOGRÁFICAS</b></p>
                    </div>
                    <div class="row">
                        @foreach ($cursoprogramado->silaboCompetencia->bibliografias as $bibliografia)
                            @if ($bibliografia->tipoReferencia == 'libro')
                                <div class="col-md-12">
                                    - {{ $bibliografia->referencia }}.
                                </div>
                            @else
                                <div class="col-md-12">
                                    - {{ $bibliografia->referenciaelectronica }}.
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
    </style>
@endsection
