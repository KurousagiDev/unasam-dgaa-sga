@extends('layouts.tutoria.app')
@section('title')
    <h1 class="page-title">Designar docentes tutores</h1>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered" :class="{'is-loading':loading}">
                <div class="panel-body">
                    <input type="hidden" id="ruta_index"
                           value="{{route('api.tutoria.departamento.tutores.index', [$departamento])}}">
                    @include('tutoria.departamento._selector_departamentos')
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Apellidos y nombres</th>
                                    <th>Condición</th>
                                    <th>Tiene carga</th>
                                    <th>Es tutor</th>
                                    <th>Designar</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="docente in docentes">
                                    <td>@{{ docente.codigo }}</td>
                                    <td>@{{ docente.nombre_completo }}</td>
                                    <td>@{{ docente.condicion.nombre }}</td>
                                    <td>
                                        <span v-if="docente.tiene_carga" class="badge badge-success">Con carga</span>
                                        <span v-else class="badge badge-danger">Sin carga</span>
                                    </td>
                                    <td>
                                        <span v-if="docente.es_tutor" class="badge badge-success">Tutor</span>
                                        <span v-else class="badge badge-danger">No es tutor</span>
                                    </td>
                                    <td>
                                        <button type="button" @click="quitarDesignacion(docente)"
                                                v-if="docente.es_tutor"
                                                :disabled="docente.loading"
                                                class="btn btn-sm btn-flat waves-red btn-danger">
                                            <i class="icon md-close"></i>
                                            Quitar designación
                                        </button>
                                        <button type="button" @click="designarDocente(docente)" v-else
                                                :disabled="docente.loading"
                                                class="btn btn-sm btn-flat waves-teal btn-info">
                                            <i class="icon md-check"></i>
                                            Designar como tutor
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="panel-loading" v-if="loading">
                    <div class="loader loader-default"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                departamento_id: '{{$departamento->id}}',
                semestre: '{{$semestre}}',
                loading: false,
                docentes: []
            },
            created: function () {
                this.obtenerDocentes();
            },
            methods: {
                obtenerDocentes: function () {
                    let self = this;
                    axios.get($("#ruta_index").val()).then(function (response) {
                        self.docentes = response.data.docentes
                    });
                },
                designarDocente: function (docente) {
                    let self = this;
                    docente.loading = true;
                    axios.post($("#ruta_index").val(), {
                        docente: docente.id,
                        semestre: self.semestre
                    }).then(function (response) {
                        docente.loading = false;
                        docente.es_tutor = response.data.es_tutor;
                        docente.tutor_id = response.data.tutor_id;
                    }).catch(function (response) {
                        docente.loading = false;
                    });
                },
                quitarDesignacion: function (docente) {
                    let self = this;
                    docente.loading = true;
                    axios.delete($("#ruta_index").val() + '/' + docente.tutor_id).then(function (response) {
                        docente.loading = false;
                        docente.es_tutor = response.data.es_tutor;
                        docente.tutor_id = response.data.tutor_id;
                    }).catch(function (response) {
                        docente.loading = false;
                    });
                }
            }
        });
    </script>
@endsection