@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Reporte de estudiantes y matrículas con cruces de horarios por escuela')
{{--Contenido--}}

@section('content')
    <div class="row" id="app">
        <div class="col-md-4">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Seleccione criterios</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label for="semestre" class="control-badge">Semestre: </label>
                                <input type="hidden" id="resumen_estadistico" value="{{$resumen_estadistico}}">
                                <input type="hidden" id="titulos" value="{{$titulos}}">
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
                                <label for="tipo" class="control-badge">Tipo Reporte</label>
                                <select v-select="tipo" class="form-control" id="tipo"
                                        name="tipo"
                                        v-model="tipo" style="font-size: 12px">
                                    <option value="0">Seleccione...</option>
                                    <option value="estudiantes">Estudiantes</option>
                                    <option value="horas">Horas</option>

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
                                <span class="pull-right text-bold">{{$total}}</span>
                                {{$titu3}}
                            </a>
                            <a class="list-group-item">
                                <i class="pli-books icon-lg icon-fw"></i>
                                <span class="pull-right text-bold">{{$total_cruces}}</span>
                                {{$titu4}}
                            </a>
                            <a class="list-group-item">
                                <i class="pli-building icon-lg icon-fw"></i>
                                <span class="pull-right text-bold">{{$total_sin_cruces}}</span>
                                {{$titu5}}
                            </a>
                            <a class="list-group-item">
                                <i class="ti-stats-up icon-lg icon-fw"></i>
                                <span class="pull-right text-bold">
                                 {{sprintf('%0.2f',$total_cruces/$total*100)}}
                                    %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$total_cruces/$total*100}}%"
                                                     class="progress-bar {{$total_cruces/$total*100<=1?'progress-bar-success':
                                                ($total_cruces/$total*100<=50?'progress-bar-warning':'progress-bar-danger') }}">
                                                    {{sprintf('%0.2f',$total_cruces/$total*100*100)}}%
                                                </div>
                                            </div>
                                </span>
                                % de {{$tipos}} con cruces de horario
                            </a>
                            <a class="list-group-item">
                                <i class="ti-stats-down icon-lg icon-fw"></i>
                                <span class="pull-right text-bold">
                                 {{sprintf('%0.2f',$total_sin_cruces/$total*100)}}
                                    %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$total_sin_cruces/$total*100}}%"
                                                     class="progress-bar {{$total_sin_cruces/$total*100<=1?'progress-bar-danger':
                                                ($total_sin_cruces/$total*100<=10?'progress-bar-warning':'progress-bar-success') }}">
                                                    {{sprintf('%0.2f',$total_sin_cruces/$total*100)}}%
                                                </div>
                                            </div>
                                </span>
                                % de {{$tipos}} sin cruces de horario
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="panel panel-bordered-primary" id="panel_docentes">
                <div class="panel-heading">
                    <h3 class="panel-title text-center">Reporte de {{$tipos}} con cruces de horarios por
                        escuela</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-condensed table-hover" id="tab">
                                <thead>
                                <tr>
                                    <th class="text-center" width="%5">N°</th>
                                    {{-- <th class="text-center">Facultad</th>--}}
                                    <th class="text-center">Escuela</th>
                                    <th class="text-center">{{$titu3}}</th>
                                    <th class="text-center">{{$titu4}}</th>
                                    <th class="text-center">{{$titu5}}</th>
                                    <th class="text-center">% de cruces</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($tipoc=='estudiantes')
                                    @foreach($rcruces as $k=>$cruces)
                                        <tr>
                                            <td class="text-center">{{$k+1}}</td>
                                            {{--<td>{{$svad->Facultad}}</td>--}}
                                            <td><a class="btn-link" href="/estudiante/{{$cruces->Escuela}}/cruces/{{$cruces->Semestre}}">{{$cruces->Descripcion}} </a></td>
                                            <td class="text-center">{{$cruces->num_estudiante}}</td>
                                            <td class="text-center">{{$cruces->num_cruces_estudiantes}}</td>
                                            <td class="text-center">{{$cruces->num_estudiante-$cruces->num_cruces_estudiantes}}</td>
                                            <td class="no-bord-rgt text-center">
                                                {{sprintf('%0.2f',$cruces->num_cruces_estudiantes/$cruces->num_estudiante*100)}}
                                                %
                                                <div class="progress progress-sm">
                                                    <div style="width:{{$cruces->num_cruces_estudiantes/$cruces->num_estudiante*100}}%"
                                                         class="progress-bar {{$cruces->num_cruces_estudiantes/$cruces->num_estudiante*100<=1?'progress-bar-success':
                                                ($cruces->num_cruces_estudiantes/$cruces->num_estudiante*100<=10?'progress-bar-warning':'progress-bar-danger') }}">
                                                        {{sprintf('%0.2f',$cruces->num_cruces_estudiantes/$cruces->num_estudiante*100)}}
                                                        %
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                                @if($tipoc=='horas')
                                    @foreach($rcruces as $k=>$cruces)
                                        <tr>
                                            <td class="text-center">{{$k+1}}</td>
                                            {{--<td>{{$svad->Facultad}}</td>--}}
                                            <td><a class="btn-link" href="/estudiante/{{$cruces->Escuela}}/cruces/{{$cruces->Semestre}}">{{$cruces->Descripcion}} </a></td>
                                            <td class="text-center">{{$cruces->num_horas}}</td>
                                            <td class="text-center">{{$cruces->num_cruces_horas}}</td>
                                            <td class="text-center">{{$cruces->num_horas-$cruces->num_cruces_horas}}</td>
                                            <td class="no-bord-rgt text-center">
                                                {{sprintf('%0.2f',$cruces->num_cruces_horas/$cruces->num_horas*100)}}
                                                %
                                                <div class="progress progress-sm">
                                                    <div style="width:{{$cruces->num_cruces_horas/$cruces->num_horas*100}}%"
                                                         class="progress-bar {{$cruces->num_cruces_horas/$cruces->num_horas*100<=1?'progress-bar-success':
                                                ($cruces->num_cruces_horas/$cruces->num_horas*100<=10?'progress-bar-warning':'progress-bar-danger') }}">
                                                        {{sprintf('%0.2f',$cruces->num_cruces_horas/$cruces->num_horas*100)}}
                                                        %
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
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
                                Total de {{$tipos}}: {{$total}}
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
                tipo: 0,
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
                    return '/horario/cruces/' + this.semestre +'/'+ this.tipo
                }
            }
        });
        var chart_resumen_estadistico = echarts.init(document.getElementById('grafico_resumen_estadistico'));

        var option = {
            title: {
                text: 'Resumen Estadístico',
                subtext: 'Semestre: ' + '{{config('settings.semestre')}}',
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
                    name: 'Resumen',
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
