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
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="semestres" class="control-label">Semestre: </label>
                        <select class="form-control" id="semestres" v-model="semestre"
                                v-on:change="showCursos(semestre)">
                            <option value="0" selected>Seleccione el semestre...</option>

                            @foreach($semestres as $key => $semestre)
                                <option value="{{$semestre}}">{{$semestre}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="row" v-if="curso">
                <div class="col-md-4">
                    <input type="hidden" id="cursos" value="{{$cursos}}">


                    <div class="list-group">
                        <a v-for="curso in cursos" class="list-group-item" href="#" v-on:click='showFormula(curso)'>
                            <span v-if="curso.nuevo" class="badge badge-danger">Falta fórmula</span>
                            <span v-if="curso.nuevo == false || !curso.nuevo"
                                  class="badge badge-success">Correcto</span>
                            @{{ curso.nombre_curso }} - Sección @{{ curso.seccion }}
                            <br>
                            @{{ curso.nombre_escuela }}
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-8" v-if="curso && curso.nuevo">
                            <div class="row">
                                <p class="text-center text-bold">
                                    <ins> @{{ getFormulaText(curso.variables) }}</ins>
                                    <br>
                                    @{{ sumarPesosVariable(curso.variables) }}
                                </p>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <p v-for="variable in curso.variables" class="text-center">
                                        <span class="text-bold"> @{{ variable.variable }}
                                            : @{{ variable.descripcion }}</span><br>
                                        <ins> @{{ getFormulaText(variable.detalles) }}</ins>
                                        <br>
                                        <span v-if="variable.detalles.length > 0">@{{ sumarPesosVariable(variable.detalles) }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7" v-if="curso && !curso.nuevo">
                            <button
                                    class="btn btn-default btn-hover-danger btn-labeled fa fa-save"
                                    v-on:click="guardarFormulas()">
                                Eliminar y Guardar
                            </button>
                        </div>
                        <div class="col-md-4 pull-right">
                            <div class="form-group">
                                <button v-if="curso.nuevo && curso && variables.length > 0"
                                        class="btn btn-primary btn-labeled fa fa-save"
                                        v-on:click="guardarFormulas()">
                                    Guardar
                                </button>
                                <br>
                                <br>
                                {{--<p v-if="!curso.nuevo" class="text-danger">Volver a guardar una fórmula ya guardada <b>eliminará todas las notas ya ingresadas.</b> La modificación de fórmulas se habilitará a partir del día 29/06/2016</p>
                               --}}
                                <p v-if="curso.nuevo" class="text-red">Asegurese que su fórmula ingresada sea la
                                    correcta. <br>La fórmula ingresada no podrá ser modificada por un tiempo.</p>
                                <a :href="'/formula/' + curso.curso_programado_id + '/edit'"
                                   class="btn btn-mint btn-labeled fa fa-edit" v-if="!curso.nuevo">Modificar</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8" v-if="curso">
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
                                        <td width="20%">Peso</td>
                                        <td width="25%">Fecha</td>
                                        <td width="15%">Control</td>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <template v-for="variable in variables">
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
                                                            {{--   :readonly="variable.detalles.length > 0"
                                                            :value="sumarPesosVariable(variable.detalles)" --}}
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
                                                <button data-original-title="Eliminar" data-toggle="tooltip"
                                                        v-on:click.prevent="destroy(variable)"
                                                        class="add-tooltip btn btn-icon btn-default btn-hover-danger fa fa-remove">
                                                </button>
                                                <button data-original-title="Ver detalles" data-toggle="tooltip"
                                                        v-on:click.prevent="toggleDetalles(variable)"
                                                        class="add-tooltip btn btn-default btn-hover-primary btn-icon fa fa-list"
                                                        :class="{'btn-default' : !variable.visible, 'btn-info' : variable.visible, 'btn-success': !variable.visible && variable.detalles.length > 0}">
                                                </button>
                                            </td>
                                        </tr>
                                        <tr class="bg-primary mar-no pad-no" v-show="variable.visible">
                                            <td colspan="3">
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
                                            <td colspan="5">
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
                                                            <button data-original-title="Eliminar" data-toggle="tooltip"
                                                                    v-on:click.prevent="destroyDetalle(variable.detalles, detalle)"
                                                                    class="add-tooltip btn btn-icon btn-default btn-hover-danger fa fa-remove">
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr class="bg-primary mar-no pad-no"
                                            v-if="variable.visible && variable.detalles.length>0">
                                            <td colspan="5">
                                            </td>
                                        </tr>
                                    </template>
                                    </tbody>
                                </table>
                            </div>

                            <div class="row">
                                @if (user()->administrador())
                                    <button v-if="curso.nuevo && curso && variables.length > 0"
                                            class="btn btn-primary btn-labeled fa fa-save"
                                            v-on:click="guardarFormulas()">
                                        Guardar
                                    </button>
                                @endif
                            </div>
                            <div class="row">

                            </div>
                        </div>
                    </form>
                    <div class="col-md-12">
                        <div class="row">
                            <p class="text-center text-bold text-2x">
                                <ins> @{{ getFormulaText(curso.variables, false) }}</ins>
                                <br>
                                @{{ sumarPesosVariable(curso.variables) }}
                            </p>
                        </div>
                        <div class="row">
                            <p v-for="variable in curso.variables">
                                <span class="text-bold text-center">
                                    @{{ variable.variable }}: @{{ variable.descripcion }}
                                </span><br>
                                <ins> @{{ getFormulaText(variable.detalles, true) }}</ins>
                                <br>
                                <span class="text-center"
                                      v-if="variable.detalles.length > 0">@{{ 100*sumarPesosVariable(variable.detalles)/sumarPesosVariable(variable.detalles) }}
                                    %</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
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
        var variables = [
            {variable: 'EP', descripcion: 'Examen parcial', peso: 2, detalles: []},
            {variable: 'EF', descripcion: 'Examen final', peso: 2, detalles: []},
            {variable: 'PP', descripcion: 'Promedio de prácticas', peso: 1, detalles: []},
            {variable: 'PT', descripcion: 'Promedio de trabajos', peso: 1, detalles: []}
        ];

    </script>
    <script>
        new Vue({
            el: '#app',
            data: {
                cursos: [],
                semestre: '{{config('settings.semestre')}}',
                curso: {},
                variables: [
                    {
                        variable: 'PP', descripcion: 'Promedio de prácticas', peso: 1,
                        detalles: [], visible: false
                    },
                    {
                        variable: 'PT', descripcion: 'Promedio de trabajos', peso: 1,
                        detalles: [], visible: false
                    },
                    {
                        variable: 'EP', descripcion: 'Examen parcial', peso: 2,
                        detalles: [], visible: false
                    },
                    {
                        variable: 'EF', descripcion: 'Examen final', peso: 2,
                        detalles: [], visible: false
                    }
                ]
            },
            ready: function () {


                this.cursos = JSON.parse($('#cursos').val());
                this.prepareCursos();
                this.showFormula(this.cursos[0]);
            },
            methods: {
                prepareCursos: function () {
                    for (var curso in this.cursos) {
                        if (this.tieneVariables(curso)) {
                            this.cursos[curso].variables = [
                                {
                                    variable: 'PP', descripcion: 'Promedio de prácticas', peso: 1,
                                    detalles: [], visible: false
                                },
                                {
                                    variable: 'PT', descripcion: 'Promedio de trabajos', peso: 1,
                                    detalles: [], visible: false
                                },
                                {
                                    variable: 'EP', descripcion: 'Examen parcial', peso: 2,
                                    detalles: [], visible: false
                                },
                                {
                                    variable: 'EF', descripcion: 'Examen final', peso: 2,
                                    detalles: [], visible: false
                                }
                            ];
                            if (this.cursos[curso])
                                this.cursos[curso].nuevo = true;
                        }
                    }
                },
                showCursos: function (semestre) {

                    this.$http.get('/formula/create', {
                        semestre: semestre
                    }).then(function (response) {
                        console.log(response.data);
                        this.cursos = response.data;
                        for (var curso in this.cursos) {
                            if (this.tieneVariables(curso)) {
                                this.cursos[curso].variables = [
                                    {
                                        variable: 'PP', descripcion: 'Promedio de prácticas', peso: 1,
                                        detalles: [], visible: false
                                    },
                                    {
                                        variable: 'PT', descripcion: 'Promedio de trabajos', peso: 1,
                                        detalles: [], visible: false
                                    },
                                    {
                                        variable: 'EP', descripcion: 'Examen parcial', peso: 2,
                                        detalles: [], visible: false
                                    },
                                    {
                                        variable: 'EF', descripcion: 'Examen final', peso: 2,
                                        detalles: [], visible: false
                                    }
                                ];
                                if (this.cursos[curso])
                                    this.cursos[curso].nuevo = true;
                            }
                        }
                        this.showFormula(this.cursos[0]);

                    });
                },
                showFormula: function (curso) {
                    this.setFecha(curso, function () {
                        setTimeout(function () {
                            $(".datepicker").datepicker();
                        }, 500);
                    });


                },
                setFecha: function (curso, callback) {
                    this.curso = curso;

                    if (this.curso)
                        this.variables = curso.variables;
                    callback();
                },
                destroy: function (variable) {
                    this.variables.$remove(variable);
                },
                destroyDetalle: function (variable, detalle) {
                    variable.$remove(detalle);
                },
                addDetalle: function (variable) {
                    variable.detalles.push({
                        variable: '', descripcion: '', peso: 1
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
                guardarFormulas: function () {
                    var self = this;

                    if (!$('#form')[0].checkValidity()) {
                        this.notify('warning', 'No guardado', 'Esta intentando guardar variables vacías.');
                        $('<input type="submit">').hide().appendTo('#form').click().remove();
                        return;
                    }

                    bootbox.confirm("¿Está seguro de que desea guardar los cambios? Esto eliminará cualquier nota ya ingresada en este curso.", function (result) {
                        if (result) {
                            self.$http.post('/formula', {
                                curso_programado_id: self.curso.curso_programado_id,
                                variables: self.curso.variables
                            }).then(function () {
                                if (self.curso)
                                    self.curso.nuevo = false;
                                self.notify('success', 'Completado', 'Formula guardada');
                            });
                        }
                        else {
                            self.notify('warning', 'No guardado', 'Cancelado');
                        }
                    });
                },
                addCriterio: function () {
                    this.variables.push({
                        variable: '', descripcion: '', peso: 1,
                        detalles: [], visible: false
                    });
                    setTimeout(function () {
                        $(".datepicker").datepicker();
                    }, 500);
                },
                sumarPesosVariable: function (variables) {
                    var suma = _.sumBy(variables, function (o) {
                        return parseFloat(o.peso);
                    });
                    return suma.toFixed(2);
                },
                getFormulaText: function (variables, bool) {
                    var formula = '';
                    var porcentaje = this.sumarPesosVariable(variables);
                    for (index in variables) {
                        var curso = variables[index];
                        var peso;
                        if (curso.peso % 1 != 0) {
                            peso = parseFloat(curso.peso).toFixed(2);
                        }
                        else {
                            peso = curso.peso
                        }
                        if (bool) {
                            if (index == 0) {
                                formula = formula + '(' + curso.variable + ')';
                            }
                            else {
                                formula = formula + ' + ' + '(' + curso.variable + ')';
                            }
                        }
                        else {
                            if (index == 0) {
                                formula = formula + peso + '(' + curso.variable + ')';
                            }
                            else {
                                formula = formula + ' + ' + peso + '(' + curso.variable + ')';
                            }
                        }
                    }
                    return formula;
                }
            }
        });
    </script>
@endsection