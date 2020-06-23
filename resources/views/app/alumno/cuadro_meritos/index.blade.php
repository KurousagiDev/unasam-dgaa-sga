@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Cuadro de méritos - ' . $alumno->getId())
@section('title')
    <h1 class="page-header text-overflow">Cuadro de méritos - {{$alumno->getId()}}</h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-6">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Filtros</h3>
                </div>
                <div class="panel-body" id="panel_filtros" data-target="#panel_filtros">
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
                        <div class="col-md-6">
                            <label>&nbsp;</label><br>
                            <button v-on:click="seleccionaPorDefecto()" class="btn btn-primary btn-block">Parámetros
                                actuales
                            </button>
                        </div>
                    </div>
                    <hr>
                    <h5>Tipo de reporte</h5>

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
                        <button type="submit" v-on:click="consultaCuadroMeritos()"
                                class="btn btn-primary btn-labeled fa fa-send">Seleccionar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Resultado
                    </h3>
                </div>
                <div class="panel-body" v-if="respuesta.valido">
                    <div class="row">
                        <h3>
                            @{{ respuesta.titulo }} <small>@{{ respuesta.semestre }}</small>
                        </h3>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h4>Total de alumnos: @{{ respuesta.total }}</h4>
                        </div>
                        <div class="col-md-12">
                            <h4>Posición: @{{ respuesta.posicion }}</h4>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">

                            <h4>Calificación:</h4>

                            <div class="alert alert-info" >
                                @{{ respuesta.calificacion }}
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
    <script>
        $('#escuela_cuadro_meritos_index').attr('class', 'active');
        $(document).ready(function () {
            $(":radio").labelauty();
        });
        new Vue({
            el: "#app",
            data: {
                semestres: [],
                semestre: '',
                ciclo: 'I',
                tipo_reporte: 1,
                cursos: [],
                respuesta: {
                    posicion: '',
                    datos: {},
                    total: '',
                    calificacion: '',
                    titulo: '',
                    semestre: '',
                    valido: false
                }
            },
            ready: function () {
                $("#panel_filtros").niftyOverlay();
                this.cargarSemestres("#panel_filtros");
                this.seleccionaPorDefecto();
            },
            methods: {
                seleccionaPorDefecto: function () {
                    this.semestre = '2016-2';
                    this.tipo_reporte = 1;
                },
                consultaCuadroMeritos: function () {
                    var self = this;
                    $("#panel_filtros").niftyOverlay('show');
                    this.$http.get('/api/alumno/{{$alumno->getId()}}/cuadro_meritos', {
                        tipo_reporte: this.tipo_reporte,
                        semestre: this.semestre
                    }).then(function (response) {
                        this.respuesta = response.data;
                        $("#panel_filtros").niftyOverlay('hide');
                    }).catch(function (response) {
                        swal('Error', response.data.msg, 'error');
                        $("#panel_filtros").niftyOverlay('hide');
                    });
                }
            }
        });
    </script>
@endsection
