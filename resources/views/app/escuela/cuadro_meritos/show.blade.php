@extends('layout.principal')
@section('pagetitle', 'Reporte de cuadro de méritos - ' . $escuela->nombre . ' - ' . $semestre)
@section('title')
    <h1 class="page-header text-overflow">Reporte de cuadro de méritos - {{$escuela->nombre}} - {{$semestre}}<br>
        <small>{{$titulo}}</small>
    </h1>
@endsection
{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-3">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Filtro</h3>
                </div>
                <div class="panel-body">
                    <h5>Tipo de reporte</h5>
                    <input type="radio" name="tipo" id="tipo1" value="1" v-model="tipo" data-labelauty="Ver todo"
                           checked>
                    <input type="radio" name="tipo" id="tipo2" value="3" v-model="tipo"
                           data-labelauty="Tercio superior">
                    <input type="radio" name="tipo" id="tipo3" value="5" v-model="tipo"
                           data-labelauty="Quinto superior">
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-title">
                    <h3 class="panel-heading">Cuadro de méritos - {{$titulo}}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h4>Escuela
                                <small>{{$escuela->nombre}}</small>
                            </h4>
                        </div>
                        <div class="col-md-4">
                            <h4>Semestre
                                <small>{{$semestre}}</small>
                            </h4>
                        </div>
                    </div>
                    <div class="row">
                        <table id="tabla_alumnos" style="font-size: 11px"
                               class="table table-bordered table-condensed table-hover table-striped">
                            <thead>
                            <tr>
                                <th width="3%">Nº</th>
                                <th>Código</th>
                                <th>Apellidos y Nombres</th>
                                <th width="3%">Cur</th>
                                <th>{{$cabecera}}</th>
                                <th>Ciclo</th>
                                <th>C.A.C</th>
                                <th>C.A.A</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(!is_null($alumnos))
                                @foreach($alumnos as $key=>$alumno)
                                    <tr data-user="{{count($alumnos)/5>$key?'2':(count($alumnos)/3>$key?'1':'0')}}">
                                        <td>{{($key+1)}}</td>
                                        <td>{{$alumno->alumno}}</td>
                                        <td>{{utf8_encode($alumno->nombrecompleto)}}</td>
                                        <td>{{$alumno->curricula}}</td>
                                        <td>
                                            @if($valor==4)
                                                {{number_format($alumno->promediosemestre,2)}}
                                            @elseif($valor==3)
                                                {{number_format($alumno->promedioacumulado,2)}}
                                            @endif
                                        </td>
                                        <td>{{$alumno->ciclo}}</td>
                                        <td>{{$alumno->creditosaprobadosciclo}}</td>
                                        <td>{{$alumno->creditosaprobados}}</td>
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/labelauty.css')}}">
    <style>
        td {
            vertical-align: middle !important;
        }

        .nowrap {
            white-space: nowrap;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/labelauty.js')}}"></script>
    <script>
        $('#escuela_cuadro_meritos_index').attr('class', 'active');

        filtrar = function (valor) {
            $.fn.dataTable.ext.search.pop();
            table.draw();
            $.fn.dataTable.ext.search.push(
                    function (settings, data, dataIndex) {
                        return $(table.row(dataIndex).node()).attr('data-user') >= valor;
                    }
            );
            table.draw();
        };

        $(document).ready(function () {
            table = $("#tabla_alumnos").DataTable();
            $(":radio").labelauty();

            $("#tipo1").click(function () {
                filtrar(0);
            });
            $("#tipo2").click(function () {
                filtrar(1);
            });
            $("#tipo3").click(function () {
                filtrar(2);
            });
        });
    </script>
@endsection