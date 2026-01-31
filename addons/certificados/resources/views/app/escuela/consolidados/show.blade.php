@extends('print.layout')

@section('title', 'Consolidado de notas - ' . $alumno->getId() . ' - ' . $semestre->Semestre)

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-8">
                <h1>Consolidado de notas - {{$tipo == 'aprobados' ? 'Aprobados' : 'Histórico'}}
                    <small>{{$semestre->Semestre}}</small>
                </h1>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <div class="row">
                    <div class="col-xs-12">
                        <h3>{{$alumno->NombreCompleto}}
                            <small>{{$alumno->getId()}}</small>
                        </h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-6">
                        <p>
                            <strong>Escuela: </strong>{{$alumno->escuela->nombre}}
                        </p>
                    </div>
                    <div class="col-xs-6">
                        <p><strong>Currícula: </strong>{{$alumno->Curricula}}</p>
                    </div>
                </div>
            </div>
            <div class="col-xs-4 pad-no mar-no text-right">
                <div style="margin-bottom: 0">{!! QrCode::errorCorrection('L')->margin(0)->size(115)->generate(config('app.url').'/constancias/verificar/'.$constancia->uuid) !!}</div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>Cursos</h4>
            </div>
        </div>
        <div class="row">
            <table style="width:100%" class="table table-bordered table-condensed">
                <tr class="border-top-bottom">
                    <th style='width:80px' class="leftText">Semestre</th>
                    <th class='leftText'>Código</th>
                    <th style='width:30px'>TC</th>
                    <th>Nombre del Curso</th>
                    <th style='width:30px'>Cred</th>
                    <th style='width:30px'>Nota</th>
                </tr>
                @if(!empty($cursos) && count($cursos) > 0)
                    @php
                        $totalCreditos = 0;
                        $totalCreditosAprobados = 0;
                        $totalCreditosSemestre = 0;
                        $totalCreditosSemestreAprobados = 0;
                        $totalSemestre = 0;
                        $totalPromedio = 0;
                        $contador = 0;
                        $semestre_index = '';
                    @endphp
                    @foreach($cursos as $key => $curso)
                        @php
                            $contador++;
                            $totalPromedio += $curso->numerocreditos * $curso->promedio;
                            $totalCreditos += $curso->numerocreditos;
                            if ($curso->promedio >= 11) {
                                $totalCreditosAprobados += $curso->numerocreditos;
                            }
                        @endphp
                        @if($contador == 1)
                            @php
                                $semestre_index = $curso->semestre;
                            @endphp
                            <tr style='page-break-inside: avoid'>
                                <td colspan='6'>{{$curso->semestre}}, Escuela: {{encode($curso->escuelita)}}</td>
                            </tr>
                        @endif
                        @if($contador >= 2 && $semestre_index != $curso->semestre)
                            @php
                                $semestre_index = $curso->semestre;
                                $promedioSemestre = $totalCreditosSemestre == 0 ? 0 : round($totalSemestre / $totalCreditosSemestre, 2);
                            @endphp
                            <tr class='border-top-bottom'>
                                <td colspan='6'>
                                    <b>Total Cred: {{$totalCreditosSemestre}}</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <b>Total Cred. Aprob: {{$totalCreditosSemestreAprobados}}</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <b>Promedio Aprob: {{$promedioSemestre}}</b>
                                </td>
                            </tr>
                            <tr style='page-break-inside: avoid'>
                                <td colspan='6'>{{$curso->semestre}}, Escuela: {{encode($curso->escuelita)}}</td>
                            </tr>
                            @php
                                $totalSemestre = $curso->numerocreditos * $curso->promedio;
                                $totalCreditosSemestre = $curso->numerocreditos;
                                $totalCreditosSemestreAprobados = ($curso->promedio >= 11) ? $curso->numerocreditos : 0;
                            @endphp
                        @else
                            @php
                                $totalCreditosSemestre += $curso->numerocreditos;
                                $totalSemestre += $curso->numerocreditos * $curso->promedio;
                                if ($curso->promedio >= 11) {
                                    $totalCreditosSemestreAprobados += $curso->numerocreditos;
                                }
                            @endphp
                        @endif
                        <tr style='page-break-inside: avoid'>
                            <td></td>
                            <td>{{$curso->curriculax}} &nbsp; {{$curso->codigo}}</td>
                            <td class='centerText'>{{$curso->tipocurso}}</td>
                            <td>{{encode($curso->nombre)}}</td>
                            <td class='centerText'>{{$curso->numerocreditos}}</td>
                            <td class='centerText'>{{$curso->promedio}}</td>
                        </tr>
                    @endforeach
                    @php
                        $promedioSemestre = $totalCreditosSemestre == 0 ? 0 : round($totalSemestre / $totalCreditosSemestre, 2);
                        $promedioPonderado = $totalCreditos == 0 ? 0 : round($totalPromedio / $totalCreditos, 2);
                    @endphp
                    <tr class='border-top-bottom'>
                        <td colspan='6'>
                            <b>Total Cred: {{$totalCreditosSemestre}}</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <b>Total Cred. Aprob: {{$totalCreditosSemestreAprobados}}</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <b>Promedio Aprob: {{$promedioSemestre}}</b>
                        </td>
                    </tr>
                    <tr style='page-break-inside: avoid'>
                        <td colspan='3'><b>Total de Créditos: </b></td>
                        <td colspan='3'><b>{{$totalCreditos}}</b></td>
                    </tr>
                    <tr style='page-break-inside: avoid'>
                        <td colspan='3'><b>Total de Créditos Aprobados: </b></td>
                        <td colspan='3'><b>{{$totalCreditosAprobados}}</b></td>
                    </tr>
                    <tr style='page-break-inside: avoid'>
                        <td colspan='3'><b>Promedio Ponderado Acumulado: </b></td>
                        <td colspan='3'><b>{{$promedioPonderado}}</b></td>
                    </tr>
                @endif
            </table>
        </div>
        @if ($constancia && $constancia->uuid)
            <div class="row" style="margin-top: 30px; page-break-inside: avoid !important">
                <div class="col-xs-8" style="font-size: 10px; margin-top: 20px">
                    <p class="text-muted"><b> Puede verificar la validez de esta constancia en la siguiente url: </b>
                        <br>
                        <span class="text-muted">{{ config('app.url') . '/constancias/verificar/' . $constancia->uuid }}</span>
                    </p>
                    <p class="text-muted">
                        Este documento es válido para el trámite digital del certificado de estudios.
                        <br>
                        Generado el <b>{{ Carbon::now()->format('d/m/Y h:i A') }}</b> por <b>{{ user()->NombreCompleto ?? user()->getId() }}</b>.
                    </p>
                </div>
                <div class="col-xs-4 text-right" style="margin-top: 20px">
                    {!! QrCode::errorCorrection('M')->margin(0)->size(140)->generate(config('app.url') . '/constancias/verificar/' . $constancia->uuid) !!}
                </div>
            </div>
        @endif
    </div>
@endsection
