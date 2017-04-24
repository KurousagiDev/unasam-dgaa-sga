@extends('layout.principal')
@section('pagetitle', 'Horario - ' . $alumno->NombreCompleto)

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">
        Horario: {{$semestre->Semestre}}
    </h1>
@endsection

{{--Content--}}
@section('content')

    <div class="row">
        <div class="panel panel-bordered-primary">
            <div class="panel-heading">
                <h2 class="panel-title">Mi horario: {{$semestre->Semestre}}</h2>
            </div>
            <div class="panel-body">
                <div class="row">
                    <table class="table table-bordered table-condensed">
                        <thead>
                        <tr class="bold">
                            <th>HORA</th>
                            <th>LUNES</th>
                            <th>MARTES</th>
                            <th>MIERCOLES</th>
                            <th>JUEVES</th>
                            <th>VIERNES</th>
                            <th>SABADO</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $hora = 7;
                        $index = 1;
                        ?>
                        @if(count($horario)>0)
                            <tr>
                                <td style="width:100px;height:60px">{{"07:00 am - 08:00 am"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h1}}</td>
                                <td style="width:100px;height:60px">{{$horario->h16}}</td>
                                <td style="width:100px;height:60px">{{$horario->h31}}</td>
                                <td style="width:100px;height:60px">{{$horario->h46}}</td>
                                <td style="width:100px;height:60px">{{$horario->h61}}</td>
                                <td style="width:100px;height:60px">{{$horario->h76}}</td>
                            </tr>
                            <tr>
                                <td>{{"8:00 am - 09:00 am"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h2}}</td>
                                <td style="width:100px;height:60px">{{$horario->h17}}</td>
                                <td style="width:100px;height:60px">{{$horario->h32}}</td>
                                <td style="width:100px;height:60px">{{$horario->h47}}</td>
                                <td style="width:100px;height:60px">{{$horario->h62}}</td>
                                <td style="width:100px;height:60px">{{$horario->h77}}</td>
                            </tr>
                            <tr>
                                <td>{{"09:00 am - 10:00 am"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h3}}</td>
                                <td style="width:100px;height:60px">{{$horario->h18}}</td>
                                <td style="width:100px;height:60px">{{$horario->h33}}</td>
                                <td style="width:100px;height:60px">{{$horario->h48}}</td>
                                <td style="width:100px;height:60px">{{$horario->h63}}</td>
                                <td style="width:100px;height:60px">{{$horario->h78}}</td>
                            </tr>
                            <tr>
                                <td>{{"10:00 am - 11:00 am"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h4}}</td>
                                <td style="width:100px;height:60px">{{$horario->h19}}</td>
                                <td style="width:100px;height:60px">{{$horario->h34}}</td>
                                <td style="width:100px;height:60px">{{$horario->h49}}</td>
                                <td style="width:100px;height:60px">{{$horario->h64}}</td>
                                <td style="width:100px;height:60px">{{$horario->h79}}</td>
                            </tr>
                            <tr>
                                <td>{{"11:00 am - 12:00 pm"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h5}}</td>
                                <td style="width:100px;height:60px">{{$horario->h20}}</td>
                                <td style="width:100px;height:60px">{{$horario->h35}}</td>
                                <td style="width:100px;height:60px">{{$horario->h50}}</td>
                                <td style="width:100px;height:60px">{{$horario->h65}}</td>
                                <td style="width:100px;height:60px">{{$horario->h80}}</td>
                            </tr>
                            <tr>
                                <td>{{"12:00 pm - 01:00 pm"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h6}}</td>
                                <td style="width:100px;height:60px">{{$horario->h21}}</td>
                                <td style="width:100px;height:60px">{{$horario->h36}}</td>
                                <td style="width:100px;height:60px">{{$horario->h51}}</td>
                                <td style="width:100px;height:60px">{{$horario->h66}}</td>
                                <td style="width:100px;height:60px">{{$horario->h81}}</td>
                            </tr>
                            <tr>
                                <td>{{"01:00 pm - 02:00 pm"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h7}}</td>
                                <td style="width:100px;height:60px">{{$horario->h22}}</td>
                                <td style="width:100px;height:60px">{{$horario->h37}}</td>
                                <td style="width:100px;height:60px">{{$horario->h52}}</td>
                                <td style="width:100px;height:60px">{{$horario->h67}}</td>
                                <td style="width:100px;height:60px">{{$horario->h82}}</td>
                            </tr>
                            <tr>
                                <td>{{"02:00 pm - 03:00 pm"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h8}}</td>
                                <td style="width:100px;height:60px">{{$horario->h23}}</td>
                                <td style="width:100px;height:60px">{{$horario->h38}}</td>
                                <td style="width:100px;height:60px">{{$horario->h53}}</td>
                                <td style="width:100px;height:60px">{{$horario->h68}}</td>
                                <td style="width:100px;height:60px">{{$horario->h83}}</td>
                            </tr>
                            <tr>
                                <td>{{"03:00 pm - 04:00 pm"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h9}}</td>
                                <td style="width:100px;height:60px">{{$horario->h24}}</td>
                                <td style="width:100px;height:60px">{{$horario->h39}}</td>
                                <td style="width:100px;height:60px">{{$horario->h54}}</td>
                                <td style="width:100px;height:60px">{{$horario->h69}}</td>
                                <td style="width:100px;height:60px">{{$horario->h84}}</td>
                            </tr>
                            <tr>
                                <td>{{"04:00 pm - 05:00 pm"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h10}}</td>
                                <td style="width:100px;height:60px">{{$horario->h25}}</td>
                                <td style="width:100px;height:60px">{{$horario->h40}}</td>
                                <td style="width:100px;height:60px">{{$horario->h55}}</td>
                                <td style="width:100px;height:60px">{{$horario->h70}}</td>
                                <td style="width:100px;height:60px">{{$horario->h85}}</td>
                            </tr>
                            <tr>
                                <td>{{"05:00 pm - 06:00 pm"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h11}}</td>
                                <td style="width:100px;height:60px">{{$horario->h26}}</td>
                                <td style="width:100px;height:60px">{{$horario->h41}}</td>
                                <td style="width:100px;height:60px">{{$horario->h56}}</td>
                                <td style="width:100px;height:60px">{{$horario->h71}}</td>
                                <td style="width:100px;height:60px">{{$horario->h86}}</td>
                            </tr>
                            <tr>
                                <td>{{"06:00 pm - 07:00 pm"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h12}}</td>
                                <td style="width:100px;height:60px">{{$horario->h27}}</td>
                                <td style="width:100px;height:60px">{{$horario->h42}}</td>
                                <td style="width:100px;height:60px">{{$horario->h57}}</td>
                                <td style="width:100px;height:60px">{{$horario->h72}}</td>
                                <td style="width:100px;height:60px">{{$horario->h87}}</td>
                            </tr>
                            <tr>
                                <td>{{"07:00 pm - 08:00 pm"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h13}}</td>
                                <td style="width:100px;height:60px">{{$horario->h28}}</td>
                                <td style="width:100px;height:60px">{{$horario->h43}}</td>
                                <td style="width:100px;height:60px">{{$horario->h58}}</td>
                                <td style="width:100px;height:60px">{{$horario->h73}}</td>
                                <td style="width:100px;height:60px">{{$horario->h88}}</td>
                            </tr>
                            <tr>
                                <td>{{"08:00 pm - 09:00 pm"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h14}}</td>
                                <td style="width:100px;height:60px">{{$horario->h29}}</td>
                                <td style="width:100px;height:60px">{{$horario->h44}}</td>
                                <td style="width:100px;height:60px">{{$horario->h59}}</td>
                                <td style="width:100px;height:60px">{{$horario->h74}}</td>
                                <td style="width:100px;height:60px">{{$horario->h89}}</td>
                            </tr>
                            <tr>
                                <td>{{"09:00 pm - 10:00 pm"}}</td>
                                <td style="width:100px;height:60px">{{$horario->h15}}</td>
                                <td style="width:100px;height:60px">{{$horario->h30}}</td>
                                <td style="width:100px;height:60px">{{$horario->h45}}</td>
                                <td style="width:100px;height:60px">{{$horario->h60}}</td>
                                <td style="width:100px;height:60px">{{$horario->h75}}</td>
                                <td style="width:100px;height:60px">{{$horario->h90}}</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')

@endsection
@section('js')

@endsection