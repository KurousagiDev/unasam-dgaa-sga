@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Indicadores de docentes</h1>
    <p></p>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-4">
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
            </div>
        </div>
        <div class="col-md-8">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Datos</h3>
                </div>
                <div class="panel-body">
                    <table class="table table-condensed" style="font-size: 11px">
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
@endsection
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">

@endsection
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
                docentes: []
            },
            ready: function () {
                $("#panel_cumplimiento").niftyOverlay();
                this.ruta = $("#ruta").val();
            },
            methods: {
                obtenerDocentes: function () {
                    $("#panel_cumplimiento").niftyOverlay('show');
                    this.$http.get(this.ruta + '/' + this.semestre_inicio + '/' + this.semestre_fin, {
                        departamentos: this.departamentos
                    }).then(function (response) {
                        this.docentes = response.data.docentes;
                        $("#panel_cumplimiento").niftyOverlay('hide');
                    }).catch(function () {
                        $("#panel_cumplimiento").niftyOverlay('hide');
                    });
                }
            }
        });
    </script>
@endsection
