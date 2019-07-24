@extends('layout.principal')
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="col-md-4">
                <div class="panel panel-danger panel-colorful full middle pad-all">
                    <div class="media-left">
                        <div class="pad-hor">
                            <i class="ti-layers-alt icon-5x"></i>
                        </div>
                    </div>
                    <div class="media-right">
                        <p class="text-4x mar-no text-semibold"><font style="vertical-align: inherit;"><font
                                        style="vertical-align: inherit;">{{$total}}</font></font></p>
                        <p class="mar-no text-center"><font style="vertical-align: inherit;"><font
                                        style="vertical-align: inherit;">Horas
                                    <br>registradas</font></font></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="panel panel-warning panel-colorful full middle pad-all">
                    <div class="media-left">
                        <div class="pad-hor">
                            <i class="ti-shine icon-5x"></i>
                        </div>
                    </div>
                    <div class="media-right">
                        <p class="text-4x mar-no text-semibold"><font style="vertical-align: inherit;"><font
                                        style="vertical-align: inherit;">{{$totalM}}</font></font></p>
                        <p class="mar-no text-center"><font style="vertical-align: inherit;"><font
                                        style="vertical-align: inherit;">Horas registradas en el turno "Mañana"</font></font></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="panel panel-success panel-colorful full middle pad-all">
                    <div class="media-left">
                        <div class="pad-hor">
                            <i class="ti-star icon-5x"></i>
                        </div>
                    </div>
                    <div class="media-right">
                        <p class="text-5x mar-no text-semibold"><font style="vertical-align: inherit;"><font
                                        style="vertical-align: inherit;">{{$totalT}}</font></font></p>
                        <p class="mar-no text-center"><font style="vertical-align: inherit;"><font
                                        style="vertical-align: inherit;">Horas registradas en el turno "Tarde"</font></font></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="panel panel-primary panel-bordered-primary" id="app">
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h4>Horas registradas por escuela profesional</h4>
                                <ul class="pagination mar-no">
                                    @foreach ($escuelas as $escuela)
                                        <div class="panel-body">
                                            <div class="pad-btm">
                                                <p class="text-semibold text-main">{{$escuela->nombre}}</p>
                                                <div class="progress progress-md">
                                                    <div class="progress-bar progress-bar-purple" aria-valuenow="15"
                                                         aria-valuemin="0" aria-valuemax="100" style="width: 15%;"
                                                         role="progressbar">
                                                        <span class="sr-only">15%</span>
                                                    </div>
                                                </div>
                                                <small>15% Completed</small>
                                            </div>
                                        </div>
                                    @endforeach
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="panel panel-primary panel-bordered-primary" id="app">
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel panel-info panel-colorful full middle pad-all">
                                    <div class="media-left">
                                        <div class="pad-hor">
                                            <i class="ti-layout-grid3-alt icon-5x"></i>
                                        </div>
                                    </div>
                                    <div class="media-right">
                                        <p class="text-4x mar-no text-semibold"><font style="vertical-align: inherit;"><font
                                                        style="vertical-align: inherit;">{{$num_ambientes}}</font></font></p>
                                        <p class="mar-no text-center"><font style="vertical-align: inherit;"><font
                                                        style="vertical-align: inherit;"> Ambientes utilizados
                                                    <br>(aulas y centros de cómputo)</font></font></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="panel panel-primary panel-bordered-primary" >
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <h4 class="text-center">Cuadro resumen de horas registradas en el semestre: @{{semestre}} </h4>
                                <table class="table table-condensed table-hover" style="font-size: 14px" id="tab">
                                    <thead>
                                    <tr>
                                        <th class="text-center" width="5%">N°</th>
                                        <th class="text-center" width="40%">Dia</th>
                                        <th class="text-center" width="25%">Horas registradas</th>
                                        <th class="text-center" width="30%">%</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td class="text-center">01</td>
                                        <td class="text-center">Lunes</td>
                                        <td class="text-center">{{$totalLU}}</td>
                                        <td class="no-bord-rgt text-center">
                                            {{sprintf('%0.2f',$totalLU/$total*100)}}
                                            %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$totalLU/$total*100}}%"
                                                     class="progress-bar {{$totalLU/$total*100<=50?'progress-bar-warning':'progress-bar-success'}}">
                                                    {{sprintf('%0.2f',$totalLU/$total*100)}}
                                                    %
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">02</td>
                                        <td class="text-center">Martes</td>
                                        <td class="text-center">{{$totalMA}}</td>
                                        <td class="no-bord-rgt text-center">
                                            {{sprintf('%0.2f',$totalMA/$total*100)}}
                                            %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$totalMA/$total*100}}%"
                                                     class="progress-bar {{$totalMA/$total*100<=50?'progress-bar-warning':'progress-bar-success'}}">
                                                    {{sprintf('%0.2f',$totalMA/$total*100)}}
                                                    %
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">03</td>
                                        <td class="text-center">Miercoles</td>
                                        <td class="text-center">{{$totalMI}}</td>
                                        <td class="no-bord-rgt text-center">
                                            {{sprintf('%0.2f',$totalMI/$total*100)}}
                                            %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$totalMI/$total*100}}%"
                                                     class="progress-bar {{$totalMI/$total*100<=50?'progress-bar-warning':'progress-bar-success'}}">
                                                    {{sprintf('%0.2f',$totalMI/$total*100)}}
                                                    %
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">04</td>
                                        <td class="text-center">Jueves</td>
                                        <td class="text-center">{{$totalJU}}</td>
                                        <td class="no-bord-rgt text-center">
                                            {{sprintf('%0.2f',$totalJU/$total*100)}}
                                            %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$totalJU/$total*100}}%"
                                                     class="progress-bar {{$totalJU/$total*100<=50?'progress-bar-warning':'progress-bar-success' }}">
                                                    {{sprintf('%0.2f',$totalJU/$total*100)}}
                                                    %
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">05</td>
                                        <td class="text-center">Viernes</td>
                                        <td class="text-center">{{$totalVI}}</td>
                                        <td class="no-bord-rgt text-center">
                                            {{sprintf('%0.2f',$totalVI/$total*100)}}
                                            %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$totalVI/$total*100}}%"
                                                     class="progress-bar {{$totalVI/$total*100<=50?'progress-bar-warning':'progress-bar-success'}}">
                                                    {{sprintf('%0.2f',$totalVI/$total*100)}}
                                                    %
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">06</td>
                                        <td class="text-center">Sabado</td>
                                        <td class="text-center">{{$totalSA}}</td>
                                        <td class="no-bord-rgt text-center">
                                            {{sprintf('%0.2f',$totalSA/$total*100)}}
                                            %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$totalSA/$total*100}}%"
                                                     class="progress-bar {{$totalSA/$total*100<=50?'progress-bar-warning':'progress-bar-success'}}">
                                                    {{sprintf('%0.2f',$totalSA/$total*100)}}
                                                    %
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel panel-primary panel-bordered-primary">
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            <div id="columnchart_material" style="width: 550px; height: 300px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
@section('js')
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
        new Vue({
            el: "#app",
            data: {

                facultad: 0,
                semestre: '{{config('settings.semestre')}}'

            },
            ready: function () {

                $('#btn_seleccionar').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });

            },
            methods: {},
            computed: {
                link: function () {
                    return '/facultad/' + this.facultad + '/distribucion/' + this.semestre
                }
            }
        });
        google.charts.load('current', {'packages': ['bar']});
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = google.visualization.arrayToDataTable([
                ['Dia', '% de horas'],
                ['Lunes', {{$totalLU/$total*100}}],
                ['Martes', {{$totalMA/$total*100}}],
                ['Miercoles', {{$totalMI/$total*100}}],
                ['Jueves',  {{$totalJU/$total*100}}],
                ['Viernes',  {{$totalVI/$total*100}}],
                ['Sabado',  {{$totalSA/$total*100}}]
            ]);

            var options = {
                chart: {
                    title: 'Gráfico resumen',
                    subtitle: 'Horas registradas en el semestre: ' + '{{config('settings.semestre')}}',
                }
            };

            var chart = new google.charts.Bar(document.getElementById('columnchart_material'));

            chart.draw(data, google.charts.Bar.convertOptions(options));
        }
    </script>


@endsection