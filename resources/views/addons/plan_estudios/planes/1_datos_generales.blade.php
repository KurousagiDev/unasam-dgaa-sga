@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{route('plan_estudios.plan.show', ['plan'=>$plan->id])}}">{{$plan->escuela->abreviatura}}</a>
    </li>
    <li class="active">Datos generales</li>
@endsection
@section('containerclass','aside-in aside-bright')
@section('aside')
    <div class="pad-all text-center">
        <ui-button style="width: 100%; height: 4rem; font-size: 1.2rem;" size="large" :loading="loading" color="primary" @click="guardar" >Guardar</ui-button>
    </div>
    <hr>
    <h5 class="pad-all text-main text-uppercase text-bold">Navegación</h5>
    <!--div class="pad-hor">
        <ui-textbox floating-label label="Filtrar" v-model="filtro"></ui-textbox>
    </div-->
    <div class="list-group bg-trans">
        <div class="list-group-item list-item-sm">
            <h6 class="text-uppercase">
                <div class="badge badge-success badge-icon badge-fw pull-left">1</div>
                Datos y aspectos generales
            </h6>
        </div>
        <div class="list-group bg-trans">
            <a href="#aspectos_generales" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                Aspectos generales
            </a>
            <a href="#resoluciones_aprobacion" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Resoluciones de aprobación
            </a>
            <a href="#control_documentos" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Control de documentos
            </a>
            <a href="#control_cambios" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Control de cambios
            </a>
            <a href="#comision_actualizacion" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Comisión de actualización
            </a>
            <a href="#bases_legales" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Bases legales
            </a>
            <a href="#mision_vision" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Misión y visión
            </a>
            <a href="#justificacion" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Justificación
            </a>
            <a href="#fundamentacion" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Fundamentacion
            </a>
            <a href="#objetivos_educacionales" class="list-group-item list-item-sm">
                <div class="badge badge-primary badge-icon badge-fw pull-left"></div>
                Objetivos educacionales
            </a>
        </div>
        <div class="list-group-item list-item-sm">
            <a href="#" class="text-uppercase text-bold">
                <div class="badge badge-success badge-icon badge-fw pull-left">2</div>
                Diagnóstico y competencias
            </a>
        </div>
    </div>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default">
                <div class="anchor" id="aspectos_generales"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">Aspectos generales</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <ui-textbox floating-label label="Denominación del plan"
                                        v-model="plan.denominacion" required></ui-textbox>
                        </div>
                        <div class="col-md-6">
                            <ui-textbox floating-label label="Código" disabled v-model="plan.codigo"></ui-textbox>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <ui-textbox floating-label label="Resolución de Consejo de Facultad" required
                                        v-model="plan.resolucion_aprobacion"></ui-textbox>
                        </div>
                        <div class="col-md-6">
                            <ui-textbox type="number" floating-label label="Año de creación" v-model="plan.creacion"
                                        required></ui-textbox>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="resoluciones_aprobacion"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">Resoluciones de aprobación
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar('resoluciones_aprobacion')">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-for="(resolucion_aprobacion, index) in plan.resoluciones_aprobacion">
                        <div class="col-md-12">
                            <div class="input-group mar-btm-xs">
                                <input type="text" class="form-control" required
                                       v-model="resolucion_aprobacion.descripcion"
                                       placeholder="Resolución de aprobación">
                                <div class="input-group-btn">
                                    <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar('resoluciones_aprobacion', index)">
                                        Eliminar
                                    </ui-button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="control_documentos"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">Control de documentos
                        @if(user()->administrador())
                            <ui-button color="primary" type="secondary" icon="add"
                                       @click="agregar('control_documentos')">
                                Agregar
                            </ui-button>
                        @endif
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-bordered table-condensed">
                                <thead>
                                <tr>
                                    <th class="text-center" width="12%">Acción</th>
                                    <th class="text-center">Cargo</th>
                                    <th class="text-center">Nombre</th>
                                    <th class="text-center" width="13%">Fecha</th>
                                    @if(user()->administrador())
                                       <th></th>
                                    @endif
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(documento, index) in plan.control_documentos">
                                    <td class="pad-no text-middle text-center">
                                        @if(user()->administrador())
                                            <input type="text" class="form-control table-control" required
                                                   v-model="documento.accion">
                                        @else
                                            @{{ documento.accion }}
                                        @endif
                                    </td>
                                    <td class="pad-no">
                                        <input type="text" class="form-control table-control" required
                                               v-model="documento.cargo">
                                    </td>
                                    <td class="pad-no">
                                        <input type="text" class="form-control table-control" required
                                               v-model="documento.nombre">
                                    </td>
                                    <td class="pad-no">
                                        <input type="date" class="form-control table-control" required
                                               v-model="documento.fecha">
                                    </td>
                                    @if(user()->administrador())
                                        <td class="pad-no text-middle text-center">
                                            <ui-button color="red" type="secondary" icon="remove"
                                                       @click="quitar('control_documentos', index)">
                                                Eliminar
                                            </ui-button>
                                        </td>
                                    @endif
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="control_cambios"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">Control de cambios
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar('control_cambios')">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12  table-responsive">
                            <table class="table table-bordered table-condensed">
                                <thead>
                                <tr>
                                    <th class="text-center" width="8%">Versión</th>
                                    <th class="text-center">Aprobó</th>
                                    <th class="text-center" width="12%">Fecha de aprobación</th>
                                    <th class="text-center">Descripción del cambio</th>
                                    <th class="text-center">Instrumento aprobatorio</th>
                                    <th class="text-center"></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(cambio, index) in plan.control_cambios">
                                    <td class="pad-no">
                                        <input type="text" class="form-control table-control" required
                                               v-model="cambio.version">
                                    </td>
                                    <td class="pad-no">
                                        <input type="text" class="form-control table-control" required
                                               v-model="cambio.aprobo">
                                    </td>
                                    <td class="pad-no">
                                        <input type="date" class="form-control table-control" required
                                               v-model="cambio.fecha_aprobacion">
                                    </td>
                                    <td class="pad-no">
                                        <input type="text" class="form-control table-control" required
                                               v-model="cambio.descripcion">
                                    </td>
                                    <td class="pad-no">
                                        <input type="text" class="form-control table-control" required
                                               v-model="cambio.instrumento">
                                    </td>
                                    <td class="pad-no text-middle text-center">
                                        <ui-button color="red" type="secondary" icon="remove"
                                                   @click="quitar('control_cambios', index)">
                                            Eliminar
                                        </ui-button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="comision_actualizacion"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Comisión de Plan de Estudios Actualizado
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar('comision_actualizacion')">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-bordered table-condensed">
                                <thead>
                                <tr>
                                    <th width="15%" class="text-center">Cargo</th>
                                    <th class="text-center">Nombre</th>
                                    <th class="text-center">Vinculación</th>
                                    <th class="text-center"></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(miembro, index) in plan.comision_actualizacion">
                                    <td class="pad-no">
                                        <input type="text" class="form-control table-control" required
                                               v-model="miembro.cargo">
                                    </td>
                                    <td class="pad-no">
                                        <input type="text" class="form-control table-control" required
                                               v-model="miembro.nombre">
                                    </td>
                                    <td class="pad-no">
                                        <input type="text" class="form-control table-control" required
                                               v-model="miembro.vinculacion">
                                    </td>
                                    <td class="pad-no text-middle text-center">
                                        <ui-button color="red" type="secondary" icon="remove"
                                                   @click="quitar('comision_actualizacion', index)">
                                            Eliminar
                                        </ui-button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="bases_legales"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">1.2 Bases legales
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar('bases_legales')">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-for="(base, index) in plan.bases_legales">
                        <div class="col-md-12">
                            <div class="input-group mar-btm-xs">
                                <input type="text" class="form-control" required
                                       v-model="base.nombre" placeholder="Base legal">
                                <div class="input-group-btn">
                                    <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar('bases_legales', index)">
                                        Eliminar
                                    </ui-button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="mision_vision"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">1.4 Misión y visión de la facultad
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <ui-textbox floating-label label="Misión de la facultad" multi-line :rows="5" required
                                        v-model="plan.mision.descripcion_mision"></ui-textbox>
                        </div>
                        <div class="col-md-6">
                            <ui-textbox floating-label label="Visión de la facultad" multi-line :rows="5" required
                                        v-model="plan.vision.descripcion_vision"></ui-textbox>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="justificacion"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">1.5 Justificación de actualización del plan de estudios
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <ui-textbox floating-label label="Justificación" multi-line :rows="10" required
                                        v-model="plan.justificacion"></ui-textbox>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="fundamentacion"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">3.3 Fundamentacion de la Carrera
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <ui-textbox floating-label label="Fundamentación" multi-line :rows="10" required
                                        v-model="plan.fundamentacion_carrera"></ui-textbox>
                        </div>
                    </div>
                </div>
                <div class="anchor" id="objetivos_educacionales"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">3.4 Objetivos educacionales de la formación profesional
                        <ui-button color="primary" type="secondary" icon="add"
                                   @click="agregar('objetivos_educacionales')">
                            Agregar
                        </ui-button>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-for="(objetivo, index) in plan.objetivos_educacionales">
                        <div class="col-md-12">
                            <div class="input-group mar-btm-xs">
                                <input type="text" class="form-control" required
                                       v-model="objetivo.descripcion" placeholder="Objetivo educacional">
                                <div class="input-group-btn">
                                    <ui-button color="red" type="secondary" icon="remove"
                                               @click="quitar('objetivos_educacionales', index)">
                                        Eliminar
                                    </ui-button>
                                </div>
                            </div>
                        </div>
                    </div>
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
                    denominacion: '',
                    codigo: '',
                    resolucion_aprobacion: '',
                    creacion: '',
                    resoluciones_aprobacion: [],
                    control_documentos: [],
                    control_cambios: [],
                    comision_actualizacion: [],
                    bases_legales: [],
                    mision: {},
                    vision: {},
                    justificacion: '',
                    fundamentacion_carrera: '',
                    objetivos_educacionales: []
                },
                loading: false,
                filtro: ''
            },
            created: function () {
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function () {
                    this.$http.get('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/datos_generales').then(function (response) {
                        this.plan = response.data.plan;
                    });
                },
                agregar: function (arreglo) {
                    this.plan[arreglo].push({});
                },
                quitar: function (arreglo, index) {
                    this.plan[arreglo].splice(index, 1);
                },
                guardar: function () {
                    this.loading = true;
                    this.$http.post('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/datos_generales', this.plan)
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
    <style>
        .table-control {
            border-radius: 0;
            border-color: rgba(0, 0, 0, 0);
        }

        .mar-btm-xs {
            margin-bottom: 3px;
        }

        .text-middle {
            vertical-align: middle !important;
        }

        .panel-title {
            font-weight: 500;
        }

        .anchor {
            display: block;
            height: 92px;
            margin-top: -92px;
            visibility: hidden;
        }

        html {
            scroll-behavior: smooth;
        }

        #aside-container, #navbar, #mainnav-container {
            position: fixed !important;
        }

        textarea {
            overflow: auto !important;
        }
    </style>
@endsection