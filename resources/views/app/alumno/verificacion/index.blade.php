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

                    <p class="pad-hor mar-top text-main text-bold">Semestres</p>

                    <div class="list-group bg-trans pad-btm bord-btm">
                        <a href="#" class="list-group-item list-item-sm"
                           :class="{'active' : semestre.seleccionado}"
                           v-on:click="seleccionarSemestre(semestre)"
                           v-for="semestre in semestres | filterBy filtro in 'semestre'">
                            <i v-if="semestre.estado.verificado" data-toggle="tooltip" data-original-title="Verificado"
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
            <div class="fluid">
                <div class="panel">
                    <div id="demo-email-list" class="panel-body">
                        <h1 class="page-header text-overflow pad-btm">Inbox (17)</h1>
                        {{--}}
                                                <div class="row">
                                                    <div class="col-sm-7">

                                                        <!-- Mail toolbar -->
                                                        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

                                                        <!--Split button dropdowns-->
                                                        <div class="btn-group">
                                                            <div id="demo-checked-all-mail" class="btn btn-sm btn-default">
                                                                <input id="select-all-mail" class="magic-checkbox" type="checkbox">
                                                                <label for="select-all-mail"></label>
                                                            </div>
                                                            <button data-toggle="dropdown" class="btn btn-sm btn-default dropdown-toggle"><i
                                                                        class="dropdown-caret"></i></button>
                                                            <ul class="dropdown-menu">
                                                                <li><a href="javascript:void(0)" id="demo-select-all-list">All</a></li>
                                                                <li><a href="javascript:void(0)" id="demo-select-none-list">None</a></li>
                                                                <li><a href="javascript:void(0)" id="demo-select-toggle-list">Toggle</a></li>
                                                                <li class="divider"></li>
                                                                <li><a href="javascript:void(0)" id="demo-select-read-list">Read</a></li>
                                                                <li><a href="javascript:void(0)" id="demo-select-unread-list">Unread</a></li>
                                                                <li><a href="javascript:void(0)" id="demo-select-starred-list">Starred</a></li>
                                                            </ul>
                                                        </div>

                                                        <!--Refresh button-->
                                                        <button id="demo-mail-ref-btn" data-toggle="panel-overlay"
                                                                data-target="#demo-email-list" class="btn btn-default btn-sm" type="button">
                                                            <i class="demo-psi-repeat-2"></i>
                                                        </button>

                                                        <!--Dropdown button (More Action)-->
                                                        <div class="btn-group">
                                                            <button data-toggle="dropdown" class="btn btn-sm btn-default dropdown-toggle"
                                                                    type="button">
                                                                More <i class="dropdown-caret"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li><a href="#">Mark as read</a></li>
                                                                <li><a href="#">Mark as unread</a></li>
                                                                <li class="divider"></li>
                                                                <li><a href="#">Star</a></li>
                                                                <li><a href="#">Clear Star</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <hr class="hr-sm visible-xs">
                                                    <div class="col-sm-5 clearfix">
                                                        <div class="pull-right">

                                                            <!--Pager buttons-->
                                                                        <span class="text-muted">
                                                                            <strong>1-50</strong>
                                                                            of
                                                                            <strong>160</strong>
                                                                        </span>

                                                            <div class="btn-group btn-group">
                                                                <button class="btn btn-sm btn-default" type="button">
                                                                    <i class="demo-psi-arrow-left"></i>
                                                                </button>
                                                                <button class="btn btn-sm btn-default" type="button">
                                                                    <i class="demo-psi-arrow-right"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>--}}
                        <h4>Cursos</h4>
                        <hr class="hr-sm">

                        <!--Mail list group-->
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table width="100%" class="table table-striped table-hover table-condensed"
                                style="font-size: 11px">
                                    <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Grupo</th>
                                        <th>Curso</th>
                                        <th>Ciclo</th>
                                        <th>Créditos</th>
                                        <th>Vez</th>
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
                    semestre: ''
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
                    _.forEach(this.semestres, function (semestre) {
                        semestre.seleccionado = false;
                    });
                    $("#list_matriculas").niftyOverlay('show');
                    this.$http.get('/api/alumno/' + this.alumno + '/verificacion/' + semestre.semestre).then(function (response) {
                        $("#list_matriculas").niftyOverlay('hide');
                        this.matricula.estado = semestre.estado;
                        this.matricula.semestre = semestre.semestre;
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
