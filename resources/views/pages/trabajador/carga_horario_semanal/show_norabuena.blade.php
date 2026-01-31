@extends('print.layout')

@section('title', 'Carga y Horario Semanal - Dr. Norabuena - ' . $semestre->Semestre)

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
                <h1>Carga y Horario Semanal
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
                <h3>NORABUENA PENADILLO RAFAEL MARCOS
                    <small>NORABUENA</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <strong>Departamento Académico: </strong>MEDICINA HUMANA
                </p>
            </div>
        </div>
        <hr>

        {{-- Tabla de Carga Académica --}}
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-condensed table-bordered" style="border-color: #7f7f7f;">
                    <thead>
                        <tr>
                            <th colspan="11" style="border-color: #7f7f7f; text-align: center;">
                                Carga académica <span class="text-right pull-right">AÑO Y SEMESTRE ACADEMICO: {{$semestre->Semestre}}</span>
                            </th>
                        </tr>
                        <tr>
                            <th width="3%" style="border-color: #7f7f7f;">N°</th>
                            <th width="5%" style="border-color: #7f7f7f;"></th>
                            <th style="border-color: #7f7f7f;">Cursos</th>
                            <th width="5%" style="border-color: #7f7f7f;">Cred.</th>
                            <th width="5%" style="border-color: #7f7f7f;">Ciclo</th>
                            <th style="border-color: #7f7f7f;">Escuela</th>
                            <th width="5%" style="border-color: #7f7f7f;">Sec.</th>
                            <th width="4%" style="border-color: #7f7f7f;">Grup.</th>
                            <th width="4%" style="border-color: #7f7f7f;">HT</th>
                            <th width="6%" style="border-color: #7f7f7f;">HP</th>
                            <th width="4%" style="border-color: #7f7f7f;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Anatomía Humana --}}
                        <tr>
                            <td style="border-color: #7f7f7f;">01</td>
                            <td style="background:#CC99FF; border-color: #7f7f7f;"></td>
                            <td style="border-color: #7f7f7f;">Anatomía Humana</td>
                            <td class="text-center" style="border-color: #7f7f7f;">8</td>
                            <td class="text-center" style="border-color: #7f7f7f;">I</td>
                            <td style="border-color: #7f7f7f;">MEDICINA HUMANA</td>
                            <td class="text-center" style="border-color: #7f7f7f;">A</td>
                            <td class="text-center" style="border-color: #7f7f7f;">--</td>
                            <td class="text-center" style="border-color: #7f7f7f;">6</td>
                            <td class="text-center" style="border-color: #7f7f7f;">32</td>
                            <td class="text-center" style="border-color: #7f7f7f;">38</td>
                        </tr>
                        {{-- Histología Humana --}}
                        <tr>
                            <td style="border-color: #7f7f7f;">02</td>
                            <td style="background:#FF99FF; border-color: #7f7f7f;"></td>
                            <td style="border-color: #7f7f7f;">Histología Humana</td>
                            <td class="text-center" style="border-color: #7f7f7f;">6</td>
                            <td class="text-center" style="border-color: #7f7f7f;">I</td>
                            <td style="border-color: #7f7f7f;">MEDICINA HUMANA</td>
                            <td class="text-center" style="border-color: #7f7f7f;">A</td>
                            <td class="text-center" style="border-color: #7f7f7f;">--</td>
                            <td class="text-center" style="border-color: #7f7f7f;">16</td>
                            <td class="text-center" style="border-color: #7f7f7f;">--</td>
                            <td class="text-center" style="border-color: #7f7f7f;">16</td>
                        </tr>
                        <tr>
                            <td colspan="10" class="text-right text-bold" style="border-color: #7f7f7f;">Total de horas asignadas:</td>
                            <td class="text-center" style="border-color: #7f7f7f;"><strong>54</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- SEMANA 1 --}}
        <div style="page-break-inside: avoid; margin-top: 30px;">
            <h2 class="text-center" style="margin-bottom: 15px; background-color: #f0f0f0; padding: 10px;">SEMANA 1</h2>
            
            <table class="table table-bordered table-condensed" style="border-color: #7f7f7f; font-size: 12px;">
                <thead>
                    <tr>
                        <th class="text-center" style="border-color: #7f7f7f; width:100px"><b>Hora</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Lunes</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Martes</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Miércoles</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Jueves</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Viernes</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Sábado</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Domingo</b></th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">7am-8am</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">8am-9am</td><td rowspan="2" class="text-center" style="background: #CC99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Anatomía Humana (T) (S 301)</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">9am-10am</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">10am-11am</td><td style="border-color: #7f7f7f;"></td><td rowspan="2" class="text-center" style="background: #FF99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Histología Humana (T) (S 301)</td><td style="border-color: #7f7f7f;"></td><td rowspan="2" class="text-center" style="background: #FF99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Histología Humana (T) (S 301)</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">11am-12m</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">12m-1pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">1pm-2pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">2pm-3pm</td><td rowspan="4" class="text-center" style="background: #CC99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Anatomía Humana (P) (S 702)</td><td style="border-color: #7f7f7f;"></td><td rowspan="4" class="text-center" style="background: #CC99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Anatomía Humana (P) (S 702)</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">3pm-4pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">4pm-5pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">5pm-6pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">6pm-7pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">7pm-8pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">8pm-9pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                </tbody>
            </table>
        </div>

        {{-- SEMANA 2 --}}
        <div style="page-break-inside: avoid; margin-top: 30px;">
            <h2 class="text-center" style="margin-bottom: 15px; background-color: #f0f0f0; padding: 10px;">SEMANA 2</h2>
            
            <table class="table table-bordered table-condensed" style="border-color: #7f7f7f; font-size: 12px;">
                <thead>
                    <tr>
                        <th class="text-center" style="border-color: #7f7f7f; width:100px"><b>Hora</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Lunes</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Martes</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Miércoles</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Jueves</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Viernes</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Sábado</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Domingo</b></th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">7am-8am</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">8am-9am</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td rowspan="2" class="text-center" style="background: #CC99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Anatomía Humana (T) (S 301)</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">9am-10am</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">10am-11am</td><td style="border-color: #7f7f7f;"></td><td rowspan="2" class="text-center" style="background: #FF99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Histología Humana (T) (S 301)</td><td style="border-color: #7f7f7f;"></td><td rowspan="2" class="text-center" style="background: #FF99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Histología Humana (T) (S 301)</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">11am-12m</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">12m-1pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">1pm-2pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">2pm-3pm</td><td rowspan="4" class="text-center" style="background: #CC99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Anatomía Humana (P) (S 702)</td><td style="border-color: #7f7f7f;"></td><td rowspan="4" class="text-center" style="background: #CC99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Anatomía Humana (P) (S 702)</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">3pm-4pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">4pm-5pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">5pm-6pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">6pm-7pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">7pm-8pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">8pm-9pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                </tbody>
            </table>
        </div>

        {{-- SEMANA 3 --}}
        <div style="page-break-inside: avoid; margin-top: 30px;">
            <h2 class="text-center" style="margin-bottom: 15px; background-color: #f0f0f0; padding: 10px;">SEMANA 3</h2>
            
            <table class="table table-bordered table-condensed" style="border-color: #7f7f7f; font-size: 12px;">
                <thead>
                    <tr>
                        <th class="text-center" style="border-color: #7f7f7f; width:100px"><b>Hora</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Lunes</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Martes</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Miércoles</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Jueves</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Viernes</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Sábado</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Domingo</b></th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">7am-8am</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">8am-9am</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td rowspan="2" class="text-center" style="background: #CC99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Anatomía Humana (T) (S 301)</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">9am-10am</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">10am-11am</td><td style="border-color: #7f7f7f;"></td><td rowspan="2" class="text-center" style="background: #FF99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Histología Humana (T) (S 301)</td><td style="border-color: #7f7f7f;"></td><td rowspan="2" class="text-center" style="background: #FF99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Histología Humana (T) (S 301)</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">11am-12m</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">12m-1pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">1pm-2pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">2pm-3pm</td><td rowspan="4" class="text-center" style="background: #CC99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Anatomía Humana (P) (S 702)</td><td style="border-color: #7f7f7f;"></td><td rowspan="4" class="text-center" style="background: #CC99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Anatomía Humana (P) (S 702)</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">3pm-4pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">4pm-5pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">5pm-6pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">6pm-7pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">7pm-8pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">8pm-9pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                </tbody>
            </table>
        </div>

        {{-- SEMANA 4 --}}
        <div style="page-break-inside: avoid; margin-top: 30px;">
            <h2 class="text-center" style="margin-bottom: 15px; background-color: #f0f0f0; padding: 10px;">SEMANA 4</h2>
            
            <table class="table table-bordered table-condensed" style="border-color: #7f7f7f; font-size: 12px;">
                <thead>
                    <tr>
                        <th class="text-center" style="border-color: #7f7f7f; width:100px"><b>Hora</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Lunes</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Martes</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Miércoles</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Jueves</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Viernes</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Sábado</b></th>
                        <th class="text-center" style="border-color: #7f7f7f; width:85px"><b>Domingo</b></th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">7am-8am</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">8am-9am</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">9am-10am</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">10am-11am</td><td style="border-color: #7f7f7f;"></td><td rowspan="2" class="text-center" style="background: #FF99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Histología Humana (T) (S 301)</td><td style="border-color: #7f7f7f;"></td><td rowspan="2" class="text-center" style="background: #FF99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Histología Humana (T) (S 301)</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">11am-12m</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">12m-1pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">1pm-2pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">2pm-3pm</td><td rowspan="4" class="text-center" style="background: #CC99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Anatomía Humana (P) (S 702)</td><td style="border-color: #7f7f7f;"></td><td rowspan="4" class="text-center" style="background: #CC99FF; border-color: #7f7f7f; font-size: 9px; vertical-align: middle;">Anatomía Humana (P) (S 702)</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">3pm-4pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">4pm-5pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">5pm-6pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">6pm-7pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">7pm-8pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                    <tr><td class="text-center" style="border-color: #7f7f7f;">8pm-9pm</td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td><td style="border-color: #7f7f7f;"></td></tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td, th {
            border-color: #7f7f7f !important;
        }
        .table {
            margin-bottom: 30px;
        }
        .text-bold {
            font-weight: bold;
        }
    </style>
@endsection

