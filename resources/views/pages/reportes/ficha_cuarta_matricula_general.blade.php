<!DOCTYPE html>
<html>
<head>
    {{-- <link href="css/bootstrap.min.css" rel="stylesheet"> --}}
    <title>Análisis Académico de estudiantes con 4ta matrícula desaprobada</title>
    <style>
        <?php include(public_path() . '/css/main.css');?>
        <?php include(public_path() . '/css/bootstrap.css');?>
    </style>
    <style>
        @media print {
            table {
                page-break-inside: avoid;
                page-break-after: auto
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto
            }

            th {
                page-break-inside: avoid;
                page-break-after: auto
            }

            td {
                page-break-inside: avoid;
                page-break-after: auto
            }

            thead {
                display: table-header-group
            }

            tfoot {
                display: table-footer-group
            }
        }

        thead {
            display: table-header-group
        }

        tfoot {
            display: table-row-group
        }

        tr {
            page-break-inside: avoid
        }
    </style>
</head>
<body style="font-size: 8px">
@foreach($alumnos as $alumno)
    <div class="container" style="color: #0a0b0e; page-break-inside: avoid; page-break-after: always">
        <div class="row">
            <div class="col-xs-12">
                <h5 class="text-center">
                    <img src="{{ public_path() .'/images/unasam-logo-sm.jpg'}}" width="50px" height="50px" alt="Unasam"
                         style="float: left;">
                    UNIVERSIDAD NACIONAL "SANTIAGO ANTÚNEZ DE MAYOLO" <br>
                    Una Nueva Universidad Para el Desarrollo
                    <br>
                    <b>Vicerrectorado Académico</b>
                    <br>
                    <?php
                    $ciclo = 'I     ';
                    $contador = 0;
                    $total = 0;
                    $totalCreditos = 0;
                    $totalCreditosSemestre = 0;
                    $totalCredObligatorios = 0;
                    $totalCredElectivos = 0;
                    $totalCredObligatoriosAprob = 0;
                    $totalCredElectivosAprob = 0;
                    $promedioSemestreAnterior = 0;
                    $promedioAcumulado = 0;
                    ?>
                    @foreach($alumno->cursos as $curso)
                        {{--!Quitar PHP--}}
                        <?php
                        $contador++;
                        if ($curso->promedio >= 11) {
                            if ($curso->tipocurso != 'O')
                                $totalCredElectivosAprob += $curso->numerocreditos;
                            else
                                $totalCredObligatoriosAprob += $curso->numerocreditos;
                        }
                        if ($contador == 1) {
                            $ciclo = $curso->ciclo;
                            $totalCredObligatorios = $curso->creditosobligatoriosx;
                            $totalCredElectivos = $curso->creditoselectivosx;
                            $promedioSemestreAnterior = $curso->promediosemestreanterior;
                            $promedioAcumulado = $curso->promediogeneral;
                        } ?>
                    @endforeach
                </h5>
            </div>
        </div>
        <div class="row">
            <h3 class="text-center">Ficha de Análisis Académico del Estudiante </h3>
        </div>
        <div class="row" style="font-size: 9px">
            <div class="col-xs-8">
                <p><span class="text-bold">Usuario: </span>{{user()->NombreCompleto}}</p>
            </div>
            <div class="col-xs-4  pull-right">
                <p class="text-right"><span class="text-bold">Fecha: </span>{{Carbon::now()}}</p>
            </div>
        </div>
        <hr>
        <div class="row">
            <h4>DATOS GENERALES</h4>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p><span class="text-bold">Apellidos y nombres: </span>{{$alumno->NombreCompleto}}</p>
            </div>
            <div class="col-xs-4">
                <p><span class="text-bold">Email: </span>{{$alumno->Email}}</p>
            </div>
            <div class="col-xs-4">
                <p><span class="text-bold">Celular: </span>{{$alumno->Celular}} - {{$alumno->Telefono}} </p>
            </div>
        </div>
        <div class="row">
            <h4>ANÁLISIS DE PERMANENCIA</h4>
        </div>
        <div class="row">
            <div class="col-xs-3">
                <p><span class="text-bold">Primera Matrícula: </span>{{$alumno->datos->minimo}}</p>
            </div>
            <div class="col-xs-3">
                <p><span class="text-bold">Última Matrícula: </span>{{$alumno->datos->maximo}}</p>
            </div>
            <div class="col-xs-3">
                <p><span class="text-bold">Permanencia en semestres: </span>{{$alumno->datos->total_semestres}}</p>
            </div>
            <div class="col-xs-3">
                <p><span class="text-bold">Permanencia en años: </span>{{$alumno->datos->total_anios}}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <span class="text-bold">Tiempo de permanencia esperada (semestres): </span>{{$alumno->escuela->duracion_semestres}}
                </p>
            </div>
            <div class="col-xs-4">
                <p>
                    <span class="text-bold">Tiempo de permanencia real (semestres): </span>{{$alumno->datos->total_semestres}}
                </p>
            </div>
            <div class="col-xs-4">
                <p>
                    <span class="text-bold">Tasa de permanencia: </span>{{$alumno->escuela?$alumno->datos->total_semestres*100/$alumno->escuela->duracion_semestres:'--'}}
                    %</p>
            </div>
        </div>
        <div class="row">
            <h4>ANÁLISIS DE RENDIMIENTO</h4>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <span class="text-bold">Número de cursos desaprobados en su currícula actual: </span>{{$alumno->datos->cursos_desaprobados}}
                </p>
            </div>
            <div class="col-xs-4">
                <p>
                    <span class="text-bold">Número de cursos desaprobados a lo largo de su carrera: </span>{{$alumno->datos->cursos_desaprobados_total}}
                </p>
            </div>
            <div class="col-xs-4">
                <p>
                    <span class="text-bold">Número de veces totales que ha desaprobado: </span>{{$alumno->datos->veces_desaprobado - $alumno->datos->cursos_desaprobados}}
                </p>
            </div>
        </div>
        <div class="row">
            <h5>Avance de su
                carrera: {{$avance = 100*($totalCredObligatoriosAprob+$totalCredElectivosAprob)/($totalCredObligatorios+$totalCredElectivos)}}
                %</h5>
        </div>
        <div class="row">
            <div class="col-xs-3">
                Créditos Obligatorios Aprobados: {{$totalCredObligatoriosAprob}}
            </div>
            <div class="col-xs-3">
                Créditos Electivos Aprobados: {{$totalCredElectivosAprob}}
            </div>
            <div class="col-xs-3">
                Créditos Obligatorios Totales: {{$totalCredObligatorios}}
            </div>

        </div>
        <div class="row">
            <div class="col-xs-12">
                <div class="progress progress-xs">
                    <div style="{{'width:'. $avance}}%"
                         class="progress-bar progress-bar-success active">
                        {{$avance}}%
                    </div>
                </div>
            </div>
        </div>{{--
    <div class="row">
        <div class="col-xs-3">
            Porcentaje de
            Eficiencia: {{$eficiencia = (100*($totalCredObligatoriosAprob+$totalCredElectivosAprob)/($totalCredObligatorios+$totalCredElectivos))*100/($alumno->datos->total_semestres*100/$alumno->escuela->duracion_semestres)}}
            %
        </div>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <div class="progress progress-xs">
                <div style="{{'width:'. $eficiencia}}%"
                     class="progress-bar progress-bar-danger active">
                    {{$eficiencia}}%
                </div>
            </div>
        </div>
    </div>
    --}}
        <div class="row">
            <div class="col-xs-3">
                <p>
                    <span class="text-bold">Ciclo Académico Actual: </span>{{$alumno->cursos_desaprobados->whereLoose('condicion', '[P]')->first()?$alumno->cursos_desaprobados->whereLoose('condicion', '[P]')->first()->ciclo:'Terminado'}}
                </p>
            </div>
            <div class="col-xs-3">
                <p><span class="text-bold">Total de cursos: </span>{{$alumno->cursos->count()}}</p>
            </div>
            <div class="col-xs-3">
                <p>
                    <span class="text-bold">Créditos aprobados: </span>{{$totalCredObligatoriosAprob + $totalCredElectivosAprob}}
                </p>
            </div>
            <div class="col-xs-3">
                <p><span class="text-bold">Promedio ponderado acumulado: </span>{{$promedioAcumulado}}</p>
            </div>
        </div>
        <div class="row">
            <h4>ANÁLISIS DE COSTOS</h4>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p><span class="text-bold">Costo por estudiante por año: </span>S/4009</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p class="text-success">
                    <span class="text-bold">Costo normal por formación profesional <br> ({{$alumno->escuela->duracion_anios}}
                        años): </span>${{4009 * $alumno->escuela->duracion_anios}}
                </p>
            </div>
            <div class="col-xs-4">
                <p class="text-warning">
                    <span class="text-bold">Excedente del costo por formación profesional: </span>S/{{4009 * ($alumno->datos->total_anios - $alumno->escuela->duracion_anios)}}
                </p>
            </div>
            <div class="col-xs-4">
                <p class="text-danger">
                    <span class="text-bold">Costo total invertido por formación profesional: </span>S/{{4009 * $alumno->datos->total_anios}}
                </p>
            </div>
        </div>
        <div class="row">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>CODIGO</th>
                    <th>NOMBRE DE LA ASIGNATURA</th>
                    <th>Tipo</th>
                    <th>Cre.</th>
                    <th>Vez</th>
                    <th>Con</th>
                    <th>Sem</th>
                    <th>Prom</th>
                </tr>
                </thead>
                <tbody>

                {{--Quitar PHP!--}}
                @foreach($alumno->cursos_desaprobados as $index=>$curso)
                    {{--!Quitar PHP--}}
                    <?php

                    if ($curso->promedio >= 11) {
                        if ($curso->tipocurso != 'O')
                            $totalCredElectivosAprob += $curso->numerocreditos;
                        else
                            $totalCredObligatoriosAprob += $curso->numerocreditos;
                    }
                    if ($contador == 0) {
                        $ciclo = $curso->ciclo;
                        $totalCredObligatorios = $curso->creditosobligatoriosx;
                        $totalCredElectivos = $curso->creditoselectivosx;
                        $promedioSemestreAnterior = $curso->promediosemestreanterior;
                        $promedioAcumulado = $curso->promediogeneral;
                    }
                    $contador++; ?>

                    @if ($ciclo != $curso->ciclo || $index == 0)
                        <?php $ciclo = $curso->ciclo ?>
                        {{--Quitar PHP!--}}
                        <tr class="bg-gray">
                            <td style="padding-bottom: 2px; padding-top: 2px">Ciclo</td>
                            <td style="padding-bottom: 2px; padding-top: 2px">{{$ciclo}}</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->curso}}</td>
                        <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->nombre}}</td>
                        <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->tipocurso}}</td>
                        <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->numerocreditos}}</td>
                        <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->vez}}</td>
                        <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->condicion}}</td>
                        <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->semestre}}</td>
                        <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->promedio}}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endforeach
</body>
</html>
