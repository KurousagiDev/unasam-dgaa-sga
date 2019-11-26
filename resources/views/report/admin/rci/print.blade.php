@extends('print.layout')

@section('title', 'RCI en bloque')

@section('content')
    @foreach($alumnos as $alumno)
        <div class="container">
            @include('auth._header')
            <div class="row">
                <div class="col-xs-8">
                    <h1>Record Curricular Integral</h1>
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
                    <h3>{{$alumno->NombreCompleto}}
                        <small>{{$alumno->getId()}}</small>
                    </h3>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <strong>Escuela: </strong>{{$alumno->escuela->nombre}}
                    </p>
                </div>
                <div class="col-xs-4">
                    <p><strong>Currícula: </strong>{{$alumno->Curricula}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    <h4>Cursos</h4>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    <table class="table table-bordered table-condensed" width="100%">
                        <thead>
                        <tr style="page-break-inside: avoid">
                            <th>CODIGO</th>
                            <th>NOMBRE DE LA ASIGNATURA</th>
                            <th>Tipo</th>
                            <th>Cre.</th>
                            <th>Con</th>
                            <th>Sem</th>
                            <th>Prom</th>
                            <th>TA</th>
                        </tr>
                        </thead>
                        <tbody>
                        {{--!Quitar PHP--}}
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
                        {{--Quitar PHP!--}}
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

                            @if ($ciclo != $curso->ciclo || $contador == 1)
                                <?php $ciclo = $curso->ciclo ?>
                                {{--Quitar PHP!--}}
                                <tr style="page-break-inside: avoid">
                                    <td class="text-bold">{{$curso->ciclo}} ciclo</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            @endif
                            <tr style="page-break-inside: avoid">
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->curso}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->nombre}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->tipocurso}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->numerocreditos}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->condicion}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->semestre}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->promedio}}</td>
                                <td style="padding-bottom: 0px;padding-top: 0px;">{{$curso->tipoaprobado}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="3" class="text-bold">TOTAL CRE. OBLIGATORIOS APROBADOS :</td>
                            <td>{{$totalCredObligatoriosAprob}}/{{$totalCredObligatorios}}</td>
                            <td colspan="3" class="text-bold">PROMEDIO PONDERADO SEM. ANTERIOR :</td>
                            <td>{{round($promedioSemestreAnterior, 2)}}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-bold">TOTAL CRE. ELECTIVOS APROBADOS :</td>
                            <td>{{$totalCredElectivosAprob}}/{{$totalCredElectivos}}</td>
                            <td colspan="3" class="text-bold">PROMEDIO PONDERADO (Cur. {{$alumno->Curricula}}):</td>
                            <td>{{round($promedioAcumulado, 2)}}</td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
@endsection
@section('css')
    <style>
        .container {
            page-break-after: always;
        }
    </style>
@endsection