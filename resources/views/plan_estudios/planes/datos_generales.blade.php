@extends('layouts.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{route('plan_estudios.plan.index', ['escuela'=>$plan->escuela->id])}}">{{$plan->escuela->abreviatura}}</a>
    </li>
    <li class="active">Datos generales</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-9">
            <div class="nano" style="height: 100px">
                <div class="nano-content">
                    <div class="panel panel-bordered-default">
                        <div class="panel-heading" id="aspectos_generales">
                            <h3 class="panel-title">Aspectos generales</h3>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <ui-textbox floating-label label="Denominación del plan" v-model="plan.denominacion"></ui-textbox>
                                </div>
                                <div class="col-md-6">
                                    <ui-textbox floating-label label="Código" v-model="plan.codigo"></ui-textbox>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <ui-textbox floating-label label="Resolución de Consejo de Facultad" v-model="plan.resolucion_aprobacion"></ui-textbox>
                                </div>
                                <div class="col-md-6">
                                    <ui-textbox floating-label label="Año de creación" v-model="plan.creacion"></ui-textbox>
                                </div>
                            </div>
                        </div>
                        <div class="panel-heading" id="resoluciones_aprobacion">
                            <h3 class="panel-title">Resoluciones de aprobación
                                <ui-button color="primary" type="secondary" icon="add" @click="agregarResolucionAprobacion">
                                    Agregar
                                </ui-button>
                            </h3>
                        </div>
                        <div class="panel-body">
                            <div class="row" v-for="(resolucion_aprobacion, index) in plan.resoluciones_aprobacion">
                                <div class="col-md-12">
                                    <div class="input-group mar-btm-xs">
                                        <input type="text" class="form-control" v-model="resolucion_aprobacion.descripcion"
                                               placeholder="Resolución de aprobación">
                                        <div class="input-group-btn">
                                            <ui-button color="red" type="secondary" icon="remove" @click="quitarResolucionAprobacion(index)">
                                                Eliminar
                                            </ui-button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="panel-heading">
                            <h3 class="panel-title">Control de documentos
                            </h3>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-bordered table-condensed">
                                        <thead>
                                        <tr>
                                            <th class="text-center" width="12%">Acción</th>
                                            <th class="text-center">Cargo</th>
                                            <th class="text-center">Nombre</th>
                                            <th class="text-center" width="13%">Fecha</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="documento in plan.control_documentos">
                                            <td class="pad-no text-middle text-center">@{{ documento.accion }}asdas</td>
                                            <td class="pad-no">
                                                <input type="text" class="form-control table-control" v-model="documento.cargo">
                                            </td>
                                            <td class="pad-no">
                                                <input type="text" class="form-control table-control" v-model="documento.nombre">
                                            </td>
                                            <td class="pad-no">
                                                <input type="date" class="form-control table-control" v-model="documento.fecha">
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="panel-heading">
                            <h3 class="panel-title">Control de cambios
                            </h3>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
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
                                        <tr v-for="cambio in plan.control_cambios">
                                            <td class="pad-no">
                                                <input type="text" class="form-control table-control" v-model="cambio.version">
                                            </td>
                                            <td class="pad-no">
                                                <input type="text" class="form-control table-control" v-model="cambio.aprobo">
                                            </td>
                                            <td class="pad-no">
                                                <input type="text" class="form-control table-control" v-model="cambio.fecha_aprobacion">
                                            </td>
                                            <td class="pad-no">
                                                <input type="date" class="form-control table-control" v-model="cambio.descripcion">
                                            </td>
                                            <td class="pad-no">
                                                <input type="date" class="form-control table-control" v-model="cambio.instrumento">
                                            </td>
                                            <td class="pad-no text-middle text-center">
                                                <ui-button color="red" type="secondary" icon="remove" @click="quitarResolucionAprobacion(index)">
                                                    Eliminar
                                                </ui-button>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="panel-heading">
                            <h3 class="panel-title">Comisión de Plan de Estudios Actualizado
                            </h3>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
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
                                        <tr v-for="miembro in plan.comision_actualizacion">
                                            <td class="pad-no">
                                                <input type="text" class="form-control table-control" v-model="miembro.cargo">
                                            </td>
                                            <td class="pad-no">
                                                <input type="text" class="form-control table-control" v-model="miembro.nombre">
                                            </td>
                                            <td class="pad-no">
                                                <input type="text" class="form-control table-control" v-model="miembro.vinculacion">
                                            </td>
                                            <td class="pad-no text-middle text-center">
                                                <ui-button color="red" type="secondary" icon="remove" @click="quitarResolucionAprobacion(index)">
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
        <div class="col-md-3">
            <div class="panel">
                <div class="panel-body">
                    <div class="list-group">
                        <a href="#aspectos_generales" class="list-group-item"><h6>Aspectos generales</h6></a>
                        <a href="#resoluciones_aprobacion" class="list-group-item"><h6>Resoluciones de aprobación</h6></a>
                    </div>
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
                plan: {
                    denominacion: '',
                    codigo: '',
                    resolucion_aprobacion: '',
                    creacion: '',
                    resoluciones_aprobacion: [],
                    control_documentos: [],
                    control_cambios: [],
                    comision_actualizacion: []
                }
            },
            created: function(){
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function(){
                    this.$http.get('/api/plan_estudios/plan/'+'{{$plan->id}}'+'/datos_generales').then(function(response){
                        this.plan = response.data.plan;
                    });
                },
                agregarResolucionAprobacion: function () {
                    this.resoluciones_aprobacion.push({
                        denominacion: ''
                    });
                },
                quitarResolucionAprobacion: function (index) {
                    this.resoluciones_aprobacion.splice(index, 1)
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

        .text-middle{
            vertical-align: middle !important;
        }
    </style>
@endsection