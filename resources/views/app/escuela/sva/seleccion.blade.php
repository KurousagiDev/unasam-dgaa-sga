@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Reporte del Uso del Sistema Virtual de Aprendizaje por Materia')
{{--Contenido--}}
@section('title')
    <h1 class="page-header text-center text-overflow">Estadísticas de uso del Campus digital de aprendizaje</h1>
    <p class="text-light text-center">{{$escuela->nombre}}</p>

@endsection
@section('breadcrumb')
@endsection
@section('content')
    <div class="row">
        <div class="col-md-4 col-md-offset-1">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="text-light text-center text-overflow">Alumnos</h2>
                </div>
                <div class="col-md-12">
                    <div class="panel panel-bordered-primary">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Alumnos que ingresaron al campus</h4>
                                </div>
                                <div class="col-md-12">
                                    <p>Número de alumnos que han ingresado al campus por semestre académico</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{route('escuela.sva.alumnos', [$escuela, config('settings.semestre')])}}"
                                       class="btn btn-primary btn-labeled btn-lg">
                                        <i class="btn-label fa fa-pie-chart"></i>Ver reporte</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @unless(user()->esCoordinadorNivelacion())
                <div class="row">
                    <div class="col-md-12">
                        <div id="demo-panel-network" class="panel panel-bordered-primary">
                            <div class="panel-heading">
                                <h3 class="panel-title">Usuarios promedio del campus</h3>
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
            @endunless
        </div>
        <div class="col-md-4 col-md-offset-1">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="text-light text-center text-overflow">Docentes</h2>
                </div>
                <div class="col-md-12">
                    <div class="panel panel-bordered-mint">
                          <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Docentes que ingresaron al campus</h4>
                                </div>
                                <div class="col-md-12">
                                    <p>Número de docentes que han ingresado al campus por semestre académico</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{route('escuela.sva.docentes', [$escuela, config('settings.semestre')])}}"
                                       class="btn btn-mint btn-labeled btn-lg">
                                        <i class="btn-label fa fa-pie-chart"></i>Ver reporte</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="panel panel-bordered-purple">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Docentes que hacen uso del campus</h4>
                                </div>
                                <div class="col-md-12">
                                    <p>Número de docentes que han subido recursos o actividades por semestre
                                        académico</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{route('escuela.sva.show', [$escuela, config('settings.semestre')])}}"
                                       class="btn btn-purple btn-labeled btn-lg">
                                        <i class="btn-label fa fa-pie-chart"></i>Ver reporte</a>
                                </div>
                            </div>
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
        .text-center {
            vertical-align: middle !important;
        }
    </style>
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