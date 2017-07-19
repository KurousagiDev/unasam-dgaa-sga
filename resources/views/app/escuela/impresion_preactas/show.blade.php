@extends('print.layout')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-4">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="200px" height="50px" alt="Unasam">
            </div>
            <div class="col-xs-4 text-center">
                <h3><small>Universidad Nacional</small> <br> Santiago Antúnez de Mayolo</h3>
            </div>
            <div class="col-xs-4">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row" style="page-break-after: always">
            @if(!is_null($alumnos))
                @foreach($alumnos as $k=>$alumno)
                    @if($k==0 or ($k+1)==21 or ($k+1)==41 or ($k+1)==61 or ($k+1)==81)
                        <br>
                        <table class="" style="width:50%; border: 0">
                            <tr>
                                <td style='width:10%'><b>Sede: </b></td>
                                <td>Huaraz &nbsp;&nbsp;<b>Semestre: </b>{{$curso->Semestre}}</td>
                                <td> {{Carbon::now()}}</td>
                            </tr>
                            <tr>
                                <td><b>Escuela: </b></td>
                                <td>{{$escuela->nombre}}</td>
                                <td> {{user()->getId()}}</td>
                            </tr>
                            <tr>
                                <td><b>Curso: </b></td>
                                <td colspan="2">{{$curso->datoscurso->Nombre}}&nbsp;&nbsp;<b>Grupo: </b>{{$curso->Seccion}}</td>
                            </tr>
                            <tr>
                                <td><b>Docente: </b></td>
                                <td colspan="2">{{utf8_encode($docente->NombreCompleto)}}</td>
                            </tr>
                        </table>
                        <br>
                        <table class="table table-bordered table-condensed" style="width:100%; font-size: 10px">
                            <tr>
                                <th rowspan="2" style="width:15px">Nr</th>
                                <th rowspan="2" style="width:80px">Código</th>
                                <th rowspan="2" style="width:420px">Apellidos y Nombres</th>
                                <th colspan="6">Práctica<br>Calificada</th>
                                <th rowspan="2" style="width:35px">PP</th>
                                <th colspan="4">Trabajos</th>
                                <th rowspan="2" style="width:35px">PT</th>
                                <th colspan="6">Laboratorio</th>
                                <th rowspan="2" style="width:35px">PL</th>
                                <th colspan="3">Exámenes</th>
                                <th rowspan="2" style="width:40px">PF</th>
                                <th rowspan="2" style="width:40px">APL</th>
                            </tr>
                            <tr>
                                <td style="width:20px;text-align: center">P1</td>
                                <td style="width:20px;text-align: center">P2</td>
                                <td style="width:20px;text-align: center">P3</td>
                                <td style="width:20px;text-align: center">P4</td>
                                <td style="width:20px;text-align: center">P5</td>
                                <td style="width:20px;text-align: center">P6</td>
                                <td style="width:20px;text-align: center">T1</td>
                                <td style="width:20px;text-align: center">T2</td>
                                <td style="width:20px;text-align: center">T3</td>
                                <td style="width:20px;text-align: center">T4</td>
                                <!--  <td style="width:20px;text-align: center">T5</td>-->
                                <td style="width:20px;text-align: center">L1</td>
                                <td style="width:20px;text-align: center">L2</td>
                                <td style="width:20px;text-align: center">L3</td>
                                <td style="width:20px;text-align: center">L4</td>
                                <td style="width:20px;text-align: center">L5</td>
                                <td style="width:20px;text-align: center">L6</td>
                                <td style="width:35px;text-align: center">EP</td>
                                <td style="width:35px;text-align: center">EF</td>
                                <td style="width:35px;text-align: center">ES</td>
                            </tr>
                            @endif
                            <tr>
                                <td align="right">{{($k+1)}}</td>
                                <td align="center">{{($alumno->alumno)}}</td>
                                <td>{{(utf8_encode($alumno->nombres))}}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <!--<td></td>-->
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <!--para 4 páginas -->
                            @if(($k+1)==20 or ($k+1)==40 or ($k+1)==60 or ($k+1)==80)
                        </table>
                        <table class="" style="width:100%;">
                            <tr>
                                <td style="width:650px;text-align: center"></td>
                                <td rowspan="4" style="width:220px;text-align: center"><br>
                                    <br><br>______________________________________<br>
                                    {{utf8_encode($docente->NombreCompleto)}}
                                </td>
                            </tr>
                        </table>
                        <div style="page-break-before: always"></div>
                    @endif
                @endforeach
            @endif

            <br>
            <table class="table table-bordered table-condensed" style="width:100%;">
                <tr>
                    <td class="text-bold" style="width:117px;text-align: center" rowspan="4">INFORMACIÓN<br>ESTADÍSTICA
                    </td>
                    <td class="text-bold" style="width:126px;text-align: center">DESCRIPCIÓN</td>
                    <td class="text-bold" style="width:69px;text-align: center">Cantidad</td>
                    <td class="text-bold" style="width:22px;text-align: center">%</td>
                    <td class="text-bold" style="width:275px;text-align: center" rowspan="4">FÓRMULA<br><br><br><br>
                    </td>
                    <td class="text-bold" style="width:259px;text-align: center" rowspan="4"><br>
                        <br><br>______________________________________<br>
                        {{utf8_encode($docente->NombreCompleto)}}
                    </td>
                </tr>
                <tr>
                    <td>Matriculados</td>
                    <td style="text-align: center">{{isset($k)?($k+1):0}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Aprobados</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>Desaprobados</td>
                    <td></td>
                    <td></td>
                </tr>
            </table>
            <br>
        </div>
    </div>

@endsection
@section('css')
    <style>
        td, th {
            vertical-align: middle !important;
        }
    </style>
@endsection