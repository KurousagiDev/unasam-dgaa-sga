@extends('print.layout')
@section('content')
    <div>
        <table class="table table-bordered table-condensed" style="font-size: 11px">
            <thead>
            <tr>
                <th colspan="1" rowspan="3" class="text-center" width="15%">
                    <img src="{{ public_path() .'/images/logo_fras_lg.png'}}" style="height: 60px">
                </th>
                <th class="text-center" colspan="5">FORMATO DE CONTROL DE AVANCE ACADÉMICO</th>
                <th rowspan="3" class="text-center" width="15%">
                    <img src="{{ public_path() .'/images/logo_ogev_md.png'}}" style="height: 75px">
                </th>
            </tr>
            <tr>
                <th style="text-align: right;" colspan="3">FACULTAD:</th>
                <th colspan="2.5">{{$curso->escuela->facultad->nombre}}</th>
            </tr>
            <tr>
                <th style="text-align: right;" colspan="3">DEPARTAMENTO ACADÉMICO:</th>
                <th colspan="2.5">{{$curso->datoscurso->departamento->nombre}}</th>
            </tr>
            <tr>
                <th class="bg-gray-dark">SEMESTRE</th>
                <td class="bg-gray-dark" width="10%">{{$curso->Semestre}}</td>
                <td colspan="5"></td>
            </tr>
            <tr>
                <th>Docente</th>
                <td colspan="6">{{encode($trabajador->NombreCompleto)}}</td>
            </tr>
            <tr>
                <th>Asignatura</th>
                <td colspan="4" width="60%">{{encode($curso->datoscurso->Nombre)}}</td>
                <th>Créditos</th>
                <td>{{encode($curso->datoscurso->NumeroCreditos)}}</td>
            </tr>
            <tr>
                <th>Escuela</th>
                <td colspan="4" width="60%">{{strtoupper($curso->escuela->nombre)}}</td>
                <th>Grupo</th>
                <td>{{$curso->Seccion}} {{$curso->Grupo}}</td>
            </tr>
            <tr>
                <th>Facultad</th>
                <td colspan="4" width="60%">{{$curso->escuela->facultad->nombre}}</td>
                <th width="15%">Matriculados</th>
                <td width="15%">{{$curso->Matriculado}}</td>
            </tr>
            <tr>
                <th class="bg-gray-dark text-center" rowspan="2">Programación de asignatura</th>
                <th class="bg-gray-dark text-center" rowspan="2" colspan="2">Horas</th>
                <th class="bg-gray-dark text-center" rowspan="2" colspan="2">Ambiente académico</th>
                <th class="bg-gray-dark text-center" colspan="2">Horario</th>
            </tr>
            <tr>
                <th class="bg-gray-dark text-center">Día</th>
                <th class="bg-gray-dark text-center">Hora</th>
            </tr>
            @foreach ($cronogramas as $cronograma)
            @if (!!$cronograma && $cronograma->clases->count() > 0 && $cronograma->clases->first())
                <?php
                $clase = $cronograma->clases->first();
                ?>
                @if ($clase)
                <tr>
                    <td class="text-center">
                        {{ $cronograma->tipo_sesion == 'T' ? 'Teoría' : ($cronograma->tipo_sesion == 'P' ? 'Práctica' : 'Teoría-Práctica') }}</td>
                    <td class="text-center" colspan="2"
                        width="25%">
                        {{ Carbon::parse($clase->fecha_fin)->diffInHours(Carbon::parse($clase->fecha_inicio)) }}
                    </td>
                    <td class="text-center" colspan="2"
                        width="25%">{{ $clase->ambiente }}</td>
                    <td class="text-center">
                        <?php setLocale(LC_TIME, 'es_ES.utf8'); Carbon::setLocale('es_ES.utf8'); echo ucfirst(Carbon::parse($clase->fecha_inicio)->formatLocalized('%A'));?>
                    </td>
                    <td class="text-center">{{ Carbon::parse($clase->fecha_inicio)->format('h:i A') }}
                        - {{ Carbon::parse($clase->fecha_fin)->format('h:i A') }}</td>
                </tr>
                @endif
            @endif
        @endforeach
            </thead>
        </table>
        <table class="table table-bordered table-condensed" style="font-size: 11px">
            <thead>
            <tr>
                <th class="text-center" width="7%">Semana</th>
                <th class="text-center" width="7%">Sesión</th>
                <th class="text-center" width="7%">Grupo</th>
                <th class="text-center" width="7%">Horas</th>
                <th class="text-center" width="40%">Tema a desarrollar</th>
                <th class="text-center">Fecha</th>
                <th class="text-center">Firma</th>
            </tr>
            </thead>
            <tbody>
            @foreach($clases as $numero_semana=>$semanas)
                @foreach($semanas as $clase)
                    <tr>
                        @if(collect($semanas)->first()==$clase)
                            <td class="text-center" rowspan="{{count($semanas)}}">{{$numero_semana}}</td>
                        @endif
                        <th class="text-center">{{$clase->sesion}}
                        @if($clase->curso_programado->Grupo==null)
                            <th class="text-center"> Teoría <a href="#"
                                                               class="add-tooltip fa fa-info-circle fa-lg unselectable"
                                                               data-html="true"
                                                               data-title="<h4>Hora de clase</h4><p style='width:150px'> {{Carbon::parse($clase->fecha_inicio)->format('l')}}
                                                               {{Carbon::parse($clase->fecha_inicio)->format('H:i')}}-{{Carbon::parse($clase->fecha_fin)->format('H:i')}} </p>"
                                                               data-original-title="" title=""></a></th>
                        @else
                            <th class="text-center"> Grupo {{$clase->curso_programado->Grupo}}
                                <a href="#" class="add-tooltip fa fa-info-circle fa-lg unselectable"
                                   data-html="true"
                                   data-title="<h4>Hora de clase</h4><p style='width:150px'> <?php setLocale(LC_TIME, 'es_PE'); Carbon::setLocale('es'); echo Carbon::parse($clase->fecha_inicio)->format('l');?>
                                   {{Carbon::parse($clase->fecha_inicio)->format('H:i')}}-{{Carbon::parse($clase->fecha_fin)->format('H:i')}} </p>"
                                   data-original-title="" title=""></a></th>

                        @endif
                        <td class="text-center">{{Carbon::parse($clase->fecha_fin)->diffInHours(Carbon::parse($clase->fecha_inicio))}}</td>
                        <td class="text-center">{{encode($clase->tema)}} </td>
                        <td class="text-center"
                            width="10%">{{Carbon::parse($clase->fecha_inicio)->format('d/m/Y')}}{{starts_with($clase->estado,'SUS')?'(S)':(starts_with($clase->estado,'REP')?'(R)':'')}}</td>
                        <td></td>
                    </tr>
                @endforeach
            @endforeach
            </tbody>
        </table>
    </div>
@endsection