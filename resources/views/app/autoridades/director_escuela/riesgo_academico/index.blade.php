@extends('layout.principal')
{{--Titulo--}}
{{--Contenido--}}
@section('content')
    <div class="row" id="app" xmlns:v-on="http://www.w3.org/1999/xhtml">
        <div class="col-md-4">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Alumnos en riesgo académico</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="semestre" class="control-badge">Semestre: </label>
                                    <select v-select="semestre" class="form-control" id="semestre"
                                            name="semestre"
                                            v-model="semestre" style="font-size: 12px">
                                        <option value="0">Por favor seleccione el semestre...</option>
                                        @foreach($semestres as $semestre)
                                            <option value="{{$semestre->Semestre}}">{{$semestre->Semestre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="vez" class="control-badge">Veces: </label>
                                    <select v-selectmultiple="veces" class="form-control" id="vez"
                                            name="vez" multiple
                                            v-model="veces" style="font-size: 12px">
                                        @foreach($veces as $vez)
                                            <option value="{{$vez}}">{{$vez}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label for="escuela" class="control-badge">Escuelas: </label>
                                <select v-selectmultiple="escuelas" class="form-control" id="escuela"
                                        name="escuela" multiple
                                        v-model="escuelas">
                                    <option value="all">Todas las escuelas</option>
                                    <optgroup label="Escuelas">
                                        @foreach($escuelas as $escuela)
                                            <option value="{{$escuela->escuela_id}}">{{$escuela->nombre}}</option>
                                        @endforeach
                                    </optgroup>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label for="tipo" class="control-badge">Tipo: </label>
                                <select v-select="tipo" class="form-control" id="tipo"
                                        name="tipo" multiple
                                        v-model="tipo">
                                    <option value="A">Detallado con cursos</option>
                                    <option value="B">Detallado por numero de veces</option>
                                    <option value="C">Lista general de alumnos</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group pull-right">
                                    <button class="btn btn-primary btn-labeled fa fa-hand-pointer-o"
                                            id="btn_seleccionar"
                                            v-on:click="fetchAlumnos()" data-target="#panel_alumnos, #panel_general"
                                            data-toggle="panel-overlay">Seleccionar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="panel panel-bordered-primary" id="panel_general">
                    <div class="panel-heading">
                        <h3 class="panel-title">Resumen</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row" v-if="alumnos.length > 0">
                            <div class="col-md-12">
                                <p><b>Total de docentes: </b> @{{ alumnos.length }}</p>
                            </div>
                        </div>
                        <div class="row" v-else>
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    Debe seleccionar una escuela y hacer click en
                                    <strong>Seleccionar.</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel-heading" v-if="alumnos.length > 0">
                        <h3 class="panel-title">Reportes Generales</h3>
                    </div>
                    <div class="panel-body" v-if="alumnos.length > 0">
                        <div class="row">
                            <div class="col-md-6">
                                <button class="btn btn-mint btn-labeled fa fa-folder-open-o">
                                    Cargas
                                </button>
                            </div>
                            <div class="col-md-6">
                                <button class="btn btn-danger btn-labeled fa fa-calendar">
                                    Horarios
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="panel panel-bordered-primary" id="panel_alumnos">
                <div class="panel-heading">
                    <h3 class="panel-title">Docentes con carga</h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-if="alumnos.length > 0">
                        <div class="col-md-12">
                            <table class="table table-condensed table-hover">
                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Código</th>
                                    <th width="5%">Cond.</th>
                                    <th>Nombres y Apellidos</th>
                                    <th width="5%"></th>
                                    <th width="5%"></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(index, alumno) in alumnos">

                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row" v-else>
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                Debe seleccionar una escuela y hacer click en
                                <strong>Seleccionar.</strong>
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
                alumnos: [],
                escuelas: [],
                veces: [2, 3],
                tipo: 'A',
                semestre: '2016-1'
            },
            ready: function () {
                $('#btn_seleccionar').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });
                this.ocultarPanelesCarga();
            },
            methods: {
                fetchAlumnos: function () {
                    $('#btn_seleccionar').niftyOverlay('show');

                    this.$http.get('/api/riesgo_academico', {
                        escuelas: this.escuelas,
                        semestre: this.semestre,
                        tipo: this.tipo ,
                        veces: this.veces
                    }).then(function (response) {
                        this.docentes = response.data;
                        this.ocultarPanelesCarga();
                        /**
                         * Reinicializar los tooltips
                         */
                        this.$nextTick(function () {
                            $('[data-toggle="tooltip"]').tooltip()
                        });
                    }).catch(function (response) {
                        this.ocultarPanelesCarga();
                        swal('Error', 'No se pudo cargar', 'error');
                    });
                },
                esNombrado: function (docente) {
                    return docente.condicion == 'NOMBRADO';
                },
                esContratado: function (docente) {
                    return docente.condicion == 'CONTRATADO';
                },
                ocultarPanelesCarga: function () {
                    $('#btn_seleccionar').niftyOverlay('hide');
                    $('#btn_seleccionar').niftyOverlay('hide');
                }
            },
            computed: {
                docentes_nombrados: function () {
                    return _.countBy(this.docentes, function (docente) {
                        return docente.condicion == 'NOMBRADO';
                    }).true;
                },
                docentes_contratados: function () {
                    return _.countBy(this.docentes, function (docente) {
                        return docente.condicion == 'CONTRATADO';
                    }).true;
                }
            }
        });
    </script>
@endsection
