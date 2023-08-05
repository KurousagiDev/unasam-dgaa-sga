@extends('layouts.addons.plan_estudios.app')
@section('content')
    <div class="row" id="app">
        <div class="col-12">
            <div class="panel panel-bordered-default" id="panel" data-target="#panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Planes de estudio</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <button class="btn btn-lg btn-primary" @click="guardar">GUARDAR</button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Escuela</th>
                                        <th>Curso</th>
                                        <th>Competencia</th>
                                        <th>Uc Código</th>
                                        <th>Uc Descripción</th>
                                        <th>Uc Tipo</th>
                                        <th>Capacidades</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(curso, index) in cursos">
                                        <td>@{{ curso.escuela.nombre }}</td>
                                        <td>
                                            <div class="text-h5">
                                                <b>@{{ curso.nombre }}</b> <span class="text-muted">@{{ curso.codigo }}</span>
                                            </div>
                                        </td>
                                        <td class="pad-no">
                                            <textarea class="form-control" v-model="curso.c.descripcion" rows="5"></textarea>
                                        </td>
                                        <td class="pad-no">
                                            <input type="text" class="form-control" v-model="curso.uc.codigo">
                                        </td>
                                        <td class="pad-no">
                                            <textarea class="form-control" v-model="curso.uc.descripcion" rows="5"></textarea>
                                        </td>
                                        <td class="pad-no">
                                            <select class="form-control" v-model="curso.uc.competencia_type_id" :disabled="curso.tiene_competencia">
                                                <option value="2">Específica</option>
                                                <option value="1">Genérica</option>
                                            </select>
                                            <button class="btn btn-flat-primary btn-hover-primary"
                                                    @click="curso.capacidades.push({
                                                curso_id: curso.id,
                                                nombre: ''
                                            })">
                                                Agregar
                                            </button>
                                        </td>
                                        <td>
                                            <ul class="list-group">
                                                <li class="list-group-item pad-no" v-for="(capacidad, index2) in curso.capacidades">
                                                    <input type="text" class="form-control" v-model="capacidad.nombre"
                                                           @keyup.enter="curso.capacidades.splice(index2, 1)">
                                                </li>
                                            </ul>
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
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: []
            },
            mounted: function() {
                $("#panel").niftyOverlay();
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    $("#panel").niftyOverlay('show');
                    this.$http.get('/api/plan_estudios/plan/emergencia').then(function(response) {
                        this.cursos = response.data.cursos;
                        $("#panel").niftyOverlay('hide');
                    });
                },
                guardar: function() {
                    $("#panel").niftyOverlay('show');
                    this.$http.post('/api/plan_estudios/plan/emergencia', this.cursos).then(function(response) {
                        $("#panel").niftyOverlay('hide');
                        this.obtenerDatos();
                    });
                },
            }
        });
    </script>
@endsection
