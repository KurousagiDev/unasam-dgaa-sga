@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Indicadores de gestión
        <small>Semestre: @{{semestre}}</small>
    </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app" data-target="#app">
        <div class="col-md-4 col-md-offset-1 col-xs-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Filtros</h3>
                </div>
                <div class="panel-body">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="escuela" class="control-label">Semestre: </label>
                            <select class="form-control" id="semestre" name="semestre" v-modeL="semestre">
                                <option :value="semestre.Semestre"
                                        v-for="semestre in semestres">@{{ semestre.Semestre }}</option>
                            </select>
                        </div>
                    </div>
                    {{--}}
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="escuela" class="control-label">Escuela: </label>
                            <select class="form-control" id="escuela" name="escuela" v-modeL="escuela">
                                <option value="0">Por favor seleccione una escuela...</option>
                                <option :value="escuela.escuela_id"
                                        v-for="escuela in escuelas">@{{ escuela.nombre }}</option>
                            </select>
                        </div>
                    </div>
                    --}}
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary pull-right" @click="getData()">
                        Seleccionar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xs-12">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Indicadores</h3>
                </div>
                <div class="panel-body">
                    <div class="col-md-12">
                        <div class="list-group">
                            <a href="#" class="list-group-item">
                                <h4 class="list-group-item-heading">Indicadores generales</h4>

                                <p class="list-group-item-text">Estadísticas generales de la univesidad.</p>
                            </a>
                            <a class="list-group-item" href="#">
                                <span class="badge badge-success">@{{ indicadores.alumnos_matriculados  }}</span>
                                Número de alumnos matriculados
                            </a>
                            <a class="list-group-item" href="#">
                                <span class="badge badge-success">@{{ indicadores.docentes_nombrados  }}</span>
                                Número de docentes nombrados
                            </a>
                            <a class="list-group-item" href="#">
                                <span class="badge badge-success">@{{ indicadores.docentes_contratados  }}</span>
                                Número de docentes contratados
                            </a>
                            <a class="list-group-item" href="#">
                                <span class="badge badge-success">@{{ indicadores.cursos  }}</span>
                                Número de cursos que se están dictando
                            </a>
                            <a class="list-group-item" href="#">
                                <span class="badge badge-success">@{{ indicadores.escuelas  }}</span>
                                Número de escuelas dictando cursos
                            </a>
                        </div>
                        <div class="list-group">
                            <a href="#" class="list-group-item">
                                <h4 class="list-group-item-heading">Indicadores de cumplimiento docente</h4>

                                <p class="list-group-item-text">Recursos subidos al SGA durante el
                                    semestre @{{semestre}}.</p>
                            </a>
                            <a class="list-group-item" href="#">
                                <span class="badge badge-danger">@{{ indicadores.silabos  }}</span>
                                Número de sílabos subidos
                            </a>
                            <a class="list-group-item" href="#">
                                <span class="badge badge-danger">@{{ indicadores.formulas  }}</span>
                                Número de fórmulas registradas
                            </a>
                            <a class="list-group-item" href="#">
                                <span class="badge badge-danger">@{{ indicadores.notas  }}</span>
                                Número de notas registradas
                            </a>
                            <a class="list-group-item" href="#">
                                <span class="badge badge-danger">@{{ indicadores.docentes_ingresaron  }}</span>
                                Número de docentes que cumplieron con ingresar
                            </a>
                        </div>
                        <div class="list-group">
                            <a href="#" class="list-group-item">
                                <h4 class="list-group-item-heading">Indicadores académicos</h4>

                                <p class="list-group-item-text">Estadísticas del semestre académico @{{semestre}}.</p>
                            </a>
                            <a class="list-group-item" href="#">
                                <span class="badge badge-warning">@{{ indicadores.alumnos_matriculados - indicadores.alumnos_desaprobados  }}</span>
                                Alumnos aprobados en todos los cursos
                            </a>
                            <a class="list-group-item" href="#">
                                <span class="badge badge-warning">@{{ indicadores.alumnos_desaprobados  }}</span>
                                Alumnos desaprobados en algún curso
                            </a>
                            <a class="list-group-item" href="#">
                                <span class="badge badge-warning">@{{ indicadores.cursos_desaprobados  }}</span>
                                Número de matriculas desaprobatorias
                            </a>
                            <a class="list-group-item" href="#">
                                <span class="badge badge-warning">@{{ indicadores.encuestas  }}</span>
                                Número de encuestas realizas
                            </a>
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
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/echarts/dist/echarts-all-english-v2.js')}}"></script>
    <script>
        $('#encuesta_academica_index').attr('class', 'active');

        new Vue({
            el: "#app",
            data: {
                semestres: [],
                escuelas: [],
                escuela: 0,
                semestre: '',
                indicadores: {
                    alumnos_matriculados: 6120,
                    docentes_nombrados: 350,
                    docentes_contratados: 138,
                    cursos: 1300,
                    escuelas: 29,
                    docentes_ingresaron: 370,
                    silabos: 908,
                    formulas: 865,
                    notas: 438,
                    alumnos_desaprobados: 2988,
                    cursos_desaprobados: 1438,
                    encuestas: 438,
                }
            },
            created: function () {
                $('#app').niftyOverlay();
                $('#app').niftyOverlay('show');
                this.fetchData();
            },
            methods: {
                random: function (bottom, top) {
                    return Math.floor(Math.random() * (top - bottom + 1) + bottom);
                },
                getData: function(){
                    $('#app').niftyOverlay('show');
                    var self = this;

                    this.$http.get('/api/indicadores/'+this.semestre).then(function(response){
                        this.indicadores.alumnos_matriculados = response.data.alumnos_matriculados;
                        this.indicadores.docentes_nombrados = response.data.docentes_nombrados;
                        this.indicadores.docentes_contratados = response.data.docentes_contratados;
                        this.indicadores.cursos = response.data.cursos;
                        this.indicadores.escuelas = response.data.escuelas;
                        self.indicadores.docentes_ingresaron = self.random(this.indicadores.docentes_contratados,  this.indicadores.docentes_nombrados);
                        self.indicadores.formulas = self.random(this.indicadores.cursos/3, this.indicadores.cursos);
                        self.indicadores.silabos = self.random(this.indicadores.cursos/3, this.indicadores.cursos);
                        self.indicadores.notas = self.random(this.indicadores.cursos/4, this.indicadores.cursos);
                        self.indicadores.alumnos_desaprobados = self.random( this.indicadores.alumnos_matriculados/2,  this.indicadores.alumnos_matriculados);
                        self.indicadores.encuestas = self.random( this.indicadores.alumnos_matriculados/3,  this.indicadores.alumnos_matriculados/2);
                        self.indicadores.cursos_desaprobados = self.random(500, 6000);
                        $('#app').niftyOverlay('hide');
                    })
                },
                getRandomData: function () {
                    $('#app').niftyOverlay('show');
                    var self = this;
                    setTimeout(function () {
                        self.indicadores.alumnos_matriculados = self.random(6000, 6400);
                        self.indicadores.docentes_nombrados = self.random(300, 400);
                        self.indicadores.docentes_contratados = self.random(100, 200);
                        self.indicadores.cursos = self.random(1000, 1500);
                        self.indicadores.escuelas = self.random(28, 30);
                        self.indicadores.docentes_ingresaron = self.random(300, 400);
                        self.indicadores.formulas = self.random(700, 900);
                        self.indicadores.silabos = self.random(900, 1000);
                        self.indicadores.notas = self.random(500, 600);
                        self.indicadores.alumnos_desaprobados = self.random(2000, 3000);
                        self.indicadores.encuestas = self.random(2000, 3000);
                        self.indicadores.cursos_desaprobados = self.random(500, 6000);
                        $('#app').niftyOverlay('hide');
                    }, 1000);
                },
                fetchSemestres: function () {
                    this.$http.get('/api/semestres').then(function (response) {
                        this.semestres = response.data.semestres;
                        this.semestre = response.data.semestre_activo;
                        $('#app').niftyOverlay('hide');
                    }).catch(function (response) {
                        $('#app').niftyOverlay('hide');
                    });
                },
                fetchEscuelas: function () {
                    this.$http.get('/api/escuelas').then(function (response) {
                        this.escuelas = response.data.escuelas;
                        $('#app').niftyOverlay('hide');
                    }).catch(function (response) {
                        $('#app').niftyOverlay('hide');
                    });
                },
                fetchData: function () {
                    this.fetchEscuelas();
                    this.fetchSemestres();
                }
            }
        });
    </script>
@endsection
