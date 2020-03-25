@extends('layout.principal')
@section('title')
    <div class="text-center">
        <h1 class="page-header text-center">Sistema de Gestión Académica</h1>
        <p1 class="text-light text-center">Universidad Nacional Santiago Antúnez de Mayolo</p1>
    </div>
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-6">
            <div class="panel">
                <div class="panel-body text-center clearfix">
                    <div class="col-sm-4 pad-top">
                        <div class="text-lg">
                            <p class="text-5x text-thin text-main">{{$datos->alumnos_matriculados + $datos->docentes + 101}}</p>
                        </div>
                        <p class="text-sm text-bold text-uppercase">Usuarios del SGA</p>
                    </div>
                    <div class="col-sm-8">

                        <button class="btn btn-pink mar-ver">Ver indicadores</button>
                        <p class="text-xs">Indicadores de gestión generales de la Universidad. <br> En el
                            semestre {{config('settings.semestre')}}</p>
                        <ul class="list-unstyled text-center bord-top pad-top mar-no row">
                            <li class="col-xs-4">
                                <span class="text-lg text-semibold text-main">{{$datos->escuelas_con_cursos}}</span>
                                <p class="text-sm text-muted mar-no">Escuelas</p>
                            </li>
                            <li class="col-xs-4">
                                <span class="text-lg text-semibold text-main">11</span>
                                <p class="text-sm text-muted mar-no">Facultades</p>
                            </li>
                            <li class="col-xs-4">
                                <span class="text-lg text-semibold text-main">{{$datos->cursos_aperturados}}</span>
                                <p class="text-sm text-muted mar-no">Cursos ofertados</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="panel panel-success panel-colorful">
                <div class="pad-all">
                    <p class="text-lg text-semibold"><i class="demo-pli-data-storage icon-fw"></i>Matriculas</p>
                </div>
                <div class="list-group bg-trans pad-btm">
                    <a class="list-group-item"
                       href="{{route('escuela.alumnos.index', [user()->escuelas()->first()->id])}}">
                        <i class="pli-students icon-lg icon-fw"></i>
                        <span class="pull-right text-bold">{{$datos->alumnos_matriculados}}</span>
                        Alumnos
                    </a>
                    <a class="list-group-item" href="{{route('cursos.index')}}">
                        <i class="pli-books icon-lg icon-fw"></i>
                        <span class="pull-right text-bold">{{$datos->cursos_aperturados}}</span>
                        Cursos
                    </a>
                    <a class="list-group-item" href="{{route('escuela.index')}}">
                        <i class="pli-building icon-lg icon-fw"></i>
                        <span class="pull-right text-bold">{{$datos->escuelas_con_cursos}}</span>
                        Escuelas
                    </a>
                </div>
                <div class="pad-btm text-center">
                    <a href="{{route('alumno.index')}}"
                       class="btn btn-success btn-labeled fa fa-search">Buscar alumnos</a>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="panel panel-info panel-colorful">
                <div class="pad-all">
                    <p class="text-lg text-semibold"><i class="demo-pli-data-storage icon-fw"></i>Docentes</p>
                </div>
                <div class="list-group bg-trans pad-btm">
                    <a class="list-group-item" href="#">
                        <i class="pli-id-2 icon-lg icon-fw"></i>
                        <span class="pull-right text-bold">{{$datos->docentes_nombrados}}</span>
                        Nombrados
                    </a>
                    <a class="list-group-item" href="#">
                        <i class="pli-paper icon-lg icon-fw"></i>
                        <span class="pull-right text-bold">{{$datos->docentes_contratados}}</span>
                        Contratados
                    </a>
                    <a class="list-group-item" href="#">
                        <i class="pli-professor icon-lg icon-fw"></i>
                        <span class="pull-right text-bold">{{$datos->docentes}}</span>
                        Total
                    </a>
                </div>
                <div class="pad-btm text-center">
                    <a href="{{route('trabajador.index')}}"
                       class="btn btn-info btn-labeled fa fa-search">Buscar docentes</a>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="row">
                <div class="col-md-12">
                    <div id="demo-panel-network" class="panel panel-bordered-primary">
                        <div class="panel-heading">
                            <h3 class="panel-title">Usuarios promedio del campus por día</h3>
                        </div>
                        <div class="panel-body">
                            <div id="demo-chart-network" style="height: 255px; padding: 0px; position: relative;">

                            </div>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5>Suma de alumnos que ingresaron al campus:</h5> {{$usos->sum('alumnos')}}
                                </div>
                                <div class="col-md-12">
                                    <h5>Promedio de alumnos que ingresaron al campus:</h5> {{$usos->avg('alumnos')}}
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <h5>Suma de docentes que ingresaron al campus:</h5> {{$usos->sum('docentes')}}
                                </div>
                                <div class="col-md-12">
                                    <h5>Promedio de docentes que ingresaron al
                                        campus:</h5> {{$usos->avg('docentes')}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="row">
                <div class="col-md-6">
                    <div class="panel panel-warning panel-colorful">
                        <div class="pad-all">
                            <p class="text-lg text-semibold">Docentes que ingresaron al campus</p>
                            <p class="mar-no">
                                <span class="pull-right text-bold">{{$datos->docentes_usuarios}}</span> Usuarios
                            </p>
                            <p class="mar-no">
                                <span class="pull-right text-bold">{{$datos->docentes}}</span> Total
                            </p>
                        </div>
                        <div class="pad-all">
                            <div class="pad-btm">
                                <div class="progress progress-sm">
                                    <div style="width: {{100*round($datos->docentes_usuarios/$datos->docentes,2)}}%;" class="progress-bar progress-bar-light">
                                        <span class="sr-only">{{100*round($datos->docentes_usuarios/$datos->docentes,2)}}%</span>
                                    </div>
                                </div>
                                {{100*round($datos->docentes_usuarios/$datos->docentes,2)}}%
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="panel panel-danger panel-colorful">
                        <div class="pad-all">
                            <p class="text-lg text-semibold">Alumnos que ingresaron al campus</p>
                            <p class="mar-no">
                                <span class="pull-right text-bold">{{$datos->alumnos_usuarios}}</span> Usuarios
                            </p>
                            <p class="mar-no">
                                <span class="pull-right text-bold">{{$datos->alumnos_matriculados}}</span> Total
                            </p>
                        </div>
                        <div class="pad-all">
                            <div class="pad-btm">
                                <div class="progress progress-sm">
                                    <div style="width: {{100*round($datos->alumnos_usuarios/$datos->alumnos_matriculados,2)}}%;" class="progress-bar progress-bar-light">
                                        <span class="sr-only">{{100*round($datos->alumnos_usuarios/$datos->alumnos_matriculados,2)}}%</span>
                                    </div>
                                </div>
                                {{100*round($datos->alumnos_usuarios/$datos->alumnos_matriculados,2)}}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                @include('home.widgets._widget_mainlink_small', ['size' => 12, 'bg' => 'mint', 'icon' => 'fa-pie-chart',
                'text' => 'Estadísticas CDA', 'desc'=>'Ver detalles de ingresos y uso del campus', 'a' => route('escuela.sva.seleccion', user()->escuelas->first())])
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{asset('js/plugins/jquery.flot.min.js')}}"></script>
    <script src="{{asset('js/plugins/jquery.flot.resize.min.js')}}"></script>
    <script src="{{asset('js/plugins/jquery.flot.tooltip.min.js')}}"></script>
    <script src="{{asset('js/plugins/sparkline.js')}}"></script>
    <script>
        var dwData = [[1, 24], [2, 34], [3, 33], [4, 22], [5, 28], [6, 60], [7, 60], [8, 70], [9, 67], [10, 86], [11, 86], [12, 113], [13, 130], [14, 114], [15, 80], [16, 109], [17, 100], [18, 105], [19, 110], [20, 102], [21, 107], [22, 60], [23, 67], [24, 76], [25, 73], [26, 94], [27, 135], [28, 154], [29, 120], [30, 100], [31, 130], [32, 100], [33, 60], [34, 70], [35, 67], [36, 86], [37, 86], [38, 113], [39, 130], [40, 114], [41, 80], [42, 109], [43, 100], [44, 105], [45, 110], [46, 102], [47, 107], [48, 60], [49, 67], [50, 76], [51, 73], [52, 94], [53, 79]],
            upData = [[1, 2], [2, 22], [3, 7], [4, 6], [5, 17], [6, 15], [7, 17], [8, 7], [9, 18], [10, 18], [11, 18], [12, 29], [13, 23], [14, 10], [15, 22], [16, 7], [17, 6], [18, 17], [19, 15], [20, 17], [21, 7], [22, 18], [23, 18], [24, 18], [25, 29], [26, 13], [27, 2], [28, 22], [29, 7], [30, 6], [31, 17], [32, 15], [33, 17], [34, 7], [35, 18], [36, 18], [37, 18], [38, 29], [39, 23], [40, 10], [41, 22], [42, 7], [43, 6], [44, 17], [45, 15], [46, 17], [47, 7], [48, 18], [49, 18], [50, 18], [51, 29], [52, 13], [53, 24]];


        $(document).on('nifty.ready', function() {
            $.plot('#demo-chart-network', [
                {
                    label: 'Alumnos',
                    data: {!! $alumnos !!},
                    lines: {
                        show: true,
                        lineWidth: 0,
                        fill: true,
                        fillColor: {
                            colors: [{
                                opacity: 0.2
                            }, {
                                opacity: 0.2
                            }]
                        }
                    },
                    points: {
                        show: false
                    }
                },
                {
                    label: 'Docentes',
                    data: {!! $docentes !!},
                    lines: {
                        show: true,
                        lineWidth: 0,
                        fill: true,
                        fillColor: {
                            colors: [{
                                opacity: 0.9
                            }, {
                                opacity: 0.9
                            }]
                        }
                    },
                    points: {
                        show: false
                    }
                }
            ], {
                series: {
                    lines: {
                        show: true
                    },
                    points: {
                        show: true
                    },
                    shadowSize: 0 // Drawing is faster without shadows
                },
                colors: ['#b5bfc5','#25476a'],
                legend: {
                    show: true,
                    position: 'nw',
                    margin: [0, 0]
                },
                grid: {
                    borderWidth: 0,
                    hoverable: true,
                    clickable: true
                },
                yaxis: {
                    show: false,
                    ticks: 5,
                    tickColor: 'rgba(0,0,0,.1)'
                },
                xaxis: {
                    show: true,
                    ticks: {!! $alumnos->count() !!},
                    tickColor: 'transparent'
                },
                tooltip: {
                    show: true,
                    content: "<div class='flot-tooltip text-center'><h5 class='text-main'>%s</h5>%y.0</div>"
                }
            });
        });
    </script>
@endsection