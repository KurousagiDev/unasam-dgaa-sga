@extends('layout.principal')
@section('pagetitle', 'Formulas')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Registrar nueva fórmula</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                Fórmulas
            </h3>
        </div>
        <div class="panel-body">
            <h4>
                La edición de fórmulas será cerrada el 25/07/2016 {{Carbon::setLocale('es')}}
                ({{ Carbon::parse('2016-07-25 23:59:59')->diffForHumans()}})
            </h4>
            <input type="hidden" id="curso" value="{{$curso}}">

            <div class="row">
                <h4 class="panel-title">@{{curso.nombre_escuela}}
                    <br>
                    <small>@{{ curso.nombre_curso }}</small>
                    <button class="pull-right btn btn-default btn-hover-mint btn-labeled fa fa-plus"
                            v-on:click.prevent="addCriterio()">
                        Agregar criterio
                    </button>
                </h4>
            </div>
            <form id="form">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered">
                            <thead class="bg-gray">
                            <tr class="text-bold">
                                <td width="10%">Variable</td>
                                <td width="30%">Descripción</td>
                                <td width="10%">Peso</td>
                                <td width="20%">Fecha</td>
                                <td width="15%">Control</td>
                                <td width="15%">Estado</td>
                            </tr>
                            </thead>
                            <tbody>
                            <template v-for="variable in curso.variables">
                                <tr>
                                    <td>
                                        <div class="form-group mar-no">
                                            <input type="text" class="form-control input-sm"
                                                   v-model="variable.variable"
                                                   placeholder="Variable" maxlength="4" required>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group mar-no">
                                            <input type="text" class="form-control input-sm"
                                                   v-model="variable.descripcion"
                                                   placeholder="Descripcion" required>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group mar-no">
                                            <input type="number" class="form-control input-sm"
                                                   v-model="variable.peso"
                                                   placeholder="Peso" min="0" step="0.01" required>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group">
                                            <input style="height: 30px;"
                                                   type="text"{{-- v-if="variable.detalles.length < 1" --}}
                                                   class="datepicker form-control"
                                                   v-model="variable.fecha_programada"
                                                   placeholder="Fecha programada" required>
                                        </div>
                                    </td>
                                    <td>
                                        <button data-original-title="Guardar variable" data-toggle="tooltip"
                                                v-on:click.prevent="saveCriterio(variable, 0, 0)" v-if="!variable.id"
                                                class="add-tooltip btn btn-icon btn-default btn-hover-success fa fa-check">
                                        </button>
                                        <button data-original-title="Guardar Modificaciones" data-toggle="tooltip"
                                                v-on:click.prevent="updateVariable(variable)" v-if="variable.id"
                                                class="add-tooltip btn btn-icon btn-default btn-hover-info fa fa-refresh">
                                        </button>
                                        <button data-original-title="Convertir en Detalles" data-toggle="tooltip"
                                                v-if="variable.modificado && variable.tipo == 1"
                                                v-on:click.prevent=""
                                                class="add-tooltip btn btn-icon btn-default btn-hover-mint fa fa-arrow-circle-down">
                                        </button>
                                        <button data-original-title="Eliminar" data-toggle="tooltip"
                                                v-if="!variable.id || (variable.modificado == 0 && variable.tipo == 1)"
                                                v-on:click.prevent="destroy(curso.variables, variable)"
                                                class="add-tooltip btn btn-icon btn-default btn-hover-danger fa fa-close">
                                        </button>
                                        <button data-original-title="Ver detalles" data-toggle="tooltip"
                                               {{-- v-if="!(variable.modificado && variable.tipo == 1)" --}}
                                                v-on:click.prevent="toggleDetalles(variable)"
                                                class="add-tooltip btn btn-default btn-hover-primary btn-icon fa fa-list"
                                                :class="{'btn-default' : !variable.visible, 'btn-info' : variable.visible, 'btn-success': !variable.visible && variable.detalles.length > 0}">
                                        </button>
                                    </td>
                                    <td>
                                        <span class="label" :class="variable.class || 'label-success'">@{{ variable.estado || 'Guardado'}}</span>
                                    </td>
                                </tr>
                                <tr class="bg-primary mar-no pad-no" v-show="variable.visible">
                                    <td colspan="4">
                                        <p class="mar-no text-bold">Composición de la variable</p>
                                    </td>
                                    <td colspan="2">
                                        <button v-on:click.prevent="addDetalle(variable)"
                                                class="mar-no add-tooltip btn btn-xs btn-labeled btn-default btn-hover-mint fa fa-plus">
                                            Añadir componente
                                        </button>
                                    </td>
                                </tr>
                                <tr class="bg-gray-dark"
                                    v-show="variable.visible && variable.detalles.length>0">
                                    <td colspan="6">
                                        <table class="table">
                                            <tbody>
                                            <tr v-for="detalle in variable.detalles">
                                                <td>
                                                    <div class="form-group mar-no">
                                                        <input type="text" class="form-control input-sm"
                                                               v-model="detalle.variable"
                                                               placeholder="Variable" maxlength="4" required>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group mar-no">
                                                        <input type="text" class="form-control  input-sm"
                                                               v-model="detalle.descripcion"
                                                               placeholder="Descripcion" required>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group mar-no">
                                                        <input type="number" class="form-control input-sm"
                                                               v-model="detalle.peso"
                                                               placeholder="Peso" min="0" step="0.01" required>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input style="height: 30px;" type="text"
                                                               class="datepicker form-control"
                                                               v-model="detalle.fecha_programada"
                                                               placeholder="Fecha programada" required>
                                                    </div>
                                                </td>

                                                <td>
                                                    <button data-original-title="Guardar Modificaciones" data-toggle="tooltip"
                                                            v-on:click.prevent="updateVariable(detalle)" v-if="detalle.id"
                                                            class="add-tooltip btn btn-icon btn-default btn-hover-info fa fa-refresh">
                                                    </button>
                                                    <button data-original-title="Guardar variable" data-toggle="tooltip"
                                                            v-on:click.prevent="saveCriterio(detalle, 1, variable.id)"
                                                            v-if="!detalle.id && variable.id"
                                                            class="add-tooltip btn btn-icon btn-default btn-hover-pink fa fa-check">
                                                    </button>
                                                    <button data-original-title="Eliminar" data-toggle="tooltip"
                                                            v-if="!detalle.id || (detalle.modificado == 0 && detalle.tipo == 1)"
                                                            v-on:click.prevent="destroy(variable.detalles, detalle)"
                                                            class="add-tooltip btn btn-icon btn-default btn-hover-danger fa fa-remove">
                                                    </button>
                                                </td>
                                                <td>
                                                    <span class="label" :class="detalle.class || 'label-success'">@{{ detalle.estado || 'Guardado'}}</span>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr class="bg-primary mar-no pad-no"
                                    v-if="variable.visible && variable.detalles.length>0">
                                    <td colspan="6">
                                    </td>
                                </tr>
                            </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="row">

                    </div>
                    <div class="row">

                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">

@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/bootstrap-datepicker.js')}}"></script>
    <script src="{{asset('js/plugins/bootbox.js')}}"></script>

    <script>
        new Vue({
            el: '#app',
            data: {
                curso: {}
            },
            ready: function () {
                this.curso = JSON.parse($('#curso').val());
                $("#curso").remove();
                setTimeout(function () {
                    $(".datepicker").datepicker();
                }, 500);
            },
            methods: {
                updateVariable: function (variable) {
                    var self = this;
                    if (variable.id) {
                        bootbox.confirm("¿Modificar los datos de esta variable?", function (result) {
                            if (result) {
                                self.$http.patch('/formula/' + variable.id, {
                                    variable: variable
                                }).then(function (response) {
                                    self.notify('success', 'Variable Modificada', response.data.message);
                                }).catch(function () {
                                    self.notify('danger', 'Error', 'No se pudo eliminar');
                                });
                            }
                            else {
                                self.notify('warning', 'No guardado', 'Cancelado');
                            }
                        });
                    }
                },
                destroy: function (parent, variable) {
                    var self = this;
                    if (variable.id) {
                        bootbox.confirm("¿Confirma eliminar este criterio?", function (result) {
                            if (result) {
                                self.$http.delete('/formula/' + variable.id).then(function (response) {
                                    parent.$remove(variable);
                                    self.notify('success', 'Eliminado', response.data.message);
                                }).catch(function () {
                                    self.notify('danger', 'Error', 'No se pudo eliminar');
                                });
                            }
                            else {
                                self.notify('warning', 'No guardado', 'Cancelado');
                            }
                        });
                        return;
                    }

                    parent.$remove(variable);
                },
                addDetalle: function (variable) {
                    variable.detalles.push({
                        variable: '', descripcion: '', peso: 1, estado: 'No guardado', class: 'label-danger'
                    });
                    setTimeout(function () {
                        $(".datepicker").datepicker();
                    }, 500);
                },
                toggleDetalles: function (variable) {
                    variable.visible = !variable.visible;
                },
                tieneVariables: function (curso) {
                    return !this.cursos[curso].variables || this.cursos[curso].variables.length == 0;
                },
                addCriterio: function () {
                    this.curso.variables.push({
                        variable: '', descripcion: '', peso: 1,
                        detalles: [], visible: false, estado: 'No guardado', class: 'label-danger'
                    });
                    setTimeout(function () {
                        $(".datepicker").datepicker();
                    }, 500);
                },
                sumarPesosVariable: function (variables) {
                    var suma = _.sumBy(variables, function (o) {
                        return parseFloat(o.peso);
                    });
                    return suma.toFixed(1);
                },
                getFormulaText: function (variables) {
                    var formula = '';
                    for (index in variables) {
                        var curso = variables[index];
                        var peso;
                        if (curso.peso % 1 != 0) {
                            peso = parseFloat(curso.peso).toFixed(2);
                        }
                        else {
                            peso = curso.peso
                        }
                        if (index == 0) {
                            formula = formula + peso + '(' + curso.variable + ')';
                        }
                        else {
                            formula = formula + ' + ' + peso + '(' + curso.variable + ')';
                        }
                    }
                    return formula;
                },
                saveCriterio: function (variable, tipo, padre) {
                    var self = this;
                    bootbox.confirm("¿Confirma que desea añadir este nuevo criterio?", function (result) {
                        if (result) {
                            self.$http.post('/formula/' + self.curso.curso_programado_id + '/criterio', {
                                'variable': variable, 'tipo': tipo, 'padre': padre
                            }).then(function (response) {
                                self.curso.variables.$remove(variable);
                                self.notify('success', 'Eliminado', response.data.message);
                                self.curso.variables.push(response.data.variable);
                            }).catch(function () {
                                self.notify('danger', 'Error', 'No se pudo añadir');
                            });
                        }
                        else {
                            self.notify('warning', 'No guardado', 'Cancelado');
                        }
                    });
                }
            }
        });
    </script>
@endsection