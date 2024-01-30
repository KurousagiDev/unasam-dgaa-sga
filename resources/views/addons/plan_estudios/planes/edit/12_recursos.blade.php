@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{ route('plan_estudios.plan.edit', ['plan' => $plan->id]) }}">{{ $plan->escuela->abreviatura }}</a>
    </li>
    <li class="active">Perfil docente</li>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default" id="panel" data-target="#panel">
                <div class="anchor" id="personal_directivo"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        12.1.1 Personal directivo
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.personal_directivo, {cargo: '', nombre_completo: '', ultimo_grado: '', condicion_cargo: '', fecha_inicio: '', fecha_termino: ''})">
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
                                               v-model="personal.cargo" required></ui-select>
                                </td>
                                <td>
                                    <!--ui-select has-search search-placeholder="Buscar" :options="docentes"
                                               v-model="personal.nombre_completo" required></ui-select-->
                                    <select class="form-control table-control" v-model="personal.nombre_completo">
                                        <option :value="docente.label" v-for="docente in docentes.todos">@{{ docente.label }}</option>
                                    </select>
                                </td>
                                <td>
                                    <ui-select has-search search-placeholder="Buscar" :options="grados"
                                               v-model="personal.ultimo_grado" required></ui-select>
                                </td>
                                <td>
                                    <ui-select has-search search-placeholder="Buscar" :options="condiciones"
                                               v-model="personal.condicion_cargo" required></ui-select>
                                </td>
                                <td>
                                    F.I.: <input type="date" v-model="personal.fecha_inicio"
                                           class="form-control" required>
                                    F.T.: <input type="date" v-model="personal.fecha_termino"
                                           class="form-control" required>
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
                <div class="anchor" id="plana_docente"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        12.1.2 Plana docente
                    </h3>
                </div>
                <div class="panel-heading">
                    <h3 class="panel-title">Docentes nombrados
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.nombrados, {Trabajador: '', titulo: '', especialidad: '', nombre_completo: '', grado: '', condicion: '01'})">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <table class="table table-small table-condensed">
                        <thead>
                            <tr>
                                <th class="text-center" width="35%">Nombres y apellidos</th>
                                <th class="text-center">Grado académico</th>
                                <th class="text-center">Título profesional</th>
                                <th class="text-center">Especialidad</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(nombrado, index) in plan.nombrados">
                                <td>
                                    <!--ui-select has-search search-placeholder="Buscar" :options="docentes"
                                               v-model="nombrado.docente" required></ui-select-->
                                    <select class="form-control table-control" v-model="nombrado.Trabajador">
                                        <option :value="docente.value" v-for="docente in docentes.nombrados">@{{ docente.label }}</option>
                                    </select>
                                </td>
                                <td>

                                </td>
                                <td class="pad-no">
                                    <input type="text" class="form-control table-control" v-model="nombrado.titulo">
                                </td>
                                <td class="pad-no">
                                    <input type="text" class="form-control table-control" v-model="nombrado.especialidad">
                                </td>
                                <td class="text-center text-middle">
                                    <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar(plan.nombrados, index)">
                                        Eliminar
                                    </ui-button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="panel-heading">
                    <h3 class="panel-title">Docentes contratados
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.contratados, {Trabajador: '', titulo: '', especialidad: '', nombre_completo: '', grado: '', condicion: '02'})">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <table class="table table-small table-condensed">
                        <thead>
                            <tr>
                                <th class="text-center" width="35%">Nombres y apellidos</th>
                                <th class="text-center">Grado académico</th>
                                <th class="text-center">Título profesional</th>
                                <th class="text-center">Especialidad</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(contratado, index) in plan.contratados">
                                <td>
                                    <!--ui-select has-search search-placeholder="Buscar" :options="docentes"
                                               v-model="nombrado.docente" required></ui-select-->
                                    <select class="form-control table-control" v-model="contratado.Trabajador">
                                        <option :value="docente.value" v-for="docente in docentes.contratados">@{{ docente.label }}</option>
                                    </select>
                                </td>
                                <td>
                                </td>
                                <td class="pad-no">
                                    <input type="text" class="form-control table-control" v-model="contratado.titulo">
                                </td>
                                <td class="pad-no">
                                    <input type="text" class="form-control table-control" v-model="contratado.especialidad">
                                </td>
                                <td class="text-center text-middle">
                                    <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar(plan.contratados, index)">
                                        Eliminar
                                    </ui-button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="anchor" id="infraestructura"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">12.2 Infraestructura y equipamiento</h3>
                </div>
                <div class="panel-body" v-for="tipo in plan.tipos_ambiente">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="text-h6">@{{ tipo.descripcion }}
                                <ui-button color="primary" type="secondary" icon="add"
                                           @click="agregar(tipo.infraestructura, {nombre: '', cantidad: 1, capacidad: 1, mobiliario: [], equipamiento: []})">
                                    Agregar
                                </ui-button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-small table-condensed">
                                <thead>
                                    <tr>
                                        <th width="15%" class="text-center">Nombre</th>
                                        <th width="10%" class="text-center">Cantidad</th>
                                        <th width="10%" class="text-center">Capacidad</th>
                                        <th width="10%" class="text-center">+</th>
                                        <th class="text-center">
                                            Mobiliario
                                        </th>
                                        <th class="text-center">Equipamiento</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(infraestructura, index) in tipo.infraestructura">
                                        <td class="text-center">
                                            <input type="text" class="form-control" v-model="infraestructura.nombre">
                                        </td>
                                        <td class="text-center">
                                            <input type="number" class="form-control" v-model.number="infraestructura.cantidad">
                                        </td>
                                        <td class="text-center">
                                            <input type="number" class="form-control" v-model.number="infraestructura.capacidad">
                                        </td>
                                        <td>
                                            <ui-button color="primary" type="secondary" icon="add" size="small"
                                                       @click="agregar(infraestructura.mobiliario, {descripcion: ''})">
                                                Mobiliario
                                            </ui-button>
                                            <ui-button color="primary" type="secondary" icon="add" size="small"
                                                       @click="agregar(infraestructura.equipamiento, {descripcion: ''})">
                                                Equipamiento
                                            </ui-button>
                                        </td>
                                        <td class="">

                                            <div class="input-group" v-for="(mob, index) in infraestructura.mobiliario" style="margin-bottom: 2px">
                                                <input type="text" class="form-control input-sm" v-model="mob.descripcion">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-flat-danger btn-sm" type="button"
                                                            @click="quitar(infraestructura.mobiliario, index)"><i class="fa fa-close"></i></button>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="">
                                            <div class="input-group" v-for="(eq, index) in infraestructura.equipamiento" style="margin-bottom: 2px">
                                                <input type="text" class="form-control input-sm" v-model="eq.descripcion">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-flat-danger btn-sm" type="button"
                                                            @click="quitar(infraestructura.equipamiento, index)"><i class="fa fa-close"></i></button>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-center text-middle">
                                            <ui-button color="red" type="secondary" icon="remove"
                                                       @click="quitar(tipo.infraestructura, index)">
                                                Eliminar
                                            </ui-button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <div class="anchor" id="medios"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">12.2.6 Medios y recursos didácticos
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.recursos_didacticos, {cantidad: 1, descripcion: ''})">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-small table-condensed">
                                <thead>
                                    <tr>
                                        <th width="25%" class="text-center">Cantidad</th>
                                        <th class="text-center">Descripción</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(recurso, index) in plan.recursos_didacticos">
                                        <td class="text-center">
                                            <input type="number" class="form-control" v-model="recurso.cantidad">
                                        </td>
                                        <td class="text-center">
                                            <input type="text" class="form-control" v-model="recurso.descripcion">
                                        </td>
                                        <td class="text-center text-middle">
                                            <ui-button color="red" type="secondary" icon="remove"
                                                       @click="quitar(plan.recursos_didacticos, index)">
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
        </div>
    </div>
@endsection
@section('containerclass', 'aside-in aside-bright')
@section('aside')
    <div class="pad-all text-center">
        <ui-button style="width: 100%; height: 4rem; font-size: 1.2rem;" size="large" :loading="loading" color="primary"
                   @click="guardar">Guardar
        </ui-button>
    </div>
    <div class="pad-all text-center">
        <ui-button buttonType="a" style="width: 100%; height: 4rem; font-size: 1.2rem" size="small" href="{{ route('plan_estudios.plan.edit', [$plan]) }}"
                   type="secondary" color="red" raised>Atrás
        </ui-button>
    </div>
    <hr>
    <h5 class="pad-all text-main text-uppercase text-bold">Navegación</h5>
    <div class="list-group bg-trans">
        <div class="list-group-item list-item-sm">
            <h6 class="text-uppercase">
                <div class="badge badge-success badge-icon badge-fw pull-left">12</div>
                Recursos
            </h6>
        </div>
        <div class="list-group bg-trans">
            <a href="#personal_directivo" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                12.1.1 Personal directivo
            </a>
            <a href="#plana_docente" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                12.1.2 Plana docente
            </a>
            <a href="#infraestructura" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                12.2 Infraestructura
            </a>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#main_app",
            data: {
                plan: {
                    personal_directivo: []
                },
                cargos: [],
                docentes: {
                    nombrados: [],
                    contratados: []
                },
                grados: [],
                condiciones: [],
                loading: false,
                filtro: ''
            },
            mounted: function() {
                $("#panel").niftyOverlay();
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    $("#panel").niftyOverlay('show');
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/recursos').then(function(response) {
                        this.plan = response.data.plan;
                        this.cargos = response.data.cargos;
                        this.docentes = response.data.docentes;
                        this.grados = response.data.grados;
                        this.condiciones = response.data.condiciones;

                        $("#panel").niftyOverlay('hide');
                    });
                },
                agregar: function(arreglo, item) {
                    let i = item || {};
                    arreglo.push(i);
                },
                quitar: function(arreglo, index) {
                    arreglo.splice(index, 1);
                },
                guardar: function() {
                    this.loading = true;
                    $("#panel").niftyOverlay('show');
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/recursos', this.plan).then(function(response) {
                        this.loading = false;
                        $("#panel").niftyOverlay('hide');
                        this.obtenerDatos();
                        $.niftyNoty({
                            type: 'success',
                            container: "floating",
                            title: 'Completado',
                            message: 'Datos guardados',
                            closeBtn: true,
                            timer: 500
                        });
                    }).catch(function(response) {
                        this.loading = false;
                        $("#panel").niftyOverlay('hide');
                        $.niftyNoty({
                            type: 'danger',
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
    </style>
@endsection
