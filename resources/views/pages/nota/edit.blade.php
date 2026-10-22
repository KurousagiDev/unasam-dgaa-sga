@extends('layout.principal')
@section('pagetitle', $curso->datoscurso->Nombre . ' - Ingreso de notas')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Ingreso de notas</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <div class="panel-control">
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
            </div>
            <h3 class="panel-title">
                {{$curso->datoscurso->Nombre}}
            </h3>

        </div>
        <div class="panel-body">
            <form action="{{route('nota.update', $curso)}}" method="POST" id="form_notas">
                {{method_field('PUT')}}
                <input type="hidden" id="variables" value="{{$variables}}">

                <input type="hidden" id="notas" value="{{$notas}}">

                <div class="table table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                        <tr class="text-bold">
                            <th width="100px">Código</th>
                            <th width="300px">Alumno</th>
                            <template v-for="variable in variables">
                                <th v-for="detalle in variable.detalles" width="65px">
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br>
                                    @{{detalle.variable}}
                                    <a href="#" class="add-tooltip fa fa-question-circle fa-lg unselectable"
                                       data-html="true"
                                       data-title="<h4>@{{ detalle.descripcion }}</h4><p style='width:150px'>Modificable hasta:
                                   <br> @{{ detalle.modificable_hasta }}
                                       @{{ fechaPasada(detalle.modificable_hasta)?' <br> Si desea modificar estas notas, solicite autorización de su director de escuela.':'' }}
                                               </p>"
                                       data-original-title="" title=""></a>
                                </th>
                                <th>@{{variable.descripcion}}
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
                            <th>P.Final</th>
                        </tr>
                        </thead>
                        <tbody>
                        <template v-for="nota in notas">
                            <tr :class="{'success': getPromedioFinal(nota)>=10.5}">
                                <td style="font-size: 10px; padding-top: 4px; padding-bottom: 4px">@{{ nota.alumno }}</td>
                                <td style="font-size: 10px; padding-top: 4px; padding-bottom: 4px">@{{ nota.nombre_alumno }}</td>
                                <template v-for="variable in nota.variables">
                                    <td style="padding-top: 3px; padding-bottom: 3px; width: 101px"
                                        v-for="detalle in variable.detalles">
                                        <div class="form-group mar-no" v-if="detalle.tipo == 1">
                                            <input type="number" class="form-control pad-no" v-model="detalle.valor"
                                                   :value="detalle.valor >= 21?'border: solid':detalle.valor"
                                                   :disabled="fechaPasada(detalle)"
                                                   style="padding-top: 2px; padding-bottom: 2px; margin-bottom: 2px; margin-top: 2px"
                                                   :placeholder="detalle.variable" min="0" step="0.01" max="20">
                                        </div>
                                    </td>
                                    <td style="padding-top: 3px; padding-bottom: 3px" class="bg-gray">
                                        <div class="form-group mar-no" v-if="variable.tipo == 1">
                                            <input type="number" class="form-control pad-no" v-model="variable.valor"
                                                   :value="variable.valor >= 21?'No ingresado':variable.valor"
                                                   :disabled="fechaPasada(variable)"
                                                   style="padding-top: 2px; padding-bottom: 2px; margin-bottom: 2px; margin-top: 2px"
                                                   width="65px"
                                                   :placeholder="variable.variable" min="0" max="20" step="0.01">
                                        </div>
                                        <p v-else class="text-right text-bold">
                                            @{{ promedioVariable(variable.detalles).toFixed(2) }}
                                        </p>
                                    </td>
                                </template>
                                <td style="padding-top: 1px; padding-bottom: 1px" class="bg-gray-dark">
                                    <p class="text-right text-bold  mar-no"> @{{ getPromedioFinal(nota).toFixed(2) }}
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
            ready: function () {
                this.variables = JSON.parse($('#variables').val());
                //    this.alumnos = JSON.parse($('#alumnos').val());
                this.notas = JSON.parse($('#notas').val());

                $('#variables').remove();
                $('#notas').remove();
                $('#submitButton').niftyOverlay();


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
                    // Inclusivo: el día de modificable_hasta aún permite editar.
                    var raw = variable.modificable_hasta;
                    if (!raw) {
                        return false;
                    }
                    var parsed = (typeof raw === 'object' && raw.date) ? Date.parse(raw.date) : Date.parse(raw);
                    if (isNaN(parsed)) {
                        return false;
                    }
                    var limite = new Date(parsed);
                    var diaLimite = new Date(limite.getFullYear(), limite.getMonth(), limite.getDate());
                    var hoy = new Date();
                    hoy = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate());
                    return diaLimite < hoy && variable.modificable == 0;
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
                    this.$http.put($("#form_notas").attr('action'), this.$data)
                            .then(function () {
                                swal('Correcto', 'Notas guardadas', 'success');
                                $('#submitButton').niftyOverlay('hide');
                            })
                            .catch(function () {
                                $('#submitButton').niftyOverlay('hide');
                                swal('Error', 'No se pudo guardar', 'error')
                            });
                }
            }

        });
    </script>
@endsection