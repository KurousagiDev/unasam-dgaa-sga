@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{route('plan_estudios.plan.show', ['plan'=>$plan->id])}}">{{$plan->escuela->abreviatura}}</a>
    </li>
    <li class="active">Perfil docente, implementación del currículo</li>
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
    <div class="list-group-item list-item-sm">
        <a href="#" class="text-uppercase text-bold">
            <div class="badge badge-success badge-icon badge-fw pull-left">1</div>
            Datos y aspectos generales
        </a>
    </div>
    <div class="list-group bg-trans">
        <div class="list-group-item list-item-sm">
            <h6 class="text-uppercase">
                <div class="badge badge-success badge-icon badge-fw pull-left">2</div>
                Diagnóstico y competencias
            </h6>
        </div>
        <div class="list-group bg-trans">
            <a href="#perfil_docente" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                8 Perfil docente
            </a>
            <a href="#lineamientos_metodologicos" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                10.1 Lineamientos metodológicos de enseñanza y aprendizaje
            </a>
            <a href="#areas_ocde" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                10.2.1 Áreas OCDE
            </a>
        </div>

    </div>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default">
                <div class="anchor" id="perfil_docente"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        8 Perfil docente
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.perfil_docente)">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-for="(perfil, index) in plan.perfil_docente">
                        <div class="col-md-12">
                            <div class="input-group mar-btm-xs">
                                <input type="text" class="form-control" required
                                       v-model="perfil.descripcion"
                                       placeholder="Perfil docente">
                                <div class="input-group-btn">
                                    <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar(plan.perfil_docente, index)">
                                        Eliminar
                                    </ui-button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="anchor" id="lineamientos_metodologicos"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        10.1 Lineamientos metodológicos de enseñanza y aprendizaje
                    </h3>
                </div>
                <div class="panel-body">
                    <ui-textbox floating-label label="Lineamientos metodológicos" multi-line rows="8" required
                                v-model="plan.lineamientos_metodologicos"></ui-textbox>
                </div>

                <div class="anchor" id="areas_ocde"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        10.2.1 Áreas OCDE
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar('lineas_investigacion')">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <table class="table table-small table-condensed">
                    <thead>
                    <tr>
                        <th>Área OCDE</th>
                        <th>Línea de investigación</th>
                        <th>Sublíneas de investigación</th>
                        <th>Eliminar</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="(linea, index) in plan.lineas_investigacion">
                        <td class="pad-no text-middle">
                            <input class="form-control table-control" type="text" v-model="linea.linea">
                        </td>
                        <td class="pad-no">
                            <textarea class="form-control table-control" rows="5" v-model="linea.definicion"></textarea>
                        </td>
                        <td class="pad-no">
                            <textarea class="form-control table-control" rows="5" v-model="linea.objetivos"></textarea>
                        </td>
                        <td class="text-center text-middle">
                            <ui-button color="red" type="secondary" icon="remove"
                                       @click="quitar(plan.lineas_investigacion, index)">
                                Eliminar
                            </ui-button>
                        </td>
                    </tr>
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
                    perfil_docente: [],
                    lineamientos_metodologicos: '',
                    lineas_investigacion: [],
                },
                loading: false,
                filtro: '',
            },
            created: function () {
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function () {
                    this.$http.get('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/perfil_docente').then(function (response) {
                        this.plan = response.data.plan;
                    });
                },
                agregar: function (arreglo, elementos) {
                    let e = elementos || {};
                    arreglo.push(e);
                },
                quitar: function (arreglo, index) {
                    arreglo.splice(index, 1);
                },
                guardar: function () {
                    this.loading = true;
                    this.$http.post('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/perfil_docente', this.plan)
                        .then(function (response) {
                            this.loading = false;
                            $.niftyNoty({
                                type: 'success',
                                container: "floating",
                                title: 'Completado',
                                message: 'Datos guardados',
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
    <link rel="stylesheet" href="{{asset('css/plan_estudios/extras.css')}}">
@endsection