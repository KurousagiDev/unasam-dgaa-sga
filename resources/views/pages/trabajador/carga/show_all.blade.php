@extends('print.layout')

@section('title', 'Carga académica - ' . $trabajador->getId())

@section('content')
    @foreach($semestres as $semestre)
        <div class="container" style="page-break-after: always">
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
                    <h1>Carga académica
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
                    <h3>{{utf8_encode($trabajador->NombreCompleto)}}
                        <small>{{$trabajador->getId()}}</small>
                    </h3>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <p>
                        <strong>Departamento Académico: </strong>{{$trabajador->departamento->nombre}}
                    </p>
                </div>
            </div>
            <hr>
            <?php
            $codigo = '';
            $totalHT = 0;
            $totalHP = 0;
            $counter = 0;
            $paso = True;
            $docente = '------';
            $contadorDocente = 0;
            ?>
            @if(!is_null($semestre->carga))
                @foreach($semestre->carga as $row)
                    <?php
                    $contadorDocente++;
                    //para separar la carga por cada docente
                    if ($contadorDocente == 1 or ($contadorDocente >= 2 and $docente != $row->trabajador)) {
                    if ($contadorDocente != 1) {
                    ?>
                    <table class="table table-condensed table-bordered">
                        <tr>
                            <td colspan='8'></td>
                            <td class='rightText bold'>{{$totalHT}}</td>
                            <td class='rightText bold'>{{$totalHP}}</td>
                        </tr>
                        <tr>
                            <td colspan='5'></td>
                            <td class="bold" colspan='3'>TOTAL</td>
                            <td class='bold' colspan="2" style="text-align:center">{{$totalHT+$totalHP}}</td>

                        </tr>
                    </table>
                    <br>
                    <?php
                    }
                    $codigo = '';
                    $totalHT = 0;
                    $totalHP = 0;
                    $counter = 0;
                    $paso = True;
                    $docente = $row->trabajador;
                    ?>
                    <table class="table table-condensed table-bordered">
                        <tr>
                            <th style='width:80px'>Cod</th>
                            <th>Curso</th>
                            <th>Cre</th>
                            <th>Cic</th>
                            <th>Escuela</th>
                            <th>Matr</th>
                            <th>SecT</th>
                            <th>SecP</th>
                            <th>HT</th>
                            <th>HP</th>
                        </tr>
                        <?php
                        }
                        $counter++;
                        $totalHT += $row->horasteoria;
                        $totalHP += $row->horaspractica;
                        if ($counter == 1) {
                            $codigo = $row->codigo;
                            $paso = False;
                        }
                        if ($counter >= 2 and $codigo != $row->codigo) {
                            $paso = False;
                            $codigo = $row->codigo;
                        } else {
                            $paso = true;
                            if ($counter == 1)
                                $paso = False;
                        }
                        ?>
                        @if(!$paso)
                            <tr>
                                <td>{{$row->curricula.' '.$row->curso}}</td>
                                <td>{{utf8_encode($row->nombre)}}</td>
                                <td class='rightText'>{{$row->numerocreditos}}</td>
                                <td class='rightText'>{{$row->ciclo}}</td>
                                <td>{{utf8_encode($row->escuelita)}}</td>
                                @if(!is_null($row->tipito))
                                    <td class='rightText'>{{$row->matri}}</td>
                                @else
                                    <td class='rightText'>{{$row->matriculados}}</td>
                                @endif
                                <td class='rightText'>{{$row->seccion}}</td>
                                <td class='rightText'>{{$row->grupo}}</td>
                                <td class='rightText'>{{$row->horasteoria}}</td>
                                <td class='rightText'>{{$row->horaspractica}}</td>
                            </tr>
                        @else
                            <tr>
                                <td colspan="5"></td>
                                @if(!is_null($row->tipito))
                                    <td class='rightText'>{{$row->matri}}</td>
                                @else
                                    <td class='rightText'>{{$row->matriculados}}</td>
                                @endif
                                <td class='rightText'>{{$row->seccion}}</td>
                                <td class='rightText'>{{$row->grupo}}</td>
                                <td class='rightText'>{{$row->horasteoria}}</td>
                                <td class='rightText'>{{$row->horaspractica}}</td>
                            </tr>
                        @endif

                        @endforeach
                        <tr>
                            <td colspan='8'></td>
                            <td class='rightText bold'>{{$totalHT}}</td>
                            <td class='rightText bold'>{{$totalHP}}</td>
                        </tr>
                        <tr>
                            <td colspan='5'></td>
                            <td class="bold" colspan='3'>TOTAL</td>
                            <td class='bold' colspan="2" style="text-align:center">{{$totalHT+$totalHP}}</td>

                        </tr>
                    </table>
                    <br>
                    @endif
        </div>
    @endforeach
@endsection
@section('css')
    <style>
        td, th {
            border-color: #7f7f7f !important;
        }
    </style>
@endsection