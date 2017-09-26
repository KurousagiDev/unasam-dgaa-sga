@extends('print.layout')

@section('title', 'Plan de estudios - ' . $escuela->abreviatura)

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
            <div class="col-xs-10">
                <h2>{{$escuela->nombre}}</h2>
            </div>
            <div class="col-xs-2 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()?user()->getId():'Invitado'}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>Curricula
                    <small>{{$curricula}}</small>
                </h3>
            </div>
        </div>

        <div class="row" style="page-break-after: always">
            <table width="100%" class="table table-bordered table-condensed">
                <thead>
                <tr>
                    <th style="width:8%">CODIGO</th>
                    <th >NOMBRE DE LA ASIGNATURA</th>
                    <th style="width:4%">Tip</th>
                    <th style="width:4%">HT.</th>
                    <th style="width:4%">HP.</th>
                    <th style="width:4%">Tot</th>
                    <th style="width:4%">Cred</th>
                    <th style="width:15%">Pre Requisitos</th>
                </tr>
                </thead>
                <tbody>
                <?php $c = 0;
                $ciclo = ""; ?>
                @if(count($plan)>0)
                    @foreach($plan as $row)
                        <?php
                        $c++;
                        if ($c == 1) {
                            $ciclo = $row->nombreciclo;
                            echo "<tr><td colspan='8' style='text-align:left'><b>$ciclo</b></td></tr>";
                        } elseif ($ciclo != $row->nombreciclo) {
                            $ciclo = $row->nombreciclo;
                            echo "<tr><td colspan='8' style='text-align:left'><b>$ciclo</b></td></tr>";
                        }
                        ?>

                        <tr style="page-break-inside: avoid">
                            <td>{{$row->curso}}</td>
                            <td style="text-align: left">{{utf8_encode($row->nombre)}}</td>
                            <td>{{$row->tipocurso}}</td>
                            <td>{{$row->horasteoria}}</td>
                            <td>{{$row->horaspractica}}</td>
                            <td>{{($row->horasteoria+$row->horaspractica)}}</td>
                            <td>{{$row->nrocreditos}}</td>
                            <td>{{$row->prerequisitos}}</td>

                        </tr>
                    @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection

