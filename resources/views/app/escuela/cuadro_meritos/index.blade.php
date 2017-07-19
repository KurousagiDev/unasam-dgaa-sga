@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Reporte de cuadro de méritos - ' . $escuela->nombre)
@section('title')
    <h1 class="page-header text-overflow">Reporte de cuadro de méritos - {{$escuela->nombre}}</h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Filtros</h3>
                </div>
                <div class="panel-body" id="panel_filtros" data-target="#panel_filtros">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="escuela" class="control-label">Escuela</label>
                                    <select name="escuela" v-model="escuela" id="escuela" class="form-control">
                                        <option :value="escuela.id"
                                                v-for="escuela in escuelas">@{{ escuela.nombre }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="semestre" class="control-label">Semestre</label>
                                    <select class="form-control" id="semestre" name="semestre" v-model="semestre">
                                        <option :value="semestre.Semestre"
                                                v-for="semestre in semestres">@{{semestre.Semestre}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <h5>Tipo de reporte</h5>
                    <form :action="'/escuela/'+escuela+'/cuadro_meritos/'+ semestre" method="GET">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input required type="radio" v-model="tipo_reporte" value="1" id="tipo_reporte1"
                                           data-labelauty="General por semestre"
                                           name="tipo_reporte">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input required type="radio" v-model="tipo_reporte" value="3" id="tipo_reporte3"
                                           data-labelauty="Acumulado"
                                           name="tipo_reporte">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input required type="radio" v-model="tipo_reporte" value="2" id="tipo_reporte2"
                                           data-labelauty="General por semestre por ciclo"
                                           name="tipo_reporte">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input required type="radio" v-model="tipo_reporte" value="4" id="tipo_reporte4"
                                           data-labelauty="Acumulado por ciclo"
                                           name="tipo_reporte">
                                </div>
                            </div>
                        </div>
                        <div class="row" v-if="tipo_reporte % 2 == 0">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="ciclo" class="control-label">Ciclo</label>
                                    <select required class="form-control" id="ciclo" v-model="ciclo" name="ciclo"
                                            placeholder="Ciclo">
                                        @foreach($ciclos as $key => $ciclo)
                                            <option value="{{trim($ciclo->Ciclo)}}">{{$ciclo->Ciclo}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <button type="submit" class="btn btn-primary btn-labeled fa fa-send">Seleccionar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/labelauty.css')}}">
    <style>
        .breadcrumb {
            padding: 0;
            margin: 0;
        }

        table {
            font-size: 11px !important;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/labelauty.js')}}"></script>

    <script>
        $('#escuela_cuadro_meritos_index').attr('class', 'active');

        new Vue({
            el: "#app",
            data: {
                escuelas: [],
                escuela: 0,
                semestres: [],
                semestre: '',
                ciclo: 'I',
                tipo_reporte: 1,
                cursos: []
            },
            ready: function () {
                $("#panel_filtros").niftyOverlay();

                this.cargarEscuelas();
                this.cargarSemestres("#panel_filtros");
                $(":radio").labelauty();
            },
            methods: {
                toggleVista: function () {
                },
                buscarCursos: function () {
                    var self = this;
                    $("#panel_cursos").niftyOverlay('show');
                    $("#tabla_cursos").DataTable().destroy();
                    this.$http.get('/api/escuela/' + this.escuela + '/encuesta', {
                        semestre: this.semestre
                    }).then(function (response) {
                        this.cursos = response.data.cursos;
                        Vue.nextTick(function () {
                            self.iniciarDataTable('#tabla_cursos', '#table_buttons_container');
                        });
                        $("#panel_cursos").niftyOverlay('hide');
                    }).catch(function (response) {
                        swal('Error', response.data, 'error');
                        $("#panel_cursos").niftyOverlay('hide');
                    });
                }
            }
        });
    </script>
@endsection
