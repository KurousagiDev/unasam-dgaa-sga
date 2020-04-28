@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">{{$departamento->nombre}}
        <small>Facultad: {{$departamento->facultad->nombre}}</small>
    </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-4 col-xs-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Sílabos ingresados al sistema</h3>
                </div>
                <div class="panel-body">
                    <input type="hidden" value="{{round($silabos * 100 / $cursos, 2)}}" id="porcentaje_silabos">

                    <div class="row">
                        Cursos: {{$cursos}}, Silabos: {{$silabos}}
                    </div>
                    <div class="row" id="grafico_cumplimiento" style="width: 100%; height:250px"></div>
                </div>
            </div>
        </div>
        {{--Docentes--}}
        <div class="col-md-3 col-xs-6">
            <div class="panel panel-success panel-colorful">
                <div class="pad-all">
                    <p class="text-lg text-semibold"><i class="fa fa-users icon-fw"></i>Docentes adscritos</p>

                    <p class="mar-no">
                        <span class="pull-right text-bold">{{$trabajadores}}</span>
                        Total
                    </p>

                    <p class="mar-no">
                        <span class="pull-right text-bold">{{$departamento->trabajadores()->where('Activo', true)->count()}}</span>
                        Activos
                    </p>
                </div>
                <div class="progress progress-xs progress-pink mar-no">
                    <div role="progressbar"
                         aria-valuenow="{{$departamento->trabajadores()->where('Activo', true)->count()}}"
                         aria-valuemin="0"
                         aria-valuemax="{{$trabajadores}}"
                         class="progress-bar progress-bar-light"
                         style="width: {{round($departamento->trabajadores()->where('Activo', true)->count()*100/$trabajadores,2)}}%"></div>
                </div>
                <div class="pad-all text-sm">
                    <span class="text-semibold">{{round($departamento->trabajadores()->where('Activo', true)->count()*100/$trabajadores,2)}}
                        %</span> de docentes están activos
                </div>
            </div>
        </div>
        <div class="col-md-3 col-xs-6">
            <!--Sparkline Line Chart-->
            <div class="panel panel-info panel-colorful">
                <div class="pad-all">
                    <p class="text-lg text-semibold"><i class="ti-layers-alt icon-fw"></i>Cursos</p>

                    <p class="mar-no">
                        <span class="pull-right text-bold">{{$cursos_activos}}</span>
                        Total
                    </p>

                    <p class="mar-no">
                        <span class="pull-right text-bold">{{$cursos}}</span>
                        Programados
                    </p>
                </div>
                <div class="progress progress-xs progress-success mar-no">
                    <div role="progressbar" aria-valuenow="{{$cursos}}" aria-valuemin="0"
                         aria-valuemax="{{$cursos_activos}}"
                         class="progress-bar progress-bar-light"
                         style="width: {{round($cursos*100/$cursos_activos,2)}}%"></div>
                </div>
                <div class="pad-all text-sm">
                    <span class="text-semibold">{{round($cursos*100/$cursos_activos,2)}}
                        %</span> de
                    cursos fueron programados
                </div>
            </div>
        </div>
        <div class="col-md-2 col-xs-12">
            <!--Sparkline Line Chart-->
            <div class="panel">
                <div class="pad-all">
                    <p class="text-lg text-bold"><i
                                class="ti-check-box icon-fw icon-2x"></i>Dep. {{$departamento->activo?'activo':'no activo'}}
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-xs-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Descargar legajos docentes
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="semestre" class="control-label">Semestre</label>
                                <select class="form-control" id="semestre">
                                    @foreach($semestres as $key => $semestre)
                                        <option value="{{$semestre->Semestre}}" {{$semestre->Semestre == '2016-1' ? 'selected':''}}>
                                            {{$semestre->Semestre}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-4 text-center">
                            <a href="/docente?semestre=2016-1"
                               class="btn btn-icon btn-lg icon-2x ti-layout-list-thumb btn-info add-tooltip"
                               data-original-title="Ver lista general" target="_blank"></a>
                        </div>
                        <div class="col-xs-4 text-center">
                            <a href="/docente/{{$departamento->id}}/export/2016-1"
                               class="btn btn-icon btn-lg icon-2x fa fa-file-pdf-o btn-mint add-tooltip"
                               data-original-title="Ver Pdf" target="_blank"></a>
                        </div>
                        <div class="col-xs-4 text-center">
                            <a href="/docente/{{$departamento->id}}/export/2016-1?op=download"
                               class="btn btn-icon btn-lg icon-2x ti-download btn-danger add-tooltip"
                               data-original-title="Descargar" target="_blank"></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-xs-12">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Procesos y reportes</h3>
                </div>
                <div class="list-group bg-trans">
                    {{--Caraa--}}
                    <a target="_blank"
                       href="{{route('departamento.carga.create', $departamento->id)}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                                <i class="ti-bar-chart"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Distribución de carga académica</p>
                            <small class="text-muted">Programar la carga académica a los docentes en este semestre.
                            </small>
                        </div>
                    </a>
                    {{--Cumplimiento--}}
                    <a target="_blank"
                       href="{{route('departamento.cumplimiento.index', $departamento)}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                                <i class="ti-check-box"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Cumplimiento de ingreso de recursos al SGA</p>
                            <small class="text-muted">Resumen general de docentes que ingresaron datos al SGA</small>
                        </div>
                    </a>
                    {{--Revision--}}
                    <a target="_blank"
                       href="{{route('departamento.formula.index', $departamento)}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-primary">
                                <i class="ti-pencil-alt"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Validación de formulas</p>
                            <small class="text-muted">Comparación entre fórmulas ingresadas y sílabos</small>
                        </div>
                    </a>
                    {{--Alternativas
                    <a target="_blank"
                       href="{{route('departamento.report.alternativas_mismodocente', $departamento)}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                                <i class="ti-bar-chart"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Alternativas de docentes</p>
                            <small class="text-muted">Para alumnos que han llevado una misma materia por 3 veces con el mismo docente</small>
                        </div>
                    </a>--}}
                    {{--Carga y horarios--}}
                    <a target="_blank"
                       href="{{route('departamento.carga.index', user()->departamentos()->first())}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-info">
                                <i class="fa fa-table"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Consultar carga y horarios</p>
                            <small class="text-muted">Carga académica del semestre actual.</small>
                        </div>
                    </a>
                    <a target="_blank"
                       href="{{route('departamento.asistencia.show',[$departamento,$semestre->Semestre])}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                                <i class="pli  pli-fax"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Consultar el uso del registro  de asistencia</p>
                            <small class="text-muted">Uso del registro de asistencia por docente</small>
                        </div>
                    </a>
                    <a target="_blank"
                       href="{{route('departamento.sva.show',[$departamento,$semestre])}}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-info">
                                <i class="pli pli-printer"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Consultar el uso del SVA</p>
                            <small class="text-muted">Uso del Sistema Virtual de Aprendizaje</small>
                        </div>
                    </a>

                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        .breadcrumb {
            padding: 0;
            margin: 0;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/echarts/dist/echarts-all-english-v2.js')}}"></script>
    <script>
        $('#departamento_show').attr('class', 'active');
        var myChart = echarts.init(document.getElementById('grafico_cumplimiento'));
        var option = {
            tooltip: {
                formatter: "{a} <br/>{b} : {c}%"
            },
            toolbox: {
                show: true,
                feature: {
                    mark: {show: true},
                    restore: {show: true},
                    saveAsImage: {show: true},
                    dataView: {show: true, readOnly: false}
                }
            },
            legend: {
                show: true
            },
            series: [
                {
                    name: 'Cursos',
                    type: 'gauge',
                    startAngle: 210,
                    endAngle: -30,
                    center: ['50%', '70%'],
                    radius: 130,
                    axisLine: {
                        lineStyle: {       // 属性lineStyle控制线条样式
                            width: 15,
                            color: [[0.25, '#ef5350'], [0.75, '#ffa726'], [1, '#26a69a']]
                        },
                    },
                    splitLine: {           // 分隔线
                        show: true,        // 默认显示，属性show控制显示与否
                        length: 10,         // 属性length控制线长
                        lineStyle: {       // 属性lineStyle（详见lineStyle）控制线条样式
                            color: '#333'
                        }
                    },
                    axisTick: {            // 坐标轴小标记
                        splitNumber: 8,   // 每份split细分多少段
                        length: 8        // 属性length控制线长
                    },
                    axisLabel: {
                        textStyle: {       // 其余属性默认使用全局文本样式，详见TEXTSTYLE
                            color: '#000',
                            fontSize: 15,
                            fontWeight: 'bolder'
                        }
                    },

                    title: {
                        show: true,
                        textStyle: {       // 其余属性默认使用全局文本样式，详见TEXTSTYLE
                            color: '#000',
                            fontSize: 15
                        }
                    },
                    detail: {
                        show: true,
                        backgroundColor: 'rgba(0,0,0,0)',
                        borderWidth: 0,
                        width: 40,
                        height: 15,
                        offsetCenter: ['0%', 35],
                        formatter: '{value}%',
                        textStyle: {
                            fontSize: 30
                        }
                    },
                    data: [{
                        value: $("#porcentaje_silabos").val(),
                        name: 'Ingreso de sílabos'
                    }]
                }
            ]
        };
        myChart.setOption(option);



        var data = genData(50);

        option = {
            title: {
                text: '同名数量统计',
                subtext: '纯属虚构',
                left: 'center'
            },
            tooltip: {
                trigger: 'item',
                formatter: '{a} <br/>{b} : {c} ({d}%)'
            },
            legend: {
                type: 'scroll',
                orient: 'vertical',
                right: 10,
                top: 20,
                bottom: 20,
                data: data.legendData,

                selected: data.selected
            },
            series: [
                {
                    name: '姓名',
                    type: 'pie',
                    radius: '55%',
                    center: ['40%', '50%'],
                    data: data.seriesData,
                    emphasis: {
                        itemStyle: {
                            shadowBlur: 10,
                            shadowOffsetX: 0,
                            shadowColor: 'rgba(0, 0, 0, 0.5)'
                        }
                    }
                }
            ]
        };




        function genData(count) {
            var nameList = [
                '赵', '钱', '孙', '李', '周', '吴', '郑', '王', '冯', '陈', '褚', '卫', '蒋', '沈', '韩', '杨', '朱', '秦', '尤', '许', '何', '吕', '施', '张', '孔', '曹', '严', '华', '金', '魏', '陶', '姜', '戚', '谢', '邹', '喻', '柏', '水', '窦', '章', '云', '苏', '潘', '葛', '奚', '范', '彭', '郎', '鲁', '韦', '昌', '马', '苗', '凤', '花', '方', '俞', '任', '袁', '柳', '酆', '鲍', '史', '唐', '费', '廉', '岑', '薛', '雷', '贺', '倪', '汤', '滕', '殷', '罗', '毕', '郝', '邬', '安', '常', '乐', '于', '时', '傅', '皮', '卞', '齐', '康', '伍', '余', '元', '卜', '顾', '孟', '平', '黄', '和', '穆', '萧', '尹', '姚', '邵', '湛', '汪', '祁', '毛', '禹', '狄', '米', '贝', '明', '臧', '计', '伏', '成', '戴', '谈', '宋', '茅', '庞', '熊', '纪', '舒', '屈', '项', '祝', '董', '梁', '杜', '阮', '蓝', '闵', '席', '季', '麻', '强', '贾', '路', '娄', '危'
            ];
            var legendData = [];
            var seriesData = [];
            var selected = {};
            for (var i = 0; i < count; i++) {
                name = Math.random() > 0.65
                    ? makeWord(4, 1) + '·' + makeWord(3, 0)
                    : makeWord(2, 1);
                legendData.push(name);
                seriesData.push({
                    name: name,
                    value: Math.round(Math.random() * 100000)
                });
                selected[name] = i < 6;
            }

            return {
                legendData: legendData,
                seriesData: seriesData,
                selected: selected
            };

            function makeWord(max, min) {
                var nameLen = Math.ceil(Math.random() * max + min);
                var name = [];
                for (var i = 0; i < nameLen; i++) {
                    name.push(nameList[Math.round(Math.random() * nameList.length - 1)]);
                }
                return name.join('');
            }
        }
    </script>
@endsection
