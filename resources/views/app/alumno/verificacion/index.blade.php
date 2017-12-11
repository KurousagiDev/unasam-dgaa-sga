@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <div class="col-md-8">
        <h1 class="page-header text-overflow">Listado de matrículas
            <small>{{$alumno->NombreCompleto}}</small>
        </h1>
    </div>

@endsection

{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="fixed-fluid">
            <div class="fixed-sm-200 fixed-md-250 pull-sm-left">
                <div class="panel" id="list_matriculas" data-target="#list_matriculas">
                    <div class="searchbox pad-all bord-btm">
                        <div class="input-group custom-search-form">
                            <input type="text" class="form-control" v-model="filtro" placeholder="Filtrar...">
                                <span class="input-group-btn">
                                    <button class="text-muted" type="button">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                        </div>
                    </div>
                    <div v-for="(index, escuela) in semestres">
                        <p class="pad-hor mar-top text-main text-bold">@{{ index }}</p>

                        <div class="list-group bg-trans pad-btm bord-btm">
                            <a href="#" class="list-group-item list-item-sm"
                               :class="{'active' : semestre.seleccionado}"
                               v-on:click="seleccionarSemestre(semestre)"
                               v-for="semestre in escuela | filterBy filtro in 'semestre'">
                                <i v-if="semestre.estado.verificado" data-toggle="tooltip"
                                   data-original-title="Verificado"
                                   class="pad-hor add-tooltip ti-check pull-right text-primary"></i>
                                <i v-else data-original-title="No verificado" data-toggle="tooltip"
                                   class="pad-hor add-tooltip ti-close pull-right text-pink"></i>
                                <i v-if="semestre.estado.validado" data-toggle="tooltip" data-original-title="Validado"
                                   class="pad-hor add-tooltip ti-check pull-right text-success"></i>
                                <i v-else data-toggle="tooltip" data-original-title="No validado"
                                   class="pad-hor add-tooltip ti-close pull-right text-danger"></i>
                                <i class="ti-arrow-circle-right icon-fw"></i> @{{ semestre.semestre }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="fluid">
                <div class="panel">
                    <div id="demo-email-list" class="panel-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h1 class="page-header text-overflow pad-btm">Resumen de matrícula
                                    (@{{ matricula.semestre }})</h1>
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-sm btn-rounded btn-bordered-primary btn-hover-primary pull-right">
                                    <i class="ti-printer"></i> Imprimir
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <h4>{{$alumno->NombreCompleto}}
                                    <small>@{{ alumno }}</small>
                                </h4>
                            </div>
                            <div class="col-md-4 text-right">
                                <span v-if="matricula.estado.validado" class="label label-success">Validado <i
                                            class="fa fa-check"></i></span>
                                <span v-if="matricula.estado.verificado" class="label label-info">Verificado <i
                                            class="fa fa-check"></i></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <h5>@{{matricula.escuela}}</h5>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Validado por:</h5>

                                <p>@{{ matricula.estado.nombre_validador }}</p>

                                <p>@{{ matricula.estado.fecha_validacion }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5>Verificado por:</h5>

                                <p>@{{ matricula.estado.nombre_verificador }}</p>

                                <p>@{{ matricula.estado.fecha_verificacion }}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <h4>Cursos</h4>
                            </div>
                        </div>
                        <!--hr class="hr-sm"-->

                        <!--Mail list group-->
                        <div class="row     table-responsive">
                            <div class="col-md-12">
                                <table width="100%" class="table table-striped table-hover table-condensed"
                                       style="font-size: 11px; width: 100%">
                                    <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Grupo</th>
                                        <th>Curso</th>
                                        <th>Ciclo</th>
                                        <th>Créditos</th>
                                        <th>Vez</th>
                                        <th>Fecha</th>
                                        <th>Usuario</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(index, curso) in matricula.cursos">
                                        <td>@{{ curso.Curso }}</td>
                                        <td>@{{ curso.seccion }} - @{{ curso.grupo }}</td>
                                        <td>@{{ curso.nombre }}</td>
                                        <td>@{{ curso.ciclo }}</td>
                                        <td>@{{ curso.creditos }}</td>
                                        <td>@{{ curso.veces }}</td>
                                        <td>@{{ curso.fecha_registro }}</td>
                                        <td>@{{ curso.usuario_registro }}</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                    <!--Mail footer-->
                    <!--div class="panel-footer clearfix">
                        <div class="pull-right">
                            <span class="text-muted"><strong>1-50</strong> of <strong>160</strong></span>

                            <div class="btn-group btn-group">
                                <button type="button" class="btn btn-default">
                                    <i class="demo-psi-arrow-left"></i>
                                </button>
                                <button type="button" class="btn btn-default">
                                    <i class="demo-psi-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div-->
                </div>
            </div>
        </div>
        <input type="hidden" id="alumno" value="{{$alumno->getId()}}">
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        .breadcrumb {
            padding: 0;
            margin: 0;
        }

        .pad-hor {
            pad-left: 10px;
            pad-right: 10px;
            pad-top: 0;
            pad-bottom: 0;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script data-cfasync='false' type='text/javascript'
            src='//p259243.clksite.com/adServe/banners?tid=259243_499314_0&tagid=2'></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                filtro: '',
                alumno: '',
                semestres: [],
                matricula: {
                    cursos: [],
                    estado: {},
                    semestre: '',
                    escuela: ''
                },
            },
            created: function () {
                this.alumno = $("#alumno").val();
            },
            ready: function () {
                $("#list_matriculas").niftyOverlay();

                $("#list_matriculas").niftyOverlay('show');
                this.$http.get('/api/alumno/' + this.alumno + '/verificacion').then(function (response) {
                    this.semestres = response.data.semestres;
                    Vue.nextTick(function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    $("#list_matriculas").niftyOverlay('hide');
                }).catch(function (response) {
                    swal('Error', response.data, 'error');
                    $("#list_matriculas").niftyOverlay('hide');
                });
            },
            methods: {
                seleccionarSemestre: function (semestre) {

                    _.forEach(this.semestres, function (escuela) {
                        _.forEach(escuela, function (semestre) {
                            semestre.seleccionado = false;
                        });
                    });

                    $("#list_matriculas").niftyOverlay('show');
                    this.$http.get('/api/alumno/' + this.alumno + '/verificacion/' + semestre.semestre).then(function (response) {
                        console.log(semestre);
                        $("#list_matriculas").niftyOverlay('hide');
                        this.matricula.estado = semestre.estado;
                        this.matricula.semestre = semestre.semestre;
                        this.matricula.escuela = semestre.escuela;
                        this.matricula.cursos = response.data.cursos;
                        semestre.seleccionado = true;
                    }).catch(function (response) {
                        swal('Error', response.data, 'error');
                        $("#list_matriculas").niftyOverlay('hide');
                    });
                }
            }
        });
    </script>
@endsection
