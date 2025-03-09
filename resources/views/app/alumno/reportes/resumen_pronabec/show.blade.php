@extends('print.layout')

@section('title', 'Reporte de inasistencias - ' . $alumno->getId())

@section('content')
    <div class="container">
        @include('auth._header')
        <div class="row">
            <div class="col-xs-8">
                <h2>Reporte de cursos matriculados
                    <small>{{ $semestre }}</small>
                </h2>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right" style="font-size: 9px">
                    {{ Carbon::now() }}
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-xs-8">
                <h4>{{ $alumno->NombreCompleto }}
                    <small>{{ $alumno->getId() }}</small>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-6">
                <p>
                    <strong>Escuela: </strong>{{ $alumno->escuela->nombre }}
                </p>
            </div>
            <div class="col-xs-2">
                <p><strong>Currícula: </strong>{{ $alumno->Curricula }}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>Cursos</h4>
            </div>
        </div>
        
        <div class="row">
            <div class="col-xs-12">
                @if(count($cursos_matriculados) > 0)
                    <div class="alert alert-info">
                        <p>El alumno tiene cursos matriculados en el semestre {{$semestre}}.</p>  
                    </div>
                @else
                    <div class="alert alert-warning">
                        <p>El alumno <b>NO</b> tiene cursos matriculados en el semestre {{$semestre}}.</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
                <table class="table table-bordered table-condensed" width="100%" style="font-size: 12px">
                    <thead>
                        <tr>
                            <th>N{{ user()->administrador() ? '-' : '°' }}</th>
                            <th>Curso</th>
                            <th width="5%" class="text-center">Grupo</th>
                            <th width="5%" class="text-center">Ciclo</th>
                            <th width="5%" class="text-center">Créditos</th>
                            <th width="5%" class="text-center">Vez</th>
                            <th width="5%" class="text-center">Promedio</th>
                            <th width="5%" class="text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cursos_matriculados as $key => $curso)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td style="white-space: nowrap">
                                    {{ $curso->nombre }} <br><small>{{ $curso->curricula }} {{ $curso->codigo }}</small>
                                    <div class="text-muted" style="float: right; font-size: 10px">{{ $curso->fecha_creacion }}</div>
                                </td>
                                <td class="text-center">{{ $curso->seccion }} - {{ $curso->grupo }}</td>
                                <td class="text-center">{{ $curso->ciclo->romano }}</td>
                                <td class="text-center">{{ $curso->numero_creditos }}</td>
                                <td class="text-center">{{ $curso->veces }}</td>
                                <td class="text-center">{{ $curso->nota }}</td>
                                <td class="text-center">
                                    @if($curso->nota >= 11)
                                        <span class="label label-success">Aprobado</span>
                                    @else
                                        <span class="label label-danger">Desaprobado</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h2>Reporte de inasistencias
                    <small>{{ $semestre }}</small>
                </h2>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right" style="font-size: 9px">
                    {{ Carbon::now() }}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
               Si el curso tiene más de 30% de inasistencias, se mostrará en color rojo e indica que el alumno queda inhabilitado del curso.
               La fecha de corte es la 5ta semana de clases del semestre {{$semestre}}.
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed" width="100%" style="font-size: 12px">
                    <thead>
                        <tr>
                            <th>N</th>
                            <th>Curso</th>
                            <th width="5%" class="text-center">Sesiones totales</th>
                            <th width="5%" class="text-center">Sesiones efectivas</th>
                            <th width="5%" class="text-center">Inasistencias</th>
                            <th width="5%" class="text-center">Porcentaje <br> de inasistencias</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cursos_asistencia as $key => $curso)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td style="white-space: nowrap">
                                    {{ $curso->Curso }} <br><small>{{ $curso->Curricula }} {{ $curso->Codigo }}</small>
                                </td>
                                <td class="text-center">{{ $curso->sesiones }}</td>
                                <td class="text-center">{{ $curso->efectivas }}</td>
                                <td class="text-center">{{ $curso->inasistencias }}</td>
                                <td class="text-center {{$curso->porcentaje >= 30?'text-danger':''}}">{{ number_format($curso->porcentaje,2) }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-8">
                <h2>Reserva de matrícula
                </h2>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                @if(count($reserva) > 0)
                <div class="alert alert-warning">
                    <strong>Reserva de matrícula</strong>
                    <p>El alumno tiene una reserva de matrícula.</p>
                </div>
                @else
                <div class="alert alert-info">
                    <strong>Sin reserva de matrícula</strong>
                    <p>El alumno <b>NO</b> tiene una reserva de matrícula para el ciclo actual.</p>
                 </div>
                 @endif
            </div>
        </div>
         @if(count($reserva) > 0)
         @foreach ($reserva as $r)
        <div class="row">
            <div class="col-xs-12">
               <h5><b>{{$r->numero_resolucion}}</b></h5>
               <h6>{{$r->descripcion}}</h6>
            </div>
        </div>
        @endforeach
        @endif
        <div class="row">
            <div class="col-xs-8">
                <h2>Retiro de matrícula
                </h2>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                @if(count($retiro) > 0)
                <div class="alert alert-warning">
                    <strong>Retiro de matrícula</strong>
                    <p>El alumno tiene un retiro de semestre.</p>
                </div>
                @else
                <div class="alert alert-info">
                    <strong>Sin retiro de matrícula</strong>
                    <p>El alumno <b>NO</b> tiene un retiro de semestre. </p>
                 </div>
                 @endif
            </div>
        </div>
        
        <div class="row">
            <div class="col-xs-8">
                <h2>Detalle de asistencias
                    <small>{{ $semestre }}</small>
                </h2>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right" style="font-size: 9px">
                    {{ Carbon::now() }}
                </div>
            </div>
        </div>
            @foreach ($cursos_detalle_asistencia as $curso)
                <div class="row">
                    <div class="col-md-12">
                        <h4>{{ $curso->curso->Nombre }}</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                            <table class="table table-bordered table-condensed" style="font-size: 9px">
                                <thead>
                                    <tr>
                                        <th class="text-center bg-gray-dark centrar" width="10%">Semanas</th>
                                        @foreach ($curso->sesiones->sortBy('numero_semana')->groupBy('numero_semana') as $semana => $sesiones)
                                            <th class="text-center bg-gray-dark" colspan="{{ $sesiones->count() }}">
                                                {{ $semana }}</th>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <th class="text-center bg-gray-dark centrar">Sesiones</th>
                                        @foreach ($curso->sesiones->sortBy('numero_semana')->groupBy('numero_semana') as $semana => $sesiones)
                                            @foreach ($sesiones->sortBy('clase_id') as $sesion)
                                                <th class="text-center bg-gray-dark">
                                                    {{ $sesion->numero_sesion }} </th>
                                            @endforeach
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px">Asistencias</td>
                                        @foreach ($curso->sesiones->sortBy('numero_semana')->groupBy('numero_semana') as $semana => $sesiones)
                                            @foreach ($sesiones->sortBy('clase_id') as $sesion)
                                                <td class="text-center">
                                                    @if ($curso->inasistencias->whereLoose('clase_id', $sesion->clase_id)->whereLoose('Rendimiento', $curso->Rendimiento)->first())
                                                        @if ($curso->inasistencias->whereLoose('clase_id', $sesion->clase_id)->whereLoose('Rendimiento', $curso->Rendimiento)->first()->estado == '-')
                                                            -
                                                        @else
                                                            @if ($curso->inasistencias->whereLoose('clase_id', $sesion->clase_id)->whereLoose('Rendimiento', $curso->Rendimiento)->first()->estado == 'P')
                                                                <span class="text-mint">
                                                                    P
                                                                </span>
                                                            @else
                                                                <span class="text-danger">
                                                                    A
                                                                </span>
                                                            @endif
                                                        @endif
                                                    @endif
                                                </td>
                                            @endforeach
                                        @endforeach
                                    </tr>
                                </tbody>
                            </table>
                    </div>
                </div>
            @endforeach
    </div>
@endsection
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !important;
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
