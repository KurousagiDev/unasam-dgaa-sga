@extends('layouts.evaluacion_competencias.app')
@section('pagetitle', $curso->datoscurso->Nombre . ' - Ingreso de notas')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Registro de notas</h1>
@endsection
@section('breadcrumb')
    <li>{{$curso->trabajadorteoria->NombreCompleto}}</li>
    <li>{{$curso->datoscurso->Nombre}}</li>
    <li class="active">Seccion: {{$curso->Seccion}}</li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary" id="app">
        <div class="panel-heading">
            {{--  <div class="panel-control">
                Ordenar por: @{{ criterio=='alumno'?'Código':'Nombres y apellidos' }}
                <div class="btn-group">
                    <button data-toggle="dropdown" class="dropdown-toggle btn btn-hover-mint btn-success"
                            aria-expanded="false">
                        <i class="fa fa-gear fa-lg"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-right">
                          <li><a href="#" v-on:click="setCriterioOrden('nombre_alumno')">Nombres</a></li>
                          <li><a href="#" v-on:click="setCriterioOrden('alumno')">Códigos</a></li>
                      </ul>
                </div>
            </div>--}}
            <h3 class="panel-title">
                Curso: {{$curso->datoscurso->Nombre}}
                <small>Escuela: {{$curso->datoscurso->escuela->nombre}}</small>
            </h3>

        </div>
        <div class="panel-body">
            <form action="{{route('nota.update', $curso)}}" method="POST" id="form_notas">
                {{method_field('PUT')}}
                <input type="hidden" id="variables" value="{{$variables}}">

                <input type="hidden" id="notas" value="{{$notas}}">

                <div class="table table-responsive">
                    <table class="table table-bordered table-hover pad-no mar-no" id="table_notas_edit">
                        <thead>
                        <tr class="text-bold bg-gray-dark">
                            <th style="font-size:13px;" rowspan="2">Código</th>
                            <th style="font-size:13px;" rowspan="2">Alumno</th>
                            <template v-for="variable in variables">
                                <th :colspan="variable.detalles.length"
                                    style="font-size:11px; padding: 2px; vertical-align: middle"
                                    v-if="variable.detalles.length>0">@{{variable.descripcion}}
                                </th>
                                <th rowspan="2">@{{variable.variable}}
                                    <a v-if="variable.tipo==1" href="#"
                                       class="add-tooltip fa fa-question-circle fa-lg unselectable"
                                       data-html="true"
                                       data-title="<h4>@{{ variable.descripcion }}</h4><p style='width:150px'>Modificable hasta:
                                   <br> @{{ variable.modificable_hasta }}
                                       @{{ fechaPasada(variable.modificable_hasta)?' <br> Si desea modificar estas notas, solicite autorización de su director de escuela.':'' }}
                                               </p>"
                                       data-original-title="" title=""></a>
                                </th>
                            </template>
                            <th rowspan="2" style="font-size:13px;">P.Final</th>
                        </tr>
                        <tr class="text-bold bg-gray">

                            <template v-for="variable in variables">
                                <th v-for="detalle in variable.detalles" width="45px"
                                    style="white-space: nowrap; font-size: 13px">
                                    @{{detalle.variable}}
                                    <a href="#" class="add-tooltip fa fa-question-circle fa-lg unselectable"
                                       data-html="true"
                                       data-title="<h4>@{{ detalle.descripcion }}</h4><p style='width:150px'>Modificable hasta:
                                   <br> @{{ detalle.modificable_hasta }}
                                       @{{ fechaPasada(detalle.modificable_hasta)?' <br> Si desea modificar estas notas, solicite autorización de su director de escuela.':'' }}
                                               </p>"
                                       data-original-title="" title=""></a>
                                </th>
                                {{--  <th rowspan="2">@{{variable.descripcion}}
                                        <a v-if="variable.tipo==1" href="#"
                                           class="add-tooltip fa fa-question-circle fa-lg unselectable"
                                           data-html="true"
                                           data-title="<h4>@{{ variable.descripcion }}</h4><p style='width:150px'>Modificable hasta:
                                       <br> @{{ variable.modificable_hasta }}
                                           @{{ fechaPasada(variable.modificable_hasta)?' <br> Si desea modificar estas notas, solicite autorización de su director de escuela.':'' }}
                                                   </p>"
                                           data-original-title="" title=""></a>
                                    </th>--}}
                            </template>
                        </tr>
                        </thead>
                        <tbody>
                        <template v-for="nota in notas">
                            <tr :class="{'success': getPromedioFinal(nota)>=10.5}">
                                <td style="font-size: 10px; padding: 0 3px 0 3px; vertical-align: middle">@{{ nota.alumno }}</td>
                                <td style="font-size: 10px; padding: 0 3px 0 3px; vertical-align: middle; white-space: nowrap">@{{ nota.nombre_alumno }}</td>
                                <template v-for="variable in nota.variables">
                                    <td class="pad-no" v-for="detalle in variable.detalles">
                                        <div class="form-group mar-no pad-no" v-if="detalle.tipo == 1">
                                            <input type="number" class="form-control pad-no" v-model="detalle.valor"
                                                   @change="revisarValor(detalle)"
                                                   :disabled="fechaPasada(detalle)"
                                                   style="text-align: right;" width="45px"
                                                   min="0" step="0.01" max="20"
                                                   title="Valor"></div>
                                    </td>
                                    <td class="bg-gray pad-no">
                                        <div class="form-group mar-no pad-no" v-if="variable.tipo == 1">
                                            <input type="number" class="form-control pad-no" v-model="variable.valor"
                                                   :value="variable.valor >= 21?'No ingresado':variable.valor"
                                                   :disabled="fechaPasada(variable)"
                                                   width="45px"
                                                   style="text-align: right;"
                                                   :placeholder="variable.variable" min="0" max="20" step="0.01">
                                        </div>
                                        <p v-else class="text-right text-bold mar-no" style="padding: 0 0 0 10px">
                                            @{{ promedioVariable(variable.detalles).toFixed(2) }}
                                        </p>
                                    </td>
                                </template>
                                <td style="padding-top: 1px; padding-bottom: 1px;white-space: nowrap;"
                                    class="bg-gray-dark pad-no">
                                    <p class="text-right text-bold  mar-no" style="padding: 0 0 0 10px">
                                        @{{ getPromedioFinal(nota).toFixed(2) }}
                                        | @{{ Math.round(getPromedioFinal(nota).toFixed(2)) }}</p>
                                </td>
                            </tr>
                        </template>
                        </tbody>
                    </table>
                </div>
                <button type="submit" id="submitButton" class="btn btn-primary btn-labeled fa fa-save"
                        @click.prevent="saveNotas()"
                        data-target="#app">Guardar
                </button>
            </form>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            /* display: none; <- Crashes Chrome on hover */
            -webkit-appearance: none;
            margin: 0; /* <-- Apparently some margin are still there even though it's hidden */
        }

        table {
            color: #131014 !important;
        }

        th {
            vertical-align: middle !important;
            text-align: center !important;
        }

        tr, td, th, table {
            border-color: #251f27 !important;
        }
    </style>
@endsection
@section('js')
    <script>

        new Vue({
            el: '#app',
            data: {
                variables: [],
                //  alumnos: [],
                notas: [],
                criterio: 'nombre_alumno'
            },
            created: function () {
                this.variables = JSON.parse($('#variables').val());
                //    this.alumnos = JSON.parse($('#alumnos').val());
                this.notas = JSON.parse($('#notas').val());

                $('#variables').remove();
                $('#notas').remove();
                $('#submitButton').niftyOverlay();
                $("#evaluacion_competencias_cursos_notas").addClass('active-sub active')


            },
            methods: {
                promedioVariable: function (variable) {
                    var peso = 0;
                    var valor = 0;
                    for (var i in variable) {
                        peso = parseFloat(variable[i].peso) + peso;
                        valor = valor + (variable[i].peso * variable[i].valor)
                    }
                    return valor / peso;
                },
                fechaPasada: function (variable) {
                    var current_date = new Date();
                    var date = Date.parse(variable.modificable_hasta);
                    //console.log(date < current_date || variable.modificable == 0);
                    return (date < current_date && variable.modificable == 0);

                },
                getPromedioFinal: function (nota) {
                    var variables = nota.variables;
                    for (var i in nota.variables) {
                        // console.log(promedioVariable(variables[i].detalles));
                        if (variables[i].tipo == 1) {
                        }
                        else {
                            variables[i].valor = this.promedioVariable(variables[i].detalles);
                        }
                    }
                    return this.promedioVariable(nota.variables);
                },
                setCriterioOrden: function (criterio) {
                    this.criterio = criterio;
                },
                submit: function () {
                    $('#submitButton').niftyOverlay('show');
                },
                reset: function () {
                    $('#submitButton').niftyOverlay('hide');
                },
                error: function () {
                    $('#submitButton').niftyOverlay('hide');
                },
                saveNotas: function () {
                    $('#submitButton').niftyOverlay('show');

                    this.$http.put($("#form_notas").attr('action'), this.$data)
                            .then(function () {
                                swal('Correcto', 'Notas guardadas', 'success');
                                $('#submitButton').niftyOverlay('hide');
                            })
                            .catch(function () {
                                $('#submitButton').niftyOverlay('hide');
                                swal('Error', 'No se pudo guardar', 'error')
                            });
                },
                revisarValor: function(detalle){
                    if(detalle.valor > 20 || detalle.valor < 0){
                        detalle.valor = '';
                    }
                }
            }
        });
    </script>
@endsection