@extends('layout.principal')
@section('title')
    <div class="row">
        <div class="col-md-9">
            <h1 class="page-header text-overflow">Categorías docentes</h1>
        </div>
        <div class="col-md-3">
            <input type="text" v-model="busqueda" class="form-control">
        </div>
    </div>
@endsection
@section('breadcrumb')
    <li>{{$facultad->nombre}}</li>
    <li class="active">{{$semestre}}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel">
                <input type="hidden" id="docentes" value="{{$docentes}}">
                <input type="hidden" id="categorias" value="{{$categorias}}">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-hover table-condensed table-bordered" style="font-size: 12px !important;">
                                <thead>
                                <tr>
                                    <th>Codigo</th>
                                    <th>Docente</th>
                                    <th>Categoría</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="docente in docentes | filterBy busqueda in 'nombre_completo' 'codigo'">
                                    <td>@{{ docente.codigo }}</td>
                                    <td>@{{ docente.nombre_completo }}</td>
                                    <td>
                                        <select v-if="!docente.cargando" name="categoria_id" id="categoria_id"
                                                v-model="docente.categoria_id" class="form-control"
                                                @change="cambiar(docente)">
                                            <option v-for="categoria in categorias"
                                                    :value="categoria.Categoria">@{{ categoria.Descripcion }}</option>
                                        </select>
                                        <div v-else>Guardando</div>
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
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#container",
            data: {
                docentes: [],
                categorias: [],
                busqueda: ''
            },
            created: function () {
                this.docentes = JSON.parse($("#docentes").val());
                this.categorias = JSON.parse($("#categorias").val());
            },
            methods: {
                cambiar: function (docente) {
                    docente.cargando = true;
                    this.$http.patch('/facultad/{{$facultad->id}}/docentes/' + docente.codigo, {
                        Categoria: docente.categoria_id
                    }).then(function (response) {
                        docente.cargando = false;
                    });
                }
            }
        });
    </script>
@endsection