@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Convalidación interna - ' . $escuela->nombre)
@section('title')
    <h1 class="page-header text-overflow">Convalidación interna - {{$escuela->nombre}}
    </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-4 col-xs-12">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Filtros</h3>
                </div>
                <div class="panel-body" id="panel_filtros" data-target="#panel_filtros">
                    <div class="row">
                        <div class="col-md-7">
                            <div class="form-group">
                                <label for="alumno" class="control-label">Alumno </label>
                                <input type="text" class="form-control" id="alumno" name="alumno" v-model="consulta"
                                       placeholder="Alumno">
                            </div>
                        </div>
                        <div class="col-md-4 col-md-offset-1">
                            <label>&nbsp;</label><br>
                            <button type="submit" v-on:click="buscarAlumnos()"
                                    :disabled="alumno.length < 3"
                                    class="btn btn-primary pull-right btn-labeled fa fa-send">
                                Seleccionar
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <input type="checkbox" v-model="solo_activos"
                                   data-labelauty="Todos los alumnos|Solo alumnos activos"
                                   class="labelauty">
                        </div>
                    </div>
                    <hr>
                    <button class="btn btn-default" v-on:click="buscarTrasladados()">Buscar trasladados</button>
                </div>
                <div class="panel-body" :class="{'pad-no': alumnos.length > 0 }" id="panel_alumnos"
                     data-target="#panel_alumnos">
                    <div class="nano" style="min-height:250px; max-height:400px" v-if="alumnos.length > 0">
                        <div class="nano-content">
                            <table class="table" id="tabla_alumnos">
                                <thead>
                                <tr>
                                    <th width="3%">N°</th>
                                    <th>Código</th>
                                    <th>Alumno</th>
                                    <th>Cur.</th>
                                    <th width="3%">Act.</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(index, alumno) in alumnos" v-if="alumno.activo >= solo_activos">
                                    <td>@{{ index + 1 }}</td>
                                    <td>
                                        @{{ alumno.codigo }}
                                    </td>
                                    <td>
                                        <a href="#" v-on:click="seleccionarAlumno(alumno)">
                                            @{{ alumno.nombres }}
                                        </a>
                                    </td>
                                    <td>@{{ alumno.curricula }}</td>
                                    <td>
                                        <span class="label label-success" v-if="alumno.activo">Sí</span>
                                        <span class="label label-danger" v-if="!alumno.activo">No</span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row" v-else>
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                Debe introducir el nombre o código de un alumno y hacer click en
                                <strong>Seleccionar.</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8 col-xs-12" v-show="alumno.codigo !=0">
            <div class="panel panel-bordered-primary" id="panel_convalidacion" data-target="#panel_convalidacion">
                <div class="panel-heading">
                    <h3 class="panel-title">Convalidación interna - @{{ alumno.nombres }}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Alumno
                                <small>@{{ alumno.nombres }}</small>
                            </h4>
                        </div>
                        <div class="col-md-6">
                            <h4>Escuela
                                <small>@{{ alumno.escuela?alumno.escuela.nombre:'- No definido -' }}</small>
                            </h4>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-md-4">
                            <h4>Código
                                <small>@{{ alumno.codigo }}</small>
                            </h4>
                        </div>
                        <div class="col-md-4">
                            <h4>Currícula
                                <small>@{{ alumno.curricula }}</small>
                            </h4>
                        </div>
                        <div class="col-md-4">
                            <h4>Sede
                                <small>@{{ alumno.sede == '01'?'Huaraz':'Otra' }}</small>
                            </h4>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <h4>Convalidación</h4>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <h5>Fecha</h5>
                                <input type="date" id="fecha" class="form-control" v-model="alumno.fecha"
                                       style="line-height: 1">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <h5>Resolución</h5>
                                <input type="text" class="form-control" v-model="alumno.resolucion_interna">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <h5>Curso anterior</h5>
                                <select v-model="alumno.curso_anterior" class="form-control" style="width: 100%"
                                        v-select="alumno.curso_anterior">
                                    <option :value="curso.rendimiento"
                                            v-for="curso in alumno.cursos_anteriores">@{{ curso.curso }}
                                        - @{{ curso.curricula }} - @{{ curso.nombre }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <h5>Curso nuevo</h5>
                                <select v-model="alumno.curso_nuevo" class="form-control" style="width: 100%"
                                        v-select="alumno.curso_nuevo">
                                    <option :value="curso.cursito"
                                            v-for="curso in alumno.cursos_nuevos">@{{ curso.curso }}
                                        - @{{ curso.curricula }} - @{{ curso.nombre }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 pull-right">
                            <button v-on:click="agregarConvalidacion(alumno)"
                                    class="btn btn-primary btn-labeled fa fa-save pull-right">Guardar
                            </button>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <h4>Cursos convalidados</h4>
                    </div>
                </div>
                <table class="table table-bordered table-condensed">
                    <thead>
                    <tr>
                        <th>Código</th>
                        <th>Cur.</th>
                        <th>Curso</th>
                        <th>Créditos</th>
                        <th>Promedio</th>
                        <th>Semestre</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="curso in alumno.cursos_convalidados">
                        <td>@{{ curso.curso }}</td>
                        <td>@{{ curso.curricula }}</td>
                        <td>@{{ curso.nombre }}</td>
                        <td>@{{ curso.numerocreditos }}</td>
                        <td>@{{ curso.promedio }}</td>
                        <td>@{{ curso.semestre }}</td>
                        <td class="text-center">
                            <button v-on:click="eliminarConvalidacion(curso.rendimiento, alumno)"
                                    class="btn btn-xs btn-default btn-hover-danger btn-labeled fa fa-remove">Eliminar
                            </button>
                        </td>
                    </tr>
                    </tbody>
                </table>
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

        td, th {
            vertical-align: middle !important;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/echarts/dist/echarts-all-english-v2.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script>
        $('#escuela_convalidacion_interna_index').attr('class', 'active');

        new Vue({
            el: "#app",
            data: {
                solo_activos: true,
                alumnos: [],
                consulta: '',
                alumno: {
                    curso_nuevo: 0,
                    curso_anterior: 0,
                    codigo: 0
                }
            },
            ready: function () {
                $("#panel_alumnos").niftyOverlay();
                $("#panel_convalidacion").niftyOverlay();
            },
            methods: {
                buscarAlumnos: function () {
                    $("#panel_alumnos").niftyOverlay('show');
                    this.$http.get('/api/alumnos', {
                        q: this.consulta
                    }).then(function (response) {
                        this.alumnos = response.data.alumnos;
                        $("#panel_alumnos").niftyOverlay('hide');
                        Vue.nextTick(function () {
                            $(".nano").nanoScroller();
                        });
                    }).catch(function (response) {
                        swal('Error', 'Compruebe su conexión a internet', 'error');
                        $("#panel_alumnos").niftyOverlay('hide');
                    });
                },
                buscarTrasladados: function () {
                    $("#panel_alumnos").niftyOverlay('show');
                    this.$http.get('/api/alumnos/create', {
                        q: this.consulta
                    }).then(function (response) {
                        this.alumnos = response.data.alumnos;
                        $("#panel_alumnos").niftyOverlay('hide');
                        Vue.nextTick(function () {
                            $(".nano").nanoScroller();
                        });
                    }).catch(function (response) {
                        swal('Error', 'Compruebe su conexión a internet', 'error');
                        $("#panel_alumnos").niftyOverlay('hide');
                    });
                },
                seleccionarAlumno: function (alumno) {
                    $("#panel_convalidacion").niftyOverlay('show');
                    $("#panel_alumnos").niftyOverlay('show');
                    this.$http.get('/escuela/{{$escuela->id}}/convalidacion_interna/' + alumno.codigo
                    ).then(function (response) {
                        this.alumno = response.data.alumno;
                        $("#panel_convalidacion").niftyOverlay('hide');
                        $("#panel_alumnos").niftyOverlay('hide');
                    }).catch(function (response) {
                        swal('Error', '', 'error');
                        $("#panel_convalidacion").niftyOverlay('hide');
                        $("#panel_alumnos").niftyOverlay('hide');
                    })
                },
                eliminarConvalidacion: function (rendimiento, alumno) {
                    var self = this;
                    swal({
                                title: "Eliminar convalidación",
                                text: "¿Está seguro de que desea eliminar esta convalidación? Esta operación no se puede deshacer.",
                                type: "warning",
                                showCancelButton: true,
                                closeOnConfirm: false,
                                cancelButtonText: 'Cancelar',
                                confirmButtonText: 'Sí, eliminar',
                                showLoaderOnConfirm: true
                            }, function () {
                                self.$http.delete('/escuela/{{$escuela->id}}/convalidacion_interna/' + rendimiento)
                                        .then(function (response) {
                                            self.seleccionarAlumno(alumno);
                                            swal('Correcto', 'Eliminado', 'success');
                                        }).catch(function () {
                                    swal('Error', 'No se pudo eliminar', 'error');
                                });
                            }
                    );
                },
                agregarConvalidacion: function (alumno) {
                    var self = this;
                    this.$http.post('/escuela/{{$escuela->id}}/convalidacion_interna', {
                        alumno: this.alumno.codigo,
                        sede: this.alumno.sede,
                        curso_nuevo: this.alumno.curso_nuevo,
                        curso_anterior: this.alumno.curso_anterior,
                        resolucion: this.alumno.resolucion,
                        resolucion_interna: this.alumno.resolucion_interna,
                        fecha: this.alumno.fecha
                    }).then(function (response) {
                        self.seleccionarAlumno(alumno);
                        swal('Correcto', 'Agregado', 'success');
                    }).catch(function () {
                        swal('Error', 'No se pudo agregar', 'error');
                    });
                }
            }
        });
    </script>
@endsection
