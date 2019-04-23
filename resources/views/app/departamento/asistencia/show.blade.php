@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Reporte del Uso del sistema de Registro de Asistencia')
{{--Contenido--}}

@section('content')
    <div class="row" id="app">
        <div class="col-md-4">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Departamento Académico</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <input type="hidden" id="resumen_estadistico" value="{{$resumen_estadistico}}">
                                <input type="hidden" id="titulos" value="{{$titulos}}">
                                <label for="semestre" class="control-badge">Semestre: </label>
                                <select v-select="semestre" class="form-control" id="semestre"
                                        name="semestre"
                                        v-model="semestre" style="font-size: 12px">
                                    <option value="0">Seleccione el semestre...</option>
                                    @foreach($semestres as $semestre)
                                        <option value="{{$semestre->Semestre}}">{{$semestre->Semestre}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label for="departamento" class="control-badge">Departamento</label>
                                <select v-select="departamento" class="form-control" id="departamento"
                                        name="departamento"
                                        v-model="departamento" style="font-size: 12px">
                                    <option value="0">Seleccione el departamento...</option>
                                    @foreach($departamentos as $departamento)
                                        <option value="{{$departamento->id}}">{{$departamento->nombre}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <a :href="link" class="btn btn-primary btn-labeled fa fa-hand-pointer-o"
                                       id="btn_seleccionar"
                                       data-target="#panel_docentes, #panel_general"
                                       data-toggle="panel-overlay">Seleccionar
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4 col-md-offset-4">
                                <div class="form-group pull-right">
                                    <a :href="link+'?pdf=1'" class="btn btn-info btn-labeled fa fa-print"
                                       id="btn_seleccionar"
                                       data-target="#panel_docentes, #panel_general"
                                       data-toggle="panel-overlay">Imprimir
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel panel-success ">
                        <div class="pad-all">
                            <p class="text-lg text-semibold"><i class="demo-pli-data-storage icon-fw"></i>Resumen
                                estadístico</p>
                        </div>
                        <div class="list-group bg-trans pad-btm">
                            <a class="list-group-item">
                                <i class="pli-students icon-lg icon-fw"></i>
                                <span class="pull-right text-bold">{{$tdocentes}}</span>
                                Docentes
                            </a>
                            <a class="list-group-item">
                                <i class="pli-books icon-lg icon-fw"></i>
                                <span class="pull-right text-bold">{{$tdocentesusan}}</span>
                                Usan el registro de asistencia
                            </a>
                            <a class="list-group-item">
                                <i class="pli-building icon-lg icon-fw"></i>
                                <span class="pull-right text-bold">{{$tdocentesnousan}}</span>
                                No usan el registro de aistencia
                            </a>

                            <a class="list-group-item">
                                <i class="ti-stats-up icon-lg icon-fw"></i>
                                <span class="pull-right text-bold">
                                 {{sprintf('%0.2f',$tdocentesusan/$tdocentes*100)}}
                                    %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$tdocentesusan/$tdocentes*100}}%"
                                                     class="progress-bar {{$tdocentesusan/$tdocentes*100<=25?'progress-bar-danger':
                                                ($tdocentesusan/$tdocentes*100<=50?'progress-bar-warning':'progress-bar-success') }}">
                                                    {{sprintf('%0.2f',$tdocentesusan/$tdocentes*100)}}%
                                                </div>
                                            </div>
                                </span>
                                % que usa el registro de asistencia
                            </a>
                            <a class="list-group-item">
                                <i class="ti-stats-down icon-lg icon-fw"></i>
                                <span class="pull-right text-bold">
                                 {{sprintf('%0.2f',$tdocentesnousan/$tdocentes*100)}}
                                    %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$tdocentesnousan/$tdocentes*100}}%"
                                                     class="progress-bar {{$tdocentesnousan/$tdocentes*100<=25?'progress-bar-warning':
                                                ($tdocentesnousan/$tdocentes*100<=50?'progress-bar-warning':'progress-bar-danger') }}">
                                                    {{sprintf('%0.2f',$tdocentesnousan/$tdocentes*100)}}%
                                                </div>
                                            </div>
                                </span>
                                % que no usa el Registro de Asistencia
                            </a>

                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="panel panel-bordered-primary" id="panel_docentes">
                <div class="panel-heading">
                    <h3 class="panel-title text-center">Uso del sistema de registro de asistencia por docente</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-condensed table-hover" style="font-size: 10px" id="tab">
                                <thead>
                                <tr>
                                    <th class="text-center" width="3%">N°</th>
                                    <th class="text-center" width="40%">Nombres y Apellidos</th>
                                    <th class="text-center" width="5%">Asistencias Programadas</th>
                                    <th class="text-center" width="5%">Asistencias Esperadas</th>
                                    <th class="text-center" width="5%">Asistencias Registradas</th>
                                    <th class="text-center" width="10%">% de avance esperado</th>
                                    <th class="text-center" width="10%">% de avance programado</th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($asistencias as $k=>$asistencia)

                                    <tr>
                                        <td class="text-center">{{$k+1}}</td>
                                        <td><a href="{{route('departamento.asistencia.detalle',['trabajador'=>$asistencia->Trabajador,'departamento'=>$departamento->id,'semestre'=>config('settings.semestre')])}}">{{$asistencia->NombreCompleto}}</a></td>
                                        <td class="text-center">{{$asistencia->TOTAL_ASISTENCIAS}}</td>
                                        <td class="text-center">{{$asistencia->NUMF}}</td>
                                        <td class="text-center">{{$asistencia->ASISTENCIAS_REGISTRADAS}}</td>
                                        {{--  <td class="text-center">{{sprintf('%0.2f',$asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->NUMF*100)}}%</td>--}}
                                        <td class="no-bord-rgt text-center">
                                            {{sprintf('%0.2f',$asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->NUMF*100)}}
                                            %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->NUMF*100}}%"
                                                     class="progress-bar {{$asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->NUMF*100<=25?'progress-bar-danger':
                                                ($asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->NUMF*100<=50?'progress-bar-warning':'progress-bar-success') }}">
                                                    {{sprintf('%0.2f',$asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->NUMF*100)}}
                                                    %
                                                </div>
                                            </div>
                                        </td>
                                        {{--{{<td class="text-center">sprintf('%0.2f',$asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->TOTAL_ASISTENCIAS*100)}}% </td>--}}
                                        <td class="no-bord-rgt text-center">
                                            {{sprintf('%0.2f',$asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->TOTAL_ASISTENCIAS*100)}}
                                            %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->TOTAL_ASISTENCIAS*100}}%"
                                                     class="progress-bar {{$asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->TOTAL_ASISTENCIAS*100<=25?'progress-bar-danger':
                                                ($asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->TOTAL_ASISTENCIAS*100<=50?'progress-bar-warning':'progress-bar-success') }}"
                                                >
                                                    {{sprintf('%0.2f',$asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->TOTAL_ASISTENCIAS*100)}}
                                                    %
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                    <div class="row">
                        <div class="panel panel-bordered-primary">
                            <div class="panel-body">
                                <div class="row">
                                    Total de docentes: {{$tdocentes}}
                                </div>
                                <div class="row" id="grafico_resumen_estadistico"
                                     style="width: 100%; height:500px"></div>
                            </div>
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
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script src="{{asset('js/plugins/echarts/dist/echarts-all-english-v2.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {

                departamento: 0,
                semestre: '{{config('settings.semestre')}}'

            },
            ready: function () {
                $('#tab').DataTable();
                $('#btn_seleccionar').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });

            },
            methods: {},
            computed: {
                link: function () {
                    return '/departamento/' + this.departamento + '/asistencia/' + this.semestre
                }
            }
        });
        var chart_resumen_estadistico = echarts.init(document.getElementById('grafico_resumen_estadistico'));

        var option = {
            title: {
                text:'Resumen Estadístico',
                subtext: 'Semestre: '+'{{config('settings.semestre')}}',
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
                    name: 'Docentes',
                    type: 'pie',
                    radius: [30, 110],
                    //  center: ['75%', 200],
                    // roseType: 'area',
                    //x: '50%',               // for funnel
                    max: 40,                // for funnel
                    sort: 'ascending',     // for funnel
                    data: JSON.parse($("#resumen_estadistico").val())
                }
            ]
        };

        chart_resumen_estadistico.setOption(option);

    </script>
@endsection


