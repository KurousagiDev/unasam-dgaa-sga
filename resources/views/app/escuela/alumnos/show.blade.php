@extends('layout.principal')
@section('pagetitle', 'Lista de matriculados')
@section('title')
    <h1 class="page-header text-overflow">Lista de matriculados - {{$curso->datoscurso->Nombre}}
        - {{$curso->Semestre}}<br>
    </h1>
@endsection
{{--Content--}}
@section('content')
    <div class="row" id="app">
        @if($tipo == 0)
            <div class="col-md-3">
                <div class="panel">
                    <div class="panel-heading">
                        <h3 class="panel-title">Filtros</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h4>Grupos</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group" v-for="grupo in secciones">
                                <label class="form-radio form-icon btn btn-labeled form-text"
                                       :class="{'btn-active-mint':seccion==0,'btn-active-danger':seccion>0,'active':seccion==grupo}"
                                >
                                    <input type="radio" v-model="seccion" name="seccion"
                                           :value="grupo">
                                    @{{ grupo==0?'Teoría':('Practica - ' + grupo) }}
                                </label>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="form-group" id="table_buttons_container"></div>
                        </div>
                    </div>
                </div>

            </div>
        @endif
        <div class="col-md-9">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <div class="panel-control">
                        <button class="btn btn-default" id="btn_alumnos"
                                data-target="#panel_alumnos" v-on:click="fetchAlumno()"
                                data-toggle="panel-overlay">
                            <i class="fa fa-rotate-right fa-fw"></i> Recargar
                        </button>
                        <a class="btn btn-primary btn-labeled fa fa-print" target="_blank"
                           :href="'/trabajador/{{$curso->Trabajador}}/alumnos/'+{{$curso->CursoProgramado}}+'?tipo={{$tipo==0?'T':'P'}}&pdf=true'">Imprimir</a>
                    </div>
                    <h3 class="panel-title">{{$curso->datoscurso->Nombre}}</h3>
                </div>
                <div class="panel-body" id="panel_alumnos">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Escuela:
                                <small>{{$escuela->nombre}}</small>
                            </h4>
                        </div>
                        <div class="col-md-6">
                            <h4>Docente:
                                <small></small>
                            </h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <h4>Sección:
                                <small></small>
                            </h4>
                        </div>
                        <div class="col-md-3">
                            <h4>Grupo:
                                <small></small>
                            </h4>
                        </div>
                        <div class="col-md-3">
                            <h4>Semestre:
                                <small>{{$curso->Semestre}}</small>
                            </h4>
                        </div>
                    </div>
                    <div class="row">
                        <input type="hidden" id="curso" value="{{$curso_json}}">

                        <div class="col-md-12" v-if="alumnos.length > 0">
                            <table class="table table-bordered table-hover table-condensed" id="tabla_alumnos"
                                   style="width: 100%">
                                <thead class="bg-gray-dark">
                                <tr>
                                    <th width="5%">N°</th>
                                    <th>Código</th>
                                    <th>Alumno</th>
                                    <th width="5%">Sec</th>
                                    <th width="5%">Grupo</th>
                                    <th width="5%">Vez</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(index, alumno) in alumnos" v-show="getSeleccionado(alumno)">
                                    <td>@{{ index + 1 }}</td>
                                    <td>@{{ alumno.codigo }}</td>
                                    <td>@{{ alumno.nombre }}</td>
                                    <td>@{{ alumno.seccion }}</td>
                                    <td>@{{ alumno.grupo }}</td>
                                    <td>@{{ alumno.veces }}</td>
                                </tr>
                                </tbody>
                            </table>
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
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                alumnos: [],
                secciones: [],
                seccion: 0,
                curso: {}
            },
            ready: function () {
                this.curso = JSON.parse($("#curso").val());
                $("#curso").remove();
                this.fetchAlumno();
            },
            methods: {
                fetchAlumno: function () {
                    var self = this;
                    $("#btn_alumnos").niftyOverlay();
                    $("#btn_alumnos").niftyOverlay('show');
                    $("#tabla_alumnos").DataTable().destroy();
                    this.$http.get('/api/escuela/' + this.curso.Escuela + '/alumnos/' + this.curso.Semestre, {
                        curso: this.curso.Curso,
                        curricula: this.curso.Curricula,
                        seccion: this.curso.Seccion
                    }).then(function (response) {
                        this.alumnos = response.data.alumnos;
                        this.secciones = response.data.secciones;
                        Vue.nextTick(function () {
                            self.iniciarDataTable('#tabla_alumnos', '#table_buttons_container');
                        });
                        $("#btn_alumnos").niftyOverlay('hide');
                    }).catch(function (response) {
                        swal('Error', response.data.msg, 'error');
                        $("#btn_alumnos").niftyOverlay('hide');
                    });
                },
                getSeleccionado: function (alumno) {
                    if (this.solo_seccion) {
                        return true;
                    }
                    ;
                    return alumno.grupo == this.seccion;
                }
            },
            computed: {
                solo_seccion: function () {
                    return this.seccion == 0;
                }
            }
        });
    </script>
@endsection