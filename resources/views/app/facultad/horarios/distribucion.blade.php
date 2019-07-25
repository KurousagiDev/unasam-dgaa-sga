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
                                        style="vertical-align: inherit;">Horas registradas en el turno
                                    "Mañana"</font></font></p>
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
                                        style="vertical-align: inherit;">Horas registradas en el turno
                                    "Tarde"</font></font></p>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-md-4">
            <div class="panel panel-primary panel-bordered-primary" id="app">
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h4 class="text-center text-bold">{{$num_ambientes}} Ambientes utilizados (aulas y
                                    centros de cómputo)</h4>
                            </div>
                            <div class="col-md-12">
                                <h4>Horas registradas por escuela profesional</h4>
                                <ul class="pagination mar-no">
                                    @php($suma=0)
                                    @php($k=0)
                                    @foreach ($escuelas as $escuela)
                                        @php($k++)

                                        <div class="pad-btm">
                                            <p class="text-semibold text-main">{{$k.') '}}{{$escuela->nombre}}</p>
                                            @php($suma=$dist->where('escuela_id',$escuela->escuela_id)->sum('horas_registradas'))
                                            {{sprintf('%0.2f',$suma/$total*100)}}
                                            %
                                            @if($suma==0)
                                                @php($suma=1)
                                            @endif
                                            <div class="progress progress-sm">
                                                <div style="width:{{$suma/$total*100}}%"
                                                     class="progress-bar {{$suma/$total*100<=50?'progress-bar-info':'progress-bar-success'}}">
                                                    {{sprintf('%0.2f',$suma/$total*100)}}
                                                    %
                                                </div>
                                            </div>
                                            <small>{{$suma}} horas registradas</small>

                                        </div>
                                        <div class="pad-btm">
                                            @php($sumaM=$dist->where('escuela_id',$escuela->escuela_id)->where('turno','M')->sum('horas_registradas'))
                                            {{sprintf('%0.2f',$sumaM/$suma*100)}}
                                            %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$sumaM/$suma*100}}%"
                                                     class="progress-bar {{$sumaM/$suma*100<=50?'progress-bar-warning':'progress-bar-warning'}}">
                                                    {{sprintf('%0.2f',$sumaM/$suma*100)}}
                                                    %
                                                </div>
                                            </div>
                                            <small>{{$sumaM}} Horas registradas en el turno "Mañana"</small>

                                        </div>
                                        <div class="pad-btm">
                                            @php($sumaT=$dist->where('escuela_id',$escuela->escuela_id)->where('turno','T')->sum('horas_registradas'))
                                            {{sprintf('%0.2f',$sumaT/$suma*100)}}
                                            %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$sumaT/$suma*100}}%"
                                                     class="progress-bar {{$sumaT/$suma*100<=50?'progress-bar-success':'progress-bar-success'}}">
                                                    {{sprintf('%0.2f',$sumaT/$suma*100)}}
                                                    %
                                                </div>
                                            </div>
                                            <small>{{$sumaT}} Horas registradas en el turno "Tarde"</small>

                                        </div>
                                    @endforeach
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-md-8">
            <div class="panel panel-primary panel-bordered-primary">
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <h4 class="text-center">Cuadro resumen de horas registradas en el
                                    semestre: @{{semestre}} </h4>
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
                                                     class="progress-bar {{'progress-bar-purple'}}">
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
                                                     class="progress-bar {{'progress-bar-purple'}}">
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
                                                     class="progress-bar {{'progress-bar-purple'}}">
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
                                                     class="progress-bar {{'progress-bar-purple' }}">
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
                                                     class="progress-bar {{'progress-bar-purple'}}">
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
                                                     class="progress-bar {{'progress-bar-purple'}}">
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
                            <div id="columnchart_material" style="width: 700px; height: 350px;"></div>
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