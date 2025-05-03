@extends('plan_estudios::layouts.app')
@section('header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">{{ $plan->escuela->nombre }}</a></li>
            <li class="breadcrumb-item active">Recursos</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 display-6 fw-bold">Plan de estudios</h1>
    <p class="lead">Edición de plan de estudios</p>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body" id="panel_carga" data-target="#panel_carga">
                    <div class="anchor" id="personal_directivo"></div>
                    <div class="card-title">
                        <h3>12.1.1 Personal directivo
                            <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.personal_directivo, {cargo: '', nombre_completo: '', ultimo_grado: '', condicion_cargo: '', fecha_inicio: '', fecha_termino: ''})">
                                Agregar
                            </ui-button>
                        </h3>
                    </div>
                    <div class="card-text">
                        <table class="table table-sm">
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
                                        <select class="form-select" v-model="personal.nombre_completo">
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
                                    <td class="text-center align-middle">
                                        <button class="btn btn-outline-danger btn-sm" @click="quitar(plan.personal_directivo, index)">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="anchor" id="plana_docente"></div>
                    <div class="card-title">
                        <h3>12.1.2 Plana docente</h3>
                    </div>
                    
                    <div class="card-title">
                        <h3>Docentes nombrados
                            <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.nombrados, {Trabajador: '', titulo: '', especialidad: '', nombre_completo: '', grado: '', condicion: '01'})">
                                Agregar
                            </ui-button>
                        </h3>
                    </div>
                    <div class="card-text">
                        <table class="table table-sm">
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
                                        <select class="form-select" v-model="nombrado.Trabajador">
                                            <option :value="docente.value" v-for="docente in docentes.nombrados">@{{ docente.label }}</option>
                                        </select>
                                    </td>
                                    <td>
                                    </td>
                                    <td class="p-0">
                                        <input type="text" class="form-control rounded-0" v-model="nombrado.titulo">
                                    </td>
                                    <td class="p-0">
                                        <input type="text" class="form-control rounded-0" v-model="nombrado.especialidad">
                                    </td>
                                    <td class="text-center align-middle">
                                        <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar(plan.nombrados, index)">
                                            Eliminar
                                        </ui-button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="card-title">
                        <h3>Docentes contratados
                            <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.contratados, {Trabajador: '', titulo: '', especialidad: '', nombre_completo: '', grado: '', condicion: '02'})">
                                Agregar
                            </ui-button>
                        </h3>
                    </div>
                    <div class="card-text">
                        <table class="table table-sm">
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
                                        <select class="form-select" v-model="contratado.Trabajador">
                                            <option :value="docente.value" v-for="docente in docentes.contratados">@{{ docente.label }}</option>
                                        </select>
                                    </td>
                                    <td>
                                    </td>
                                    <td class="p-0">
                                        <input type="text" class="form-control rounded-0" v-model="contratado.titulo">
                                    </td>
                                    <td class="p-0">
                                        <input type="text" class="form-control rounded-0" v-model="contratado.especialidad">
                                    </td>
                                    <td class="text-center align-middle">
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
                    <div class="card-title">
                        <h3>12.2 Infraestructura y equipamiento</h3>
                    </div>
                    <div class="card-text" v-for="tipo in plan.tipos_ambiente">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="h6">@{{ tipo.descripcion }}
                                    <ui-button color="primary" type="secondary" icon="add"
                                           @click="agregar(tipo.infraestructura, {nombre: '', cantidad: 1, capacidad: 1, mobiliario: [], equipamiento: []})">
                                        Agregar
                                    </ui-button>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-sm">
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
                                                <div class="input-group mb-1" v-for="(mob, index) in infraestructura.mobiliario">
                                                    <input type="text" class="form-control form-control-sm" v-model="mob.descripcion">
                                                    <button class="btn btn-outline-danger btn-sm" type="button"
                                                            @click="quitar(infraestructura.mobiliario, index)"><i class="fa fa-close"></i></button>
                                                </div>
                                            </td>
                                            <td class="">
                                                <div class="input-group mb-1" v-for="(eq, index) in infraestructura.equipamiento">
                                                    <input type="text" class="form-control form-control-sm" v-model="eq.descripcion">
                                                    <button class="btn btn-outline-danger btn-sm" type="button"
                                                            @click="quitar(infraestructura.equipamiento, index)"><i class="fa fa-close"></i></button>
                                                </div>
                                            </td>
                                            <td class="text-center align-middle">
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
                    <div class="card-title">
                        <h3>12.2.6 Medios y recursos didácticos
                            <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.recursos_didacticos, {cantidad: 1, descripcion: ''})">
                                Agregar
                            </ui-button>
                        </h3>
                    </div>
                    <div class="card-text">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-sm">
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
                                            <td class="text-center align-middle">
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
    </div>
@endsection
@section('aside')
    <div class="p-2 text-center">
        <button class="btn btn-primary btn-lg" @click="guardar" :disabled="loading">
            <i class="psi-save me-2"></i> Guardar
        </button>
    </div>
    <div class="p-2 text-center">
        <ui-button buttonType="a" style="width: 80%" size="small" href="{{ route('plan_estudios.plan.edit', [$plan]) }}"
                   type="secondary" color="black">
            <i class="psi-arrow-out-left me-2"></i> Atrás
        </ui-button>
    </div>
    <hr>
    <h5 class="p-3 text-uppercase fw-bold">Navegación</h5>
    <div class="list-group">
        <div class="list-group-item">
            <h6 class="text-uppercase mb-0">
                <span class="badge bg-success rounded-pill me-2">12</span>
                Recursos
            </h6>
        </div>
        <div class="list-group">
            <a href="#personal_directivo" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                12.1.1 Personal directivo
            </a>
            <a href="#plana_docente" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                12.1.2 Plana docente
            </a>
            <a href="#infraestructura" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                12.2 Infraestructura
            </a>
            <a href="#medios" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                12.2.6 Medios y recursos didácticos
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
                this.loading = true;
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    this.loading = true;
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/recursos').then(function(response) {
                        this.plan = response.data.plan;
                        this.cargos = response.data.cargos;
                        this.docentes = response.data.docentes;
                        this.grados = response.data.grados;
                        this.condiciones = response.data.condiciones;
                        this.loading = false;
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
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/recursos', this.plan)
                        .then(function(response) {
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
                        }).catch(function(response) {
                            this.loading = false;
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
        .anchor {
            display: block;
            height: 92px;
            margin-top: -92px;
            visibility: hidden;
        }

        html {
            scroll-behavior: smooth;
        }

        #aside-container,
        #navbar,
        #mainnav-container {
            position: fixed !important;
        }

        textarea {
            overflow: auto !important;
        }
    </style>
@endsection
