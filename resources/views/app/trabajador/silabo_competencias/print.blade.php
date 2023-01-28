@extends('print.layout')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-6">
                <img src="{{ public_path() . '/images/logo_frase_md.png' }}"
                     style="float: left;"
                     width="250px" height="65px" alt="Unasam">
            </div>
            <div class="col-xs-6 text-right" style="padding-top-top: 10px">
                <h5 style="font-weight: 300 !important;">
                    DEPARTAMENTO ACADÉMICO <br>
                    {{ $cursoprogramado->datoscurso->departamento->nombre }}
                </h5>
            </div>
        </div>
        <hr>
        <div class="row">
            <span class="text-right pull-right" style="text-align: right; font-size: 8px; display: inline">
                {{ \Carbon\Carbon::now() }}
            </span>
        </div>
        <div class="row">
            <div class="col-xs-12 text-center">
                <h4><b>SÍLABO DE {{ $cursoprogramado->datoscurso->Nombre }}</b></h4>
            </div>
        </div>

        {{-- I. Identificación --}}
        <div class="row" style="margin-top: 20px">
            <div class="col-xs-12">
                <p><b>I. IDENTIFICACIÓN</b></p>
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.1. Facultad:</b></p>
            </div>
            <div class="col-xs-6">
                {{ utf8_encode($cursoprogramado->escuela->facultad->nombre) }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.2. Escuela Profesional:</b></p>
            </div>
            <div class="col-xs-6">
                {{ utf8_encode($cursoprogramado->escuela->nombre) }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.3. Semestre Académico:</b></p>
            </div>
            <div class="col-xs-6">
                {{ $cursoprogramado->Semestre }}
            </div>
        </div>
        @if (!$cursoprogramado->silaboCompetencia->valido)
            <div style="position: absolute; opacity: 0.35;" class="rotate">
                <h1 class="text-danger" style="font-size: 100px">Sílabo no validado</h1>

                <h1>Este sílabo aún no ha sido validado por la dirección de escuela y puede estar sujeto a cambios.</h1>
            </div>
        @endif

        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.4. Plan de estudios:</b></p>
            </div>
            <div class="col-xs-6">
                {{ $cursoprogramado->datoscurso->Curricula }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.5. Ciclo Académico:</b></p>
            </div>
            <div class="col-xs-6">
                {{ $cursoprogramado->datoscurso->ciclo->Ciclo }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.6. Código del curso:</b></p>
            </div>
            <div class="col-xs-6">
                {{ $cursoprogramado->datoscurso->Curso }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.7. Créditos:</b></p>
            </div>
            <div class="col-xs-6">
                {{ $cursoprogramado->datoscurso->NumeroCreditos }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.8. Tipo de curso:</b></p>
            </div>
            <div class="col-xs-6">
                {{ $cursoprogramado->datoscurso->TipoCurso == 'O' ? 'Obligatorio' : 'Electivo' }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.9. Modalidad:</b></p>
            </div>
            <div class="col-xs-6">
                {{ $cursoprogramado->datoscurso->virtual == 0 ? 'Presencial' : ($cursoprogramado->datoscurso->virtual == 1 ? 'No presencial' : 'Semipresencial') }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.10. Requisito(s):</b></p>
            </div>
            <div class="col-xs-6">
                {{ implode($cursoprogramado->datoscurso->prerequisitos->pluck('CursoPre')->toArray(), ', ') }} </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.11. Extensión horaria:</b></p>
            </div>
            <div class="col-xs-6">
                <b>Teoría:</b> {{ $cursoprogramado->datoscurso->HorasTeoria }},
                <b>Practica:</b> {{ $cursoprogramado->datoscurso->HorasPractica }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.12. Duración:</b></p>
            </div>
            <div class="col-xs-6">
                <b>Fecha de inicio:</b> {{ $duracion->fecha_inicio }},
                <b>Fecha de término:</b> {{ $duracion->fecha_fin }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.13. Sección:</b></p>
            </div>
            <div class="col-xs-6">
                {{ $cursoprogramado->Seccion }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.14. Docente:</b></p>
            </div>
            <div class="col-xs-6">
                {{ utf8_encode($cursoprogramado->trabajador->NombreCompleto) }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.15. Condición:</b></p>
            </div>
            <div class="col-xs-6">
                {{ $cursoprogramado->trabajador->condicion->Descripcion }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.16. Categoría:</b></p>
            </div>
            <div class="col-xs-6">
                {{ $cursoprogramado->trabajador->categoria->Descripcion }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.17. Dedicación:</b></p>
            </div>
            <div class="col-xs-6">
                {{ $cursoprogramado->trabajador->dedicacion->Descripcion }}
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-xs-3">
                <p><b>1.18. Email:</b></p>
            </div>
            <div class="col-xs-6">
                {{ $cursoprogramado->trabajador->Email }}
            </div>
        </div>
        @if ($cursoprogramado->datoscurso->resultados->count() > 0)
            <div class="row mar-lft">
                <div class="col-xs-3">
                    <p><b>1.19. Resultado del estudiante:</b></p>
                </div>
                <div class="col-xs-6">
                    {{ implode($cursoprogramado->datoscurso->resultados->pluck('codigo')->toArray(), ', ') }}
                </div>
            </div>
        @endif
        {{-- II. Sumilla --}}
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
                <p>{{ $cursoprogramado->silaboCompetencia->sumilla->resumen }}</p>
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
                <p>{{ $cursoprogramado->silaboCompetencia->sumilla->competencia }}</p>
            </div>
            <div class="col-md-12">
                <p><b>2.2.2. Unidad de competencia</b></p>
            </div>
            <div class="col-md-12">
                <p>{{ $cursoprogramado->silaboCompetencia->sumilla->unidadCompetencia }}</p>
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-md-12">
                <p><b>2.3. Capacidades</b></p>
            </div>
            <div class="col-md-12">
                <ul>
                    @foreach ($cursoprogramado->silaboCompetencia->sumilla->sumilla_capacidades as $capacidad)
                        <li>{{ $capacidad->capacidad }}</li>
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
                    @foreach ($cursoprogramado->silaboCompetencia->sumilla->sumilla_problemas as $problema)
                        <li>{{ $problema->problema }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- III. Programación y evaluación --}}
        <div class="row">
            <div class="col-md-12">
                <p><b>III. PROGRAMACIÓN Y EVALUACIÓN</b></p>
            </div>
        </div>
        @if (!$cursoprogramado->silaboCompetencia->valido)
            <div style="position: absolute; opacity: 0.35;" class="rotate">
                <h1 class="text-danger" style="font-size: 100px">Sílabo no validado</h1>

                <h1>Este sílabo aún no ha sido validado por la dirección de escuela y puede estar sujeto a cambios.</h1>
            </div>
        @endif
        <div class="row mar-lft">
            <div class="col-md-12">
                <p><b>3.1. Programación de contenidos y actividades</b></p>
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-md-12">
                @foreach ($cursoprogramado->silaboCompetencia->unidades as $unidad)
                    <table class="table table-responsive table-bordered table-condensed" style="font-size: 12px">
                        <thead>
                            <tr>
                                <th colspan="6"><b>Unidad Didáctica {{ $unidad->numeroUnidad }}: {{ $unidad->nombreUnidad }}</b>
                                </th>
                            </tr>
                            <tr>
                                <th width="5%">Semana</th>
                                <th width="20%">Saber</th>
                                <th width="20%">Saber hacer</th>
                                <th width="20%">Saber ser</th>
                                <th width="20%">Actividad(es) de aprendizaje</th>
                                <th width="15%">Recurso(s)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($unidad->unidad_semanas as $semana)
                                <tr>
                                    <td class="text-center">{{ $semana->semana }}</td>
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
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-md-12">
                <p><b>3.2. Procedimientos de evaluación</b></p>
            </div>
        </div>
        <div class="row mar-lft">
            <div class="col-md-12">
                <table class="table table-responsive table-bordered table-condensed" style="font-size: 12px">
                    <thead>
                        <tr>
                            <th width="5%">Unidad</th>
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
        <div style="page-break-inside: avoid !important">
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
                        @foreach ($formulas as $key => $formula)
                            @if ($key == 0)
                                {{ sprintf('%0.2f', $formula->peso) }}{{ $formula->variable }}
                            @else
                                + {{ sprintf('%0.2f', $formula->peso) }}{{ $formula->variable }}
                            @endif
                        @endforeach
                        \over {{ $formulas->sum('peso') }}
                        }
                        $$
                    </p>
                </div>
            </div>
            <div class="row mar-lft">
                <div class="col-md-12">
                    @foreach ($formulas as $formula)
                        <div class="row">
                            <div class="col-md-12">
                                <b>{{ $formula->variable }}:</b> {{ $formula->descripcion }}
                                @if ($formula->detalle->count() != 0)
                                    <div style="font-size: 20px !important;" class="text-left text-bold">
                                        $$
                                        @foreach ($formula->detalle as $key => $detalle)
                                            @if ($key == 0)
                                                {{ $detalle->peso }}{{ $detalle->variable }}
                                            @else
                                                + {{ $detalle->peso }}{{ $detalle->variable }}
                                            @endif
                                        @endforeach
                                        \over
                                        {{ $formula->detalle->sum('peso') }}
                                        $$
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                    <br>
                </div>
            </div>
        </div>
        {{-- IV. Investigación formativa --}}
        <div class="row">
            <div class="col-md-12">
                <p><b>IV. INVESTIGACIÓN FORMATIVA</b></p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <p>{{ $cursoprogramado->silaboCompetencia->investigacion }}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <p><b>V. RESPONSABILIDAD SOCIAL</b></p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <p>{{ $cursoprogramado->silaboCompetencia->responsabilidad }}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <p><b>VI. CONSEJERÍA/ORIENTACIÓN</b></p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <p>{{ $cursoprogramado->silaboCompetencia->consejeria }}</p>
            </div>
        </div>
        <div style="page-break-inside: avoid !important;">
            <div class="row">
                <div class="col-md-12">
                    <p><b>VII. REFERENCIAS BIBLIOGRÁFICAS</b></p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <ul>
                        @foreach ($cursoprogramado->silaboCompetencia->bibliografias as $bibliografia)
                            @if ($bibliografia->tipoReferencia == 'libro')
                                <li>{{ $bibliografia->referencia }}</li>
                            @else
                                <li>{{ $bibliografia->referenciaelectronica }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12 text-right">
                    Huaraz, {{ \Carbon\Carbon::parse($cursoprogramado->silaboCompetencia->fecha_creacion)->format('d/m/Y') }}
                    {{-- $cursoprogramado->silaboCompetencia->created_at --}}
                </div>
            </div>

            <div class="row" style="margin-top: 150px">
                <div class="col-xs-6 col-xs-offset-6 text-center" style="border-top: 2px solid">
                    {{ utf8_encode(trim($trabajador->NombreCompleto)) }}
                </div>
            </div>
            <div class="row">
                <div class="col-xs-6 col-xs-offset-6 text-center">
                    DOCENTE DE LA ASIGNATURA
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script type="text/x-mathjax-config">MathJax.Hub.Config({
                    tex2jax: {inlineMath: [["$","$"],["\\(","\\)"]]}
                });</script>
    <script src="{{ public_path() }}/MathJax.js?config=TeX-AMS-MML_HTMLorMML"></script>
@endsection
@section('css')
    <style>
        p,
        li {
            text-align: justify !important;
        }

        .MathJax {
            font-size: 35px !important;
        }

        .row,
        thead {
            page-break-inside: avoid !important;
        }

        .rotate {

            /* Safari */
            -webkit-transform: rotate(-30deg);

            /* Firefox */
            -moz-transform: rotate(-30deg);

            /* IE */
            -ms-transform: rotate(-30deg);

            /* Opera */
            -o-transform: rotate(-30deg);

            /* Internet Explorer */
            filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);

        }
    </style>
@endsection
