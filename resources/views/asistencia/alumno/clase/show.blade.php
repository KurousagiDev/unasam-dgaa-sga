@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Reporte de asistencias</h1>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Reporte de asistencias
                        <small>{{$semestre->Semestre}}</small>
                    </h3>
                </div>
                <div class="panel-body">
                    @foreach($cursos as $curso)
                        <h4>{{$curso->datoscurso->Nombre}}</h4>
                        @if($curso->alumnos->count() > 0)
                            <div class="row table-responsive">
                                <table class="table table-bordered table-condensed" style="font-size: 11px">
                                    <thead>
                                    <tr>
                                        <th class="text-center bg-gray-dark" rowspan="2">N°</th>
                                        <th class="text-center bg-gray-dark" rowspan="2">Código</th>
                                        <th class="text-center bg-gray-dark" rowspan="2">Apellidos y Nombres</th>
                                        @foreach($curso->clases as $numero_semana=>$semana)
                                            <th class="text-center bg-gray-dark"
                                                colspan="{{$semana->count()}}">{{$numero_semana}}</th>
                                        @endforeach
                                        <td class="text-center bg-gray-dark" colspan="4">TOTAL</td>
                                    </tr>
                                    <tr>
                                        @foreach($curso->clases as $semana)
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
                                    @foreach($curso->alumnos as $key=>$alumno)
                                        <tr>
                                            <td>{{$key+1}}</td>
                                            <td style="white-space: nowrap !important">{{$alumno->alumno}}</td>
                                            <td style="white-space: nowrap !important">{{utf8_encode($alumno->NombreCompleto)}}</td>
                                            <?php
                                            $asistencias_por_alumno = 0;
                                            $inasistencias_por_alumno = 0;
                                            ?>
                                            @foreach($curso->clases as $semana)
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
                                            <td>{{round($asistencias_por_alumno*100/$curso->clases->flatten()->count(),2)}}
                                                %
                                            </td>
                                            <td>{{$inasistencias_por_alumno}}</td>
                                            <td>{{round($inasistencias_por_alumno*100/$curso->clases->flatten()->count(),2)}}
                                                %
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>

                                </table>

                            </div>
                        @else
                            <div class="row">

                                <div class="col-md-5">
                                    <div class="alert alert-info">
                                        No hay registros de asistencias en este curso
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>

@endsection