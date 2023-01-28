@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{route('plan_estudios.plan.show', ['plan'=>$plan->id])}}">{{$plan->escuela->abreviatura}}</a>
    </li>
    <li class="active">Recursos</li>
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
            <a href="#personal_directivo" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                12.1 Personal directivo
            </a>
            <a href="#docentes_nombrados" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                12.1.2 Docentes Nombrados
            </a>
            <a href="#docentes_contratados" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                12.1.2 Docentes Contratados
            </a>
            <a href="#infraestructura" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                12.2 INFRAESTRUCTURA
            </a>
            <a href="#recursos_didacticos" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                12.2.6 Recursos didácticos
            </a>
        </div>
    </div>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default">
                <div class="anchor" id="personal_directivo"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        12.1 Personal directivo
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.personal_directivo)">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <table class="table table-small table-condensed">
                        <thead>
                        <tr>
                            <th class="text-center" width="30%">Cargo</th>
                            <th class="text-center" width="35%">Nombres y apellidos</th>
                            <th class="text-center">Último grado</th>
                            <th class="text-center">Condición en el cargo</th>
                            <th class="text-center">Período de vigencia</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(personal, index) in plan.personal_directivo">
                            <td>
                                <ui-select has-search search-placeholder="Buscar" :options="cargos"
                                           v-model="personal.cargo"></ui-select>
                            </td>
                            <td>
                                <ui-select has-search search-placeholder="Buscar" :options="docentes"
                                           v-model="personal.nombre_completo"></ui-select>
                            </td>
                            <td>
                                <ui-select has-search search-placeholder="Buscar" :options="grados"
                                           v-model="personal.ultimo_grado"></ui-select>
                            </td>
                            <td>
                                <ui-select has-search search-placeholder="Buscar" :options="condiciones"
                                           v-model="personal.condicion_cargo"></ui-select>
                            </td>
                            <td>
                                F.I.: <input type="date" v-model="personal.fecha_inicio"
                                             class="form-control">
                                F.T.: <input type="date" v-model="personal.fecha_termino"
                                             class="form-control">
                            </td>
                            <td class="text-center text-middle">
                                <ui-icon-button color="red" type="secondary" icon="remove"
                                           @click="quitar(plan.personal_directivo, index)">
                                </ui-icon-button>
                            </td>
                        </tr>
                        </tbody>
                    </table>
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
                <div class="panel-body">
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
    </div>

@endsection
@section('js')
    <script>
        new Vue({
            el: "#main_app",
            data: {
                plan: {
                    personal_directivo: [],
                },
                cargos: [],
                docentes: [],
                grados: [],
                condiciones: [],
                loading: false,
                filtro: '',
            },
            created: function () {
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function () {
                    this.$http.get('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/recursos').then(function (response) {
                        this.plan = response.data.plan;
                        this.cargos = response.data.cargos;
                        this.docentes = response.data.docentes;
                        this.grados = response.data.grados;
                        this.condiciones = response.data.condiciones;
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
                    this.$http.post('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/recursos', this.plan)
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