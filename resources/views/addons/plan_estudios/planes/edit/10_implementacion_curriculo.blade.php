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
                <div class="anchor" id="vinculacion"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        10.2 Vinculación entre la formación profesional, investigación formativa y responsabilidad social
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.vinculaciones, {programa: '', proyectos: []})">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <table class="table table-small table-bordered table-condensed">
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
                                        <input type="text" class="form-control square" v-model="vinculacion.programa">
                                        <ui-button color="primary" class="mar-top" icon="add"
                                                   @click="agregar(vinculacion.proyectos, {nombre: '', actividades_rsu: [], actividades_investigacion: [], asignaturas_integradas: []})">Agregar
                                            proyecto
                                        </ui-button>
                                        <hr>
                                        <ui-button color="red" type="secondary" icon="remove" size="small"
                                                   @click="quitar(plan.vinculaciones, index)">
                                            Eliminar
                                        </ui-button>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control square" v-model="proyecto.nombre">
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
                                        <div class="input-group" v-for="(rsu, index) in proyecto.actividades_rsu" style="margin-bottom: 2px">
                                            <input type="text" class="form-control input-sm" v-model="rsu.descripcion">
                                            <span class="input-group-btn">
                                                <button class="btn btn-flat-danger btn-sm" type="button"
                                                        @click="quitar(proyecto.actividades_rsu, index)"><i class="fa fa-close"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group" v-for="(investigacion, index) in proyecto.actividades_investigacion" style="margin-bottom: 2px">
                                            <input type="text" class="form-control input-sm" v-model="investigacion.descripcion">
                                            <span class="input-group-btn">
                                                <button class="btn btn-flat-danger btn-sm" type="button"
                                                        @click="quitar(proyecto.actividades_investigacion, index)"><i class="fa fa-close"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group" v-for="(asignatura, index) in proyecto.asignaturas_integradas" style="margin-bottom: 2px">
                                            <input type="text" class="form-control input-sm" v-model="asignatura.descripcion">
                                            <span class="input-group-btn">
                                                <button class="btn btn-flat-danger btn-sm" type="button"
                                                        @click="quitar(proyecto.asignaturas_integradas, index)"><i class="fa fa-close"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="vinculacion.proyectos.length == 0">
                                    <td>
                                        <input type="text" class="form-control square" v-model="vinculacion.programa">
                                        <ui-button color="primary" class="mar-top" icon="add"
                                                   @click="agregar(vinculacion.proyectos, {nombre: '', actividades_rsu: [], actividades_investigacion: [], asignaturas_integradas: []})">Agregar
                                            proyecto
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
                <div class="panel-heading">
                    <h3 class="panel-title">
                        10.3 Lineamientos de investigación
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.lineas_investigacion, {linea: '',definicion: '',objetivos: ''})">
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
                                    <input class="form-control table-control" type="text" v-model="linea.linea" required>
                                </td>
                                <td class="pad-no">
                                    <textarea class="form-control table-control" rows="5" v-model="linea.definicion"
                                              required></textarea>
                                </td>
                                <td class="pad-no">
                                    <textarea class="form-control table-control" rows="5" v-model="linea.objetivos"
                                              required></textarea>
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

                <div class="anchor" id="practicas_pre"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        10.4 Prácticas pre profesionales
                    </h3>
                </div>
                <div class="panel-body">
                    <ui-textbox floating-label label="Prácticas pre profesionales" multi-line
                                rows="8" required v-model="plan.practicas_pre"></ui-textbox>
                </div>
                <div class="anchor" id="practicas_pre"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        10.6 Implementación de la Certificación progresiva
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar(plan.certificaciones, { requisitos: '', denominacioncertificado: '', periodoevaluacion: '', unidadresponsable: '' })">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <table class="table table-condensed">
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
                                <td class="pad-no">
                                    <textarea v-model="certificacion.requisitos" class="form-control table-control" rows="5"></textarea>
                                </td>
                                <td class="pad-no">
                                    <textarea v-model="certificacion.denominacioncertificado" class="form-control table-control" rows="5"></textarea>
                                </td>
                                <td class="pad-no">
                                    <textarea v-model="certificacion.periodoevaluacion" class="form-control table-control" rows="5"></textarea>
                                </td>
                                <td class="pad-no">
                                    <textarea v-model="certificacion.unidadresponsable" class="form-control table-control" rows="5"></textarea>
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
                <div class="badge badge-success badge-icon badge-fw pull-left">10</div>
                Implementación del currículo
            </h6>
        </div>
        <div class="list-group bg-trans">
            <a href="#lineamientos_metodologicos" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                10.1 Lineamientos metodológicos de enseñanza y aprendizaje
            </a>
            <a href="#vinculacion" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                10.2 Vinculación
            </a>
            <a href="#areas_ocde" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                10.3 Lineamientos de investigación
            </a>
            <a href="#practicas_pre" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                10.4 Prácticas pre profesionales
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
                $("#panel").niftyOverlay();
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    $("#panel").niftyOverlay('show');
                    this.$http.get('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/implementacion_curriculo').then(function(response) {
                        this.plan = response.data.plan;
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
                    this.$http.post('/api/plan_estudios/plan/' + '{{ $plan->id }}' + '/implementacion_curriculo', this.plan).then(function(
                    response) {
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
