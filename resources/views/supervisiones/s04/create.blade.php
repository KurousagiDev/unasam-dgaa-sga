@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Formato de supervisión S04
        <small>Formato de control de avance académico y asistencia a clases</small>
    </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-4">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Selección de docente
                        <input type="hidden" id="ruta_get_supervisiones"
                               value="{{route("api.supervision.escuela.s04.create", [$escuela])}}">
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="docente" class="control-label">Docente: </label>
                                <select class="form-control" id="docente" v-model="trabajador" placeholder="Docente">
                                    <option value="0">Seleccione el docente...</option>
                                    @foreach($docentes as $key => $docente)
                                        <option value="{{$docente->id}}">
                                            {{utf8_encode($docente->nombres)}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12" v-show="trabajador != 0">
                            <button class="btn btn-bordered-primary btn-hover-primary"
                                    v-on:click="seleccionarDocente()">Seleccionar docente
                            </button>
                        </div>
                    </div>
                </div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Selección de supervisión
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="alert alert-info" v-if="docente.supervisiones.length == 0">
                        <div class="media-body">
                            <p class="alert-message">
                                Debe seleccionar un docente para poder escoger que supervisión realizar
                            </p>
                        </div>
                    </div>
                    <div class="row" v-else>
                        <div class="col-md-12">
                            <table class="table table-bordered table-condensed">
                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Estado</th>
                                    <th>Control</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="i in 4" :class="{'info': editando[i]}">
                                    <td class="text-center">0@{{ i+1 }}</td>
                                    <td class="text-center">
                                        <span class="label label-bordered-mint"
                                              v-if="docente.supervisiones[i+1]">Registrada</span>
                                        <span v-else class="label label-danger">Pendiente</span>
                                    </td>
                                    <td>
                                        <span v-if="docente.supervisiones[i+1]"></span>
                                        <button v-else v-on:click="realizarSupervision(i, docente)"
                                                class="btn btn-bordered-primary btn-hover-primary btn-rounded btn-sm">
                                            Realizar <i class="ti-arrow-right"></i>
                                        </button>
                                    </td>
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

    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                trabajador: 0,
                docente: {
                    supervisiones: [],
                    cursos: []
                },
                editando: []
            },
            methods: {
                seleccionarDocente: function () {
                    this.$http.get($("#ruta_get_supervisiones").val(), {
                        docente: this.trabajador,
                        tipo: 'supervisiones'
                    }).then(function (response) {
                        this.docente.supervisiones = response.data.supervisiones;
                    });
                },
                realizarSupervision: function (numero, docente) {
                    this.$http.get($("#ruta_get_supervisiones").val(),{
                        docente: this.trabajador,
                        tipo: 'supervisiones'
                    }).then(function (response) {
                        this.docente.supervisiones = response.data.supervisiones;
                    });
                }
            }
        });
    </script>
@endsection
