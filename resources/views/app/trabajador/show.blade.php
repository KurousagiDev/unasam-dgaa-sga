@extends('layout.principal')
{{--Titulo--}}
{{--Contenido--}}
@section('content')
    <div class="fixed-fluid" id="app" data-target="#app">
        <div class="fluid">
            <div class="col-md-4">
                @include('app.trabajador/_show/perfil', ['trabajador' => $trabajador])
            </div>
            <div class="col-md-4">
                @include('app.trabajador/_show/reportes', ['trabajador' => $trabajador])
            </div>
            <div class="col-md-4">
                @include('app.trabajador/_show/procesos', ['trabajador' => $trabajador])
            </div>
            <div class="col-md-6">
                <div class="panel">
                    <div class="panel-body">
                        <h2 class="text-main">DIRECTIVA DE SUBSANACION DE INGRESO DE NOTAS – 2017-I <br>
                        </h2>
                        <hr>
                        <h4>
                            SE COMUNICA A TODOS LOS DOCENTES CON CARGA ACADÉMICA EN EL SEMESTRE 2017-I, QUE LA DIRECTIVA PARA SUBSANACIÓN DE INGRESO DE NOTAS E IMPRESIÓN DE ACTAS
                            DE NOTAS FINALES FUERA DE FECHA SEGUN CALENDARIO ACADEMICO, QUE NORMA EL INGRESO Y VALIDACIÓN DE NOTAS, IMPRESIÓN, ARCHIVO Y CUSTODIA DE ACTAS FINALES
                            ESTA DISPONIBLE EN EL SIGUIENTE VÍNCULO.
                        </h4>
                        <hr>
                        <p class=text-right>
                            OGE / VICERRECTORADO ACADÉMICO
                        </p>
                        <hr>
                        <a href="/res/DirectivaNotas.pdf" class="btn btn-primary btn-block">Ver directiva de subsanación</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xs-12">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Mi carga académica</h3>
                        <input type="hidden" id="actividad_semestre" value="{{$actividad_semestre}}">
                        <input type="hidden" id="titulos" value="{{$titulos}}">
                    </div>
                    <div class="panel-body">
                        @if(!is_null($cursos))
                            <table class="table table-condensed table-bordered" style="font-size: 11px">
                                <tbody>
                                <tr>
                                    <th colspan="9">Carga académica <span
                                                class="text-right pull-right">AÑO Y SEMESTRE ACADEMICO: {{config('settings')->semestre}}</span>
                                    </th>
                                </tr>
                                <tr>
                                    <th width="35%">Cursos asignados</th>
                                    <th width="5%">Ciclo</th>
                                    <th width="30%">Escuela</th>
                                    <th width="5%">Cred.</th>
                                    <th width="5%">Sec.</th>
                                    <th width="5%">Grup.</th>
                                    <th width="5%">HT</th>
                                    <th width="5%">HP</th>
                                    <th width="5%">Total</th>
                                </tr>
                                {{-- */$x=0;/* --}}
                                @foreach($cursos as $curso)
                                    {{-- */$x++;/* --}}
                                    @foreach($curso as $key=>$hora)
                                        <tr>
                                            @if($key == 0)
                                                <td style="background-color: {{$curso->color}}">{{$x}}
                                                    . {{utf8_encode($hora->nombre)}}</td>
                                                <td class="text-center">{{$hora->ciclo}}</td>
                                                <td>{{utf8_encode($hora->escuelita) }}</td>
                                                <td class="text-center">{{$hora->numerocreditos}}</td>
                                            @else
                                                <td colspan="4"></td>
                                            @endif
                                            <td class="text-center">{{$hora->seccion?:'--'}}</td>
                                            <td class="text-center">{{$hora->grupo?:'--'}}</td>
                                            <td class="text-center">{{$hora->horasteoria?:'--'}}</td>
                                            <td class="text-center">{{$hora->horaspractica?:'--'}}</td>
                                            <td class="text-center">{{$hora->horasteoria + $hora->horaspractica}}</td>
                                        </tr>
                                    @endforeach
                                @endforeach

                                <tr>
                                    <td colspan="8" class="text-right text-bold">Total de horas asignadas:</td>
                                    <td class="text-center">{{$cursos->flatten()->sum('horasteoria') + $cursos->flatten()->sum('horaspractica')}}
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <br>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xs-12">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Declaración de actividad semestral</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            Total de horas: {{$actividad_semestre->sum('value')}}
                        </div>
                        <div class="row" id="grafico_actividad_semestral" style="width: 100%; height:500px"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        #page-title, .breadcrumb {
            padding: 0;
            margin: 0;
        }

        .text-center {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/echarts/dist/echarts-all-english-v2.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                semestres: [],
                semestre: ''
            },
            created: function () {
                $('#app').niftyOverlay();
                $('#app').niftyOverlay('show');
                this.$http.get('/api/semestres').then(function (response) {
                    this.semestres = response.data.semestres;
                    this.semestre = response.data.semestre_activo;
                    $('#app').niftyOverlay('hide');
                }).catch(function (response) {
                    $('#app').niftyOverlay('hide');
                });
            }
        });
    </script>
    <script>
        $('#trabajador_show').attr('class', 'active');

        var chart_actividad_semestral = echarts.init(document.getElementById('grafico_actividad_semestral'));

        var option = {
            title: {
                text: 'Actividad Semestral',
                subtext: '2017-1',
                x: 'left'
            },
            tooltip: {
                trigger: 'item',
                formatter: "{a} <br/>{b} : {c} ({d}%)"
            },
            legend: {
                x: 'center',
                orientation: 'vertical',
                y: 'bottom',
                data: JSON.parse($("#titulos").val())
            },
            toolbox: {
                show: true,
                feature: {
                    dataView: {show: true, readOnly: false},
                    magicType: {
                        show: true,
                        type: ['pie', 'funnel']
                    },
                    restore: {show: true},
                    saveAsImage: {show: true}
                }
            },
            calculable: true,
            series: [
                {
                    name: 'Horas',
                    type: 'pie',
                    radius: [30, 110],
                    //  center: ['75%', 200],
                    roseType: 'area',
                    //x: '50%',               // for funnel
                    max: 40,                // for funnel
                    sort: 'ascending',     // for funnel
                    data: JSON.parse($("#actividad_semestre").val())
                }
            ]
        };

        chart_actividad_semestral.setOption(option);

    </script>

@endsection
