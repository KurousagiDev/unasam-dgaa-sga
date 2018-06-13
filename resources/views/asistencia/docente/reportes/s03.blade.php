@extends('layout.principal')
@section('content')
    <div class="panel panel-bordered-primary">
        <div class="panel-heading">
            <div class="panel-control">
                <div class="input-group-wrap">
                    <div class="input-group text-right">
                        <span class="input-group-btn">
                            <a target="_blank"
                               href="{{route('asistencia.curso.s03.index', [$curso_programado, 'tipo' => $tipo, 'pdf' => true])}}"
                               class="btn btn-primary" type="button"><i class="fa fa-print"> </i> Imprimir</a>
                        </span>
                    </div>
                </div>
            </div>
            <h3 class="panel-title">Formato de supervisión S03</h3>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table class="table table-bordered table-condensed" style="font-size: 11px">
                    <thead>
                    <tr>
                        <th colspan="2" rowspan="3" class="text-center">
                            <img src="/images/unasam-logo-bw.png" style="height: 90px">
                        </th>
                        <th class="text-center" colspan="29">FORMATO CONSOLIDADO DE CONTROL DE ASISTENCIA A CLASES</th>
                    </tr>
                    <tr>
                        <th style="text-align: right;" colspan="14">FACULTAD:</th>
                        <th colspan="15">{{$curso->escuela->facultad->nombre}}</th>
                    </tr>
                    <tr>
                        <th style="text-align: right;" colspan="14">DEPARTAMENTO ACADÉMICO:</th>
                        <th colspan="15">{{$curso->datoscurso->departamento->nombre}}</th>
                    </tr>
                    <tr>
                        <th class="bg-gray-dark" colspan="2">SEMESTRE {{$curso->Semestre}}</th>
                        <th colspan="29"></th>
                    </tr>
                    <tr>
                        <th colspan="2">DOCENTE:</th>
                        <td>{{utf8_encode($trabajador->NombreCompleto)}}</td>
                        <th rowspan="2"></th>
                        <th colspan="4">ASIGNATURA</th>
                        <td colspan="9">{{utf8_encode($curso->datoscurso->Nombre)}}</td>
                        <th colspan="2">ESCUELA</th>
                        <td colspan="12">{{strtoupper($curso->escuela->nombre)}}</td>
                    </tr>
                    <tr>
                        <th class="bg-gray-dark" colspan="2">DPTO. ACADEMICO</th>
                        <td>{{$curso->datoscurso->departamento->nombre}}</td>
                        <th colspan="4">CREDITOS</th>
                        <td>{{utf8_encode($curso->datoscurso->NumeroCreditos)}}</td>
                        <th colspan="3">TEORIA</th>
                        <td></td>
                        <th colspan="3">PRACTICA</th>
                        <td></td>
                        <th colspan="4">MATRICULADOS</th>
                        <td>{{$curso->Matriculado}}</td>
                        <th colspan="8">SESIONES PROGRAMADAS</th>
                        <td>{{$clases->count()}}</td>
                    </tr>
                    </thead>
                </table>
                <table class="table table-bordered table-condensed" style="font-size: 11px">
                    <thead>
                    <tr>
                        <th class="text-center bg-gray-dark" rowspan="2">N°</th>
                        <th class="text-center bg-gray-dark" rowspan="2">Código</th>
                        <th class="text-center bg-gray-dark" rowspan="2">Apellidos y Nombres</th>
                        @foreach($clases as $numero_semana=>$semana)
                            <th class="text-center bg-gray-dark" colspan="{{$semana->count()}}">{{$numero_semana}}</th>
                        @endforeach
                        <td class="text-center bg-gray-dark" colspan="4">TOTAL</td>
                    </tr>
                    <tr>
                        @foreach($clases as $semana)
                            @foreach($semana as $clase)
                                <th class="text-center bg-gray-dark">{{$clase->sesion}}</th>
                            @endforeach
                        @endforeach
                        <th class="text-center bg-gray-dark">P</th>
                        <th class="text-center bg-gray-dark">%</th>
                        <th class="text-center bg-gray-dark">A</th>
                        <th class="text-center bg-gray-dark">%</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($alumnos as $key=>$alumno)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td style="white-space: nowrap !important">{{$alumno->alumno}}</td>
                            <td style="white-space: nowrap !important">{{utf8_encode($alumno->NombreCompleto)}}</td>
                            <?php
                            $asistencias_por_alumno = 0;
                            $inasistencias_por_alumno = 0;
                            ?>
                            @foreach($clases as $semana)
                                @foreach($semana as $clase)
                                    <?php
                                    $asistencia = $clase->asistencias->whereLoose('alumno', $alumno->alumno)->first();
                                    if ($asistencia && $asistencia->estado == 1) {
                                        $asistencias_por_alumno++;
                                    }
                                    if ($asistencia && $asistencia->estado == 0) {
                                        $inasistencias_por_alumno++;
                                    }

                                    ?>
                                    <td class="text-center">
                                        <span data-original-title="Semana: {{$clase->numero_semana}}, Sesión: {{$clase->sesion}}"
                                              class="add-tooltip" data-toggle="tooltip">
                                            {{$asistencia?($asistencia->estado==1?'P':'A'):'-'}}
                                        </span>
                                    </td>
                                @endforeach
                            @endforeach
                            <td>{{$asistencias_por_alumno}}</td>
                            <td>{{round($asistencias_por_alumno*100/$clases->flatten()->count(),2)}}%</td>
                            <td>{{$inasistencias_por_alumno}}</td>
                            <td>{{round($inasistencias_por_alumno*100/$clases->flatten()->count(),2)}}%</td>
                        </tr>
                    @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
@endsection