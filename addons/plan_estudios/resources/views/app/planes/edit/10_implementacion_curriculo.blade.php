@extends('plan_estudios::layouts.app')
@section('header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">{{ $plan->escuela->nombre }}</a></li>
            <li class="breadcrumb-item active">Implementación del currículo</li>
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
                    <div class="anchor" id="lineamientos_metodologicos"></div>
                    <div class="card-title">
                        <h3>10.1 Lineamientos metodológicos de enseñanza y aprendizaje</h3>
                    </div>
                    <div class="card-text">
                        <ui-textbox floating-label label="Lineamientos metodológicos" multi-line rows="8" required
                                v-model="plan.lineamientos_metodologicos"></ui-textbox>
                    </div>
                    
                    <div class="anchor" id="vinculacion"></div>
                    <div class="card-title">
                        <h3>10.2 Vinculación entre la formación profesional, investigación formativa y responsabilidad social
                            <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.vinculaciones, {programa: '', proyectos: []})">
                                Agregar
                            </ui-button>
                        </h3>
                    </div>
                    <div class="card-text">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th width="15%">Programa</th>
                                    <th width="15%">Proyecto</th>
                                    <th>Actividades de RSU</th>
                                    <th>Actividades de investigación formativa</th>
                                    <th>Asignaturas integradas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(vinculacion, index) in plan.vinculaciones">
                                    <tr v-for="(proyecto, index2) in vinculacion.proyectos" v-if="vinculacion.proyectos.length > 0">
                                        <td v-if="index2 == 0" :rowspan="vinculacion.proyectos.length">
                                            <input type="text" class="form-control" v-model="vinculacion.programa">
                                            <ui-button color="primary" class="mt-2" icon="add"
                                                   @click="agregar(vinculacion.proyectos, {nombre: '', actividades_rsu: [], actividades_investigacion: [], asignaturas_integradas: []})">
                                                Agregar proyecto
                                            </ui-button>
                                            <hr>
                                            <ui-button color="red" type="secondary" icon="remove" size="small"
                                                   @click="quitar(plan.vinculaciones, index)">
                                                Eliminar
                                            </ui-button>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" v-model="proyecto.nombre">
                                            <hr>
                                            <ui-button color="primary" type="secondary" icon="add" size="small"
                                                   @click="agregar(proyecto.actividades_rsu, {descripcion: ''})">
                                                Actividad RSU
                                            </ui-button>
                                            <br>
                                            <ui-button color="primary" type="secondary" icon="add" size="small"
                                                   @click="agregar(proyecto.actividades_investigacion, {descripcion: ''})">
                                                Actividad investigación
                                            </ui-button>
                                            <br>
                                            <ui-button color="primary" type="secondary" icon="add" size="small"
                                                   @click="agregar(proyecto.asignaturas_integradas, {descripcion: ''})">
                                                Asignatura integrada
                                            </ui-button>
                                            <hr>
                                            <ui-button color="red" type="secondary" icon="remove" size="small"
                                                   @click="quitar(vinculacion.proyectos, index2)">
                                                Eliminar proyecto
                                            </ui-button>
                                        </td>
                                        <td>
                                            <div class="input-group mb-1" v-for="(rsu, index) in proyecto.actividades_rsu">
                                                <input type="text" class="form-control form-control-sm" v-model="rsu.descripcion">
                                                <button class="btn btn-outline-danger btn-sm" type="button"
                                                        @click="quitar(proyecto.actividades_rsu, index)"><i class="fa fa-close"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-1" v-for="(investigacion, index) in proyecto.actividades_investigacion">
                                                <input type="text" class="form-control form-control-sm" v-model="investigacion.descripcion">
                                                <button class="btn btn-outline-danger btn-sm" type="button"
                                                        @click="quitar(proyecto.actividades_investigacion, index)"><i class="fa fa-close"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-1" v-for="(asignatura, index) in proyecto.asignaturas_integradas">
                                                <input type="text" class="form-control form-control-sm" v-model="asignatura.descripcion">
                                                <button class="btn btn-outline-danger btn-sm" type="button"
                                                        @click="quitar(proyecto.asignaturas_integradas, index)"><i class="fa fa-close"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="vinculacion.proyectos.length == 0">
                                        <td>
                                            <input type="text" class="form-control" v-model="vinculacion.programa">
                                            <ui-button color="primary" class="mt-2" icon="add"
                                                   @click="agregar(vinculacion.proyectos, {nombre: '', actividades_rsu: [], actividades_investigacion: [], asignaturas_integradas: []})">
                                                Agregar proyecto
                                            </ui-button>
                                            <hr>
                                            <ui-button color="red" type="secondary" icon="remove" size="small"
                                                   @click="quitar(plan.vinculaciones, index)">
                                                Eliminar
                                            </ui-button>
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="anchor" id="areas_ocde"></div>
                    <div class="card-title">
                        <h3>10.3 Lineamientos de investigación
                            <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.lineas_investigacion, {linea: '',definicion: '',objetivos: ''})">
                                Agregar
                            </ui-button>
                        </h3>
                    </div>
                    <div class="card-text">
                        <table class="table table-sm">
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
                                    <td class="p-0 align-middle">
                                        <input class="form-control rounded-0" type="text" v-model="linea.linea" required>
                                    </td>
                                    <td class="p-0">
                                        <textarea class="form-control rounded-0" rows="5" v-model="linea.definicion"
                                              required></textarea>
                                    </td>
                                    <td class="p-0">
                                        <textarea class="form-control rounded-0" rows="5" v-model="linea.objetivos"
                                              required></textarea>
                                    </td>
                                    <td class="text-center align-middle">
                                        <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar(plan.lineas_investigacion, index)">
                                            Eliminar
                                        </ui-button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="anchor" id="practicas_pre"></div>
                    <div class="card-title">
                        <h3>10.4 Prácticas pre profesionales</h3>
                    </div>
                    <div class="card-text">
                        <ui-textbox floating-label label="Prácticas pre profesionales" multi-line
                                rows="8" required v-model="plan.practicas_pre"></ui-textbox>
                    </div>
                    
                    <div class="anchor" id="certificacion"></div>
                    <div class="card-title">
                        <h3>10.6 Implementación de la Certificación progresiva
                            <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.certificaciones, { requisitos: '', denominacioncertificado: '', periodoevaluacion: '', unidadresponsable: '' })">
                                Agregar
                            </ui-button>
                        </h3>
                    </div>
                    <div class="card-text">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th width="2%">N°</th>
                                    <th width="30%">Requisitos mínimos</th>
                                    <th>Denominación de la certificación</th>
                                    <th>Período de evaluación</th>
                                    <th>Unidad académica responsable</th>
                                    <th>Eliminar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(certificacion, index) in plan.certificaciones">
                                    <td>@{{ index + 1 }}</td>
                                    <td class="p-0">
                                        <textarea v-model="certificacion.requisitos" class="form-control rounded-0" rows="5"></textarea>
                                    </td>
                                    <td class="p-0">
                                        <textarea v-model="certificacion.denominacioncertificado" class="form-control rounded-0" rows="5"></textarea>
                                    </td>
                                    <td class="p-0">
                                        <textarea v-model="certificacion.periodoevaluacion" class="form-control rounded-0" rows="5"></textarea>
                                    </td>
                                    <td class="p-0">
                                        <textarea v-model="certificacion.unidadresponsable" class="form-control rounded-0" rows="5"></textarea>
                                    </td>
                                    <td>
                                        <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar(plan.certificaciones, index)">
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
                <span class="badge bg-success rounded-pill me-2">10</span>
                Implementación del currículo
            </h6>
        </div>
        <div class="list-group">
            <a href="#lineamientos_metodologicos" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                10.1 Lineamientos metodológicos de enseñanza y aprendizaje
            </a>
            <a href="#vinculacion" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                10.2 Vinculación
            </a>
            <a href="#areas_ocde" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                10.3 Lineamientos de investigación
            </a>
            <a href="#practicas_pre" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                10.4 Prácticas pre profesionales
            </a>
            <a href="#certificacion" class="list-group-item list-group-item-action">
                <span class="badge bg-primary rounded-pill me-2"></span>
                10.6 Certificación progresiva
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
                    certificaciones: [],
                    vinculaciones: []
                },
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
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/implementacion_curriculo').then(function(response) {
                        this.plan = response.data.plan;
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
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/implementacion_curriculo', this.plan)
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
