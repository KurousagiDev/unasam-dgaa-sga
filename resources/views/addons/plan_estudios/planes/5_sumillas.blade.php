@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{route('plan_estudios.plan.show', ['plan'=>$plan->id])}}">{{$plan->escuela->abreviatura}}</a>
    </li>
    <li class="active">Sumillas</li>
@endsection
@section('containerclass','aside-in aside-bright')
@section('aside')
    <div class="pad-all text-center">
        <ui-button style="width: 100%; height: 4rem; font-size: 1.2rem;" size="large" :loading="loading" color="primary"
                   @click="guardar">Guardar
        </ui-button>
    </div>
    <hr>
    <h5 class="pad-all text-main text-uppercase text-bold">Navegación</h5>
    <!--div class="pad-hor">
        <ui-textbox floating-label label="Filtrar" v-model="filtro"></ui-textbox>
    </div-->
    <div class="list-group bg-trans">
        <div class="list-group-item list-item-sm">
            <h6 class="text-uppercase">
                <div class="badge badge-success badge-icon badge-fw pull-left">-</div>
                Cursos
            </h6>
        </div>
        <div class="list-group bg-trans">

        </div>

    </div>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default table-responsive">
                <table class="table table-bordered table-condensed table-small">
                    <thead>
                    <tr>
                        <th class="text-center">Código</th>
                        <th class="text-center">Asignatura</th>
                        <th class="text-center" width="35%">Resumen de la sumilla</th>
                        <th class="text-center" width="35%">Problemas que resuelve</th>
                    </tr>
                    </thead>
                    <tbody>
                    <template v-for="(curso, index) in plan.cursos" >
                        <tr v-for="(problema, index2) in curso.problemas" v-if="curso.problemas.length > 0">
                            <td :rowspan="curso.problemas.length" v-if="index2 == 0">
                                @{{ curso.codigo_original }}
                            </td>
                            <td :rowspan="curso.problemas.length" v-if="index2 == 0">
                                @{{ curso.nombre }}
                            </td>
                            <td class="pad-no" :rowspan="curso.problemas.length" v-if="index2 == 0">
                                <textarea type="text" class="form-control table-control table-small" v-model="curso.resumen" rows="7"></textarea>
                                <ui-button color="primary" class="mar-all" icon="add" @click="agregar(curso.problemas, {descripcion: ''})">Agregar problema</ui-button>
                            </td>
                            <td class="pad-no">
                                <div class="input-group">
                                    <span class="input-group-addon table-control" style="padding: 3px; min-width: 20px">
                                        <b>@{{ index2 + 1 }}</b> <br>
                                        <button class=" btn btn-flat-danger btn-hover-danger btn-xs square" @click="curso.problemas.splice(index2, 1)">
                                        <i class="fa fa-remove"></i>
                                        </button>
                                    </span>
                                    <textarea type="text" class="form-control table-control table-small" v-model="problema.descripcion" rows="4"></textarea>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="curso.problemas.length === 0">
                            <td>
                                @{{ curso.codigo_original }}
                            </td>
                            <td>
                                @{{ curso.nombre }}
                            </td>
                            <td>
                                <textarea type="text" class="form-control table-control table-small" v-model="curso.resumen" rows="7"></textarea>
                                <ui-button color="primary" class="mar-all" icon="add" @click="agregar(curso.problemas, {descripcion: ''})">Agregar problema</ui-button>
                            </td>
                            <td class="pad-no">
                            </td>
                        </tr>
                    </template>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#main_app",
            data: {
                plan: {
                    cursos: []
                },
                loading: false,
                filtro: ''
            },
            created: function () {
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function () {
                    this.$http.get('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/sumillas').then(function (response) {
                        this.plan = response.data.plan;
                    });
                },
                agregar: function (arreglo, elementos) {
                    let e = elementos || {};
                    arreglo.push(e);
                },
                quitar: function (arreglo, index) {
                    this.plan[arreglo].splice(index, 1);
                },
                guardar: function () {
                    this.loading = true;
                    this.$http.post('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/sumillas', this.plan)
                        .then(function (response) {
                            this.loading = false;
                            this.obtenerDatos();
                            $.niftyNoty({
                                type: 'success',
                                container: "floating",
                                title: 'Completado',
                                message: 'Datos guardados',
                                closeBtn: true,
                                timer: 500
                            });
                        }).catch(function (response) {
                            this.loading = false;
                            $.niftyNoty({
                                type: 'negative',
                                container: "floating",
                                title: 'Error',
                                message: 'No guardado',
                                closeBtn: true,
                                timer: 500
                            });
                        });
                }
            }
        });
    </script>
@endsection
@section('css')
    <style>
        td {
            /*vertical-align: middle !important;*/
        }
    </style>
@endsection