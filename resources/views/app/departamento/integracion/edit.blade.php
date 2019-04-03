@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Integraciones de materias en el semestre {{$semestre->Semestre}}</h1>
    <p1 class="text-light">{{$departamento->nombre}}</p1>
@endsection
@section('content')
    <div class="panel panel-bordered-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">Materias integradas</h3>
        </div>
        <div class="panel-body">
            @include('app.departamento.integracion.edit.filtro')
            <hr>
            <div class="row">
                <div class="col-md-12">
                    <h4>Materias</h4>
                </div>
            </div>
            <div class="row" id="tabla_cursos" data-target="#tabla_cursos">
                <input type="hidden" id="ruta_api_integracion_edit"
                       value="{{route('api.departamento.integracion.edit', [$departamento->id, $semestre->Semestre])}}">
                <div class="col-md-12">
                    <table class="table table-condensed table-bordered" style="font-size: 11px">
                        <thead>
                        <tr>
                            <th class="text-center" colspan="5">Materia Padre</th>
                            <th class="text-center" colspan="5">Materia(s) Hijo</th>
                        </tr>
                        <tr>
                            <th>Escuela</th>
                            <th>Curr.</th>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Sec.</th>
                            <th>Sec.</th>
                            <th>Nombre</th>
                            <th>Código</th>
                            <th>Curr.</th>
                            <th>Escuela</th>
                        </tr>
                        </thead>
                        <tbody>
                        <template v-for="(index, curso) in cursos">
                            <tr v-for="(index2, hijo) in curso.hijos">
                                <td class="text-thin" :rowspan="curso.hijos.length" v-if="index2 == 0">@{{ curso.escuela.nombre }}</td>
                                <td class="text-center" :rowspan="curso.hijos.length" v-if="index2 == 0">@{{ curso.curricula }}</td>
                                <td :rowspan="curso.hijos.length" v-if="index2 == 0">@{{ curso.codigo }}</td>
                                <td class="text-bold" :rowspan="curso.hijos.length"
                                    v-if="index2 == 0">@{{ curso.nombre }}</td>
                                <td class="text-center" :rowspan="curso.hijos.length" v-if="index2 == 0">@{{ curso.seccion }}</td>
                                <td class="text-center">@{{ hijo.seccion }}</td>
                                <td>@{{ hijo.nombre }}</td>
                                <td>@{{ hijo.codigo }}</td>
                                <td class="text-center">@{{ hijo.curricula }}</td>
                                <td class="text-thin">@{{ hijo.escuela.nombre }}</td>
                            </tr>
                        </template>
                        </tbody>
                    </table>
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
                semestre_id: '',
                departamento_id: '',
                ruta_api_edit: '',
                cursos: []
            },
            created: function () {
                this.semestre_id = $("#semestre_id").val();
                this.departamento_id = $("#departamento_id").val();
            },
            ready: function () {
                $("#tabla_cursos").niftyOverlay();
                this.ruta_api_edit = $("#ruta_api_integracion_edit").val();

                this.obtenerCursos();
            },
            methods: {
                obtenerCursos: function () {
                    $("#tabla_cursos").niftyOverlay('show');
                    this.$http.get(this.ruta_api_edit).then(function (response) {
                        this.cursos = response.data.cursos;
                        $("#tabla_cursos").niftyOverlay('hide');
                    }).catch(function (response) {
                        swal('Error', 'No se pudo cargar', 'error');
                        $("#tabla_cursos").niftyOverlay('hide');
                    });
                }
            }
        });
    </script>
@endsection
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection