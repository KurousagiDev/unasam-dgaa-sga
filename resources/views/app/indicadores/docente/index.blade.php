@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Indicadores de docentes</h1>
    <p></p>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-3">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Filtros
                    </h3>
                </div>
                <div class="panel-body" id="panel_cumplimiento" data-target="#panel_cumplimiento">
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <input type="hidden" id="ruta" value="{{route('indicadores.docentes.index')}}">
                            <label for="semestre" class="control-badge">Semestres: </label>
                            <div class="row">
                                <div class="col-md-6">
                                    <select v-select="semestre_inicio" class="form-control" id="semestre_fin"
                                            name="semestre_fin"
                                            v-model="semestre_inicio" style="font-size: 12px">
                                        <option value="0">Desde ...</option>
                                        @foreach($semestres as $semestre)
                                            <option value="{{$semestre->Semestre}}">{{$semestre->Semestre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <select v-select="semestre_fin" class="form-control" id="semestre_fin"
                                            name="semestre_fin"
                                            v-model="semestre_fin" style="font-size: 12px">
                                        <option value="0">
                                            <Hasta></Hasta>
                                            ...
                                        </option>
                                        @foreach($semestres as $semestre)
                                            <option value="{{$semestre->Semestre}}">{{$semestre->Semestre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="departamento" class="control-badge">Departamento académico</label>
                            <select v-selectmultiple="departamentos" class="form-control" id="departamento"
                                    name="departamento" multiple
                                    v-model="departamentos" style="font-size: 12px">
                                <option value="0">Todos los departamentos</option>
                                @foreach($departamentos as $departamento)
                                    <option value="{{$departamento->id}}">{{$departamento->nombre}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group pull-right">
                                <button class="btn btn-primary btn-labeled fa fa-hand-pointer-o"
                                        id="btn_seleccionar"
                                        v-on:click="obtenerDocentes()"
                                        data-toggle="panel-overlay">Seleccionar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="form-group" id="table_buttons_container"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="panel">
                <div class="panel-heading">
                    <div class="panel-control">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#tabs_graficos" data-toggle="tab">Gráficos</a></li>
                            <li><a href="#tabs_detalles" data-toggle="tab">Detalles</a></li>
                        </ul>
                    </div>
                    <h3 class="panel-title">Datos</h3>
                </div>
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane fade in active" id="tabs_graficos">
                            <div class="row">
                                <div id="main" style="width:100%; height:400px;"></div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tabs_detalles">
                            <div class="row table-responsive"  v-if="docentes.length > 0">
                                <table id="tabla_datos" class="table table-condensed" style="font-size: 11px">
                                    <thead>
                                    <tr>
                                        <th>Semestre</th>
                                        <th>Departamento</th>
                                        <th>Horas Teoria</th>
                                        <th>%</th>
                                        <th>Horas Práctica</th>
                                        <th>%</th>
                                        <th>Horas Totales</th>
                                        <th>%</th>
                                        <th>Docentes</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="docente in docentes">
                                        <td>@{{ docente.semestre }}</td>
                                        <td>@{{ docente.departamento_id }}</td>
                                        <td>@{{ docente.suma_horas_teoria }}</td>
                                        <td>@{{ docente.promedio_horas_teoria }}</td>
                                        <td>@{{ docente.suma_horas_practica }}</td>
                                        <td>@{{ docente.promedio_horas_practica }}</td>
                                        <td>@{{ docente.suma_horas_totales }}</td>
                                        <td>@{{ docente.promedio_horas_totales }}</td>
                                        <td>@{{ docente.numero_docentes }}</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/echarts.common.min.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                departamentos: [
                    0
                ],
                semestre_inicio: '2014-1',
                semestre_fin: '{{config('settings.semestre')}}',
                ruta: '',
                docentes: [],
                datos_grafico: [],
                semestres: [],
                nombres: []
            },
            ready: function () {
                $("#panel_cumplimiento").niftyOverlay();
                this.ruta = $("#ruta").val();
            },
            methods: {
                obtenerDocentes: function () {
                    var self = this;
                    $("#panel_cumplimiento").niftyOverlay('show');
                    $("#tabla_datos").DataTable().destroy();

                    this.$http.get(this.ruta + '/' + this.semestre_inicio + '/' + this.semestre_fin, {
                        departamentos: this.departamentos
                    }).then(function (response) {
                        this.docentes = response.data.docentes;
                        this.nombres = response.data.nombres;
                        this.semestres = response.data.semestres;
                        this.datos_grafico = response.data.datos_grafico;
                        Vue.nextTick(function () {
                            self.iniciarDataTable('#tabla_datos', '#table_buttons_container', 10);
                        });
                        this.iniciarGrafico();
                        $("#panel_cumplimiento").niftyOverlay('hide');
                    }).catch(function () {
                        $("#panel_cumplimiento").niftyOverlay('hide');
                    });
                },
                iniciarGrafico: function(){
                    var myChart = echarts.init(document.getElementById('main'));

                    // specify chart configuration item and data
                    var option = {
                        title: {
                            text: 'Docentes por departamento'
                        },
                        tooltip: {},
                        legend: {
                            data: this.nombres
                        },
                        xAxis: {
                            data: this.semestres
                        },
                        yAxis: {},
                        series: this.datos_grafico
                    };

                    // use configuration item and data specified to show chart
                    myChart.setOption(option);
                }
            }
        });
    </script>
@endsection
