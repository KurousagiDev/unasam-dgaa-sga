@extends('layout.principal')
@section('title')
    <div class="text-center">
        <h1 class="page-header text-center">Sistema de Gestión Académica</h1>
        <p1 class="text-light text-center">Universidad Nacional Santiago Antúnez de Mayolo</p1>
    </div>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-3">
            <div class="panel">
                <div class="panel-body text-center bg-purple">
                    <img alt="Avatar" class="img-lg img-circle img-border mar-btm" src="/images/av5.png">

                    <h4 class="text-light">COORPRUEBAS</h4>
                    <p class="text-sm">Coordinador de ciclo de nivelación</p>
                    <ul class="list-unstyled text-center pad-top mar-no row">
                        <li class="col-xs-4">
                            <span class="text-lg text-semibold">26</span>
                            <p class="text-sm mar-no">Escuelas</p>
                        </li>
                        <li class="col-xs-4">
                            <span class="text-lg text-semibold">19</span>
                            <p class="text-sm mar-no">Departamentos</p>
                        </li>
                        <li class="col-xs-4">
                            <span class="text-lg text-semibold">11</span>
                            <p class="text-sm mar-no">Facultades</p>
                        </li>
                    </ul>
                </div>
                <div class="list-group bg-trans">
                    <a class="list-group-item" href="/escuela/25"><span class="label label-info pull-right">Ir al dashboard</span> <i class="demo-pli-information icon-lg icon-fw"></i> Dashboard Escuela</a>
                    <a class="list-group-item" href="/departamento/52"><span class="label label-success pull-right">Ir al dashboard</span> <i class="demo-pli-mine icon-lg icon-fw"></i> Dashboard Departamento</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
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
        <div class="col-md-3">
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
        <div class="col-sm-3">
            <div class="panel">
                <div class="pad-all bg-danger text-center">
                    <div id="grafico_matriculas_validadas" data-percent="35" class="pie-title-center">
                        <span class="pie-value">35%</span>
                    </div>
                </div>
                <div class="pad-all text-center">
                    <p class="text-semibold mar-no">Sílabos ingresados</p>

                    <p class="text-2x">76 de 305</p>

                    <div class="row">
                        <a href="/departamento/56/cumplimiento" class="btn btn-danger btn-block">Ver
                            detalles</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-colorful panel-warning">
                        <div class="pad-all text-center">

                            <!--Gauge placeholder-->
                            <canvas id="demo-gauge" height="120" class="canvas-responsive"></canvas>
                            <p>
                                <span id="demo-gauge-text" class="text-lg text-semibold"></span>% ingresados
                            </p>
                        </div>
                        <div class="pad-ver bg-trans-dark">
                            <ul class="list-unstyled row text-center">
                                <li class="col-xs-12">
                                    Evaluaciones de recursos digitales ingresadas: <br>
                                    <b>15 de 305 pendientes</b>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>
                @include('home.widgets._widget_mainlink_small', ['size' => 12, 'bg' => 'mint', 'icon' => 'fa-pie-chart',
               'text' => 'Estadísticas CDA', 'desc'=>'Ver detalles de ingresos y uso del campus', 'a' => route('escuela.sva.seleccion', user()->escuelas->first())])
            </div>
        </div>
        <div class="col-md-8">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Número de usuarios que ingresaron al SVA en los últimos 7 días</h3>
                </div>
                <!--Chart information-->
                <div class="panel-body">
                    <div class="row mar-top">
                        <div class="col-md-12">
                            <div id="demo-bar-chart" style="height: 250px; padding: 0px; position: relative;">

                            </div>
                            <hr class="new-section-xs bord-no">
                            <ul class="list-inline text-center">
                                <li><span class="label label-info">354</span> Alumnos</li>
                                <li><span class="label label-warning">74</span> Docentes</li>
                            </ul>
                            <br>
                            Promedio de ingresos por usuario
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="panel panel-bordered-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Campus virtual</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6 text-center">
                            <h4>Alumnos que utilizan el campus virtual (SVA)</h4>
                        </div>
                        <div class="col-md-6 text-center">
                            <h4>Docentes que utilizan el campus virtual (SVA)</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6"  id="campus" style="height: 200px">

                        </div>
                        <div class="col-md-6"  id="campus2" style="height: 200px">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{asset('js/plugins/jquery.flot.min.js')}}"></script>
    <script src="{{asset('js/plugins/jquery.flot.resize.min.js')}}"></script>
    <script src="{{asset('js/plugins/jquery.flot.pie.min.js')}}"></script>
    <script src="{{asset('js/plugins/jquery.flot.tooltip.min.js')}}"></script>
    <script src="{{asset('js/plugins/easypiechart.min.js')}}"></script>
    <script src="{{asset('js/plugins/sparkline.js')}}"></script>
    <script src="{{asset('js/plugins/gauge.js')}}"></script>
    <script>
        var dwData = [[1, 24], [2, 34], [3, 33], [4, 22], [5, 28], [6, 60], [7, 60], [8, 70], [9, 67], [10, 86], [11, 86], [12, 113], [13, 130], [14, 114], [15, 80], [16, 109], [17, 100], [18, 105], [19, 110], [20, 102], [21, 107], [22, 60], [23, 67], [24, 76], [25, 73], [26, 94], [27, 135], [28, 154], [29, 120], [30, 100], [31, 130], [32, 100], [33, 60], [34, 70], [35, 67], [36, 86], [37, 86], [38, 113], [39, 130], [40, 114], [41, 80], [42, 109], [43, 100], [44, 105], [45, 110], [46, 102], [47, 107], [48, 60], [49, 67], [50, 76], [51, 73], [52, 94], [53, 79]],
            upData = [[1, 2], [2, 22], [3, 7], [4, 6], [5, 17], [6, 15], [7, 17], [8, 7], [9, 18], [10, 18], [11, 18], [12, 29], [13, 23], [14, 10], [15, 22], [16, 7], [17, 6], [18, 17], [19, 15], [20, 17], [21, 7], [22, 18], [23, 18], [24, 18], [25, 29], [26, 13], [27, 2], [28, 22], [29, 7], [30, 6], [31, 17], [32, 15], [33, 17], [34, 7], [35, 18], [36, 18], [37, 18], [38, 29], [39, 23], [40, 10], [41, 22], [42, 7], [43, 6], [44, 17], [45, 15], [46, 17], [47, 7], [48, 18], [49, 18], [50, 18], [51, 29], [52, 13], [53, 24]];


        $(document).on('nifty.ready', function () {


            // GAUGE PLUGIN
            // =================================================================
            // Require Gauge.js
            // -----------------------------------------------------------------
            // http://bernii.github.io/gauge.js/
            // =================================================================
            var opts = {
                lines: 10, // The number of lines to draw
                angle: 0, // The length of each line
                lineWidth: 0.41, // The line thickness
                pointer: {
                    length: 0.75, // The radius of the inner circle
                    strokeWidth: 0.035, // The rotation offset
                    color: 'rgba(0, 0, 0, 0.38)' // Fill color
                },
                limitMax: 'true', // If true, the pointer will not go past the end of the gauge
                colorStart: '#fff', // Colors
                colorStop: '#fff', // just experiment with them
                strokeColor: '#916021', // to see which ones work best for you
                generateGradient: true
            };


            var target = document.getElementById('demo-gauge'); // your canvas element
            var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
            gauge.maxValue = 100; // set max gauge value
            gauge.animationSpeed = 32; // set animation speed (32 is default value)
            gauge.set(6); // set actual value
            gauge.setTextField(document.getElementById("demo-gauge-text"));




            $('#grafico_matriculas_validadas2').easyPieChart({
                barColor: '#ffffff',
                scaleColor: '#037684',
                trackColor: '#037684',
                lineCap: 'round',
                lineWidth: 8,
                /*      onStep: function (from, to, percent) {
                          $(this.el).find('.pie-value').text(Math.round(percent) + '%');
                      }*/
            });
            $('#grafico_matriculas_validadas').easyPieChart({
                barColor: '#ffffff',
                scaleColor: '#84191a',
                trackColor: '#841729',
                lineCap: 'round',
                lineWidth: 8,
                /*      onStep: function (from, to, percent) {
                          $(this.el).find('.pie-value').text(Math.round(percent) + '%');
                      }*/
            });

            var data1 = [
                {
                    label: 'Ingresaron',
                    data: 76
                },
                {
                    label: 'No ingresaron',
                    data: 103
                }
            ];
            var data2 = [
                {
                    label: 'Ingresaron',
                    data: 2251
                },
                {
                    label: 'No ingresaron',
                    data: 2658
                }
            ];


            $.plot('#campus', data1, {
                series: {
                    pie: {
                        show: true,
                        radius: 1,
                        label: {
                            show: true,
                            radius: 3 / 4,
                            formatter: function (label, series) {
                                return '<div style=\"text-align:center;padding:5px;color:white;font-size:10px\">' + label + ' : ' + Math.round(series.percent) + '%</div>';
                            },
                            background: {
                                opacity: 0.8,
                                color: '#323232'
                            }
                        }
                    }
                },
                legend: {
                    show: false
                },
                tooltip: {
                    show: true,
                    content: '%p.0%, %s, n=%n', // show percentages, rounding to 2 decimal places
                    shifts: {
                        x: 20,
                        y: 0
                    },
                    defaultTheme: false
                }
            });
            $.plot('#campus2', data2, {
                series: {
                    pie: {
                        show: true,
                        radius: 1,
                        label: {
                            show: true,
                            radius: 3 / 4,
                            formatter: function (label, series) {
                                return '<div style=\"text-align:center;padding:5px;color:white;font-size:10px\">' + label + ' : ' + Math.round(series.percent) + '%</div>';
                            },
                            background: {
                                opacity: 0.8,
                                color: '#323232'
                            }
                        }
                    }
                },
                legend: {
                    show: false
                },
                tooltip: {
                    show: true,
                    content: '%p.0%, %s, n=%n', // show percentages, rounding to 2 decimal places
                    shifts: {
                        x: 20,
                        y: 0
                    },
                    defaultTheme: false
                }
            });


            var d1 = [[0, 220], [1, 370], [2, 320], [3, 209], [4, 415], [5, 170], [6, 185], [7, 273]],
                d2 = [[0, 85], [1, 45], [2, 58], [3, 35], [4, 95], [5, 25], [6, 65], [7, 12]],
                d3 = [[0, 50], [1, 30], [2, 80], [3, 29], [4, 95], [5, 70], [6, 15], [7, 73]];

            $.plot("#demo-bar-chart", [
                {
                    label: "Alumnos",
                    data: d1
                },{
                    label: "Docentes",
                    data: d2
                }],{
                series: {
                    bars: {
                        show: true,
                        lineWidth: 0,
                        barWidth: 0.25,
                        align: "center",
                        order: 1,
                        fillColor: { colors: [ { opacity: .9 }, { opacity: .9 } ] }
                    }
                },
                colors: ['#03a9f4', '#ffb300', '#e3e8ee'],
                grid: {
                    borderWidth: 0,
                    hoverable: true,
                    clickable: true
                },
                yaxis: {
                    ticks: 4, tickColor: 'rgba(0,0,0,.02)'
                },
                xaxis: {
                    ticks: 7,
                    tickColor: 'transparent'
                },
                tooltip: {
                    show: true,
                    content: "<div class='flot-tooltip text-center'><h5 class='text-main'>%s</h5>%y.0 </div>"
                }
            });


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
                colors: ['#b5bfc5', '#25476a'],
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