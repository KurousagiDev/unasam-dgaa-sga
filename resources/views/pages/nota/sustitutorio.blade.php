@extends('layout.principal')
@section('pagetitle', encode($datoscurso->Nombre) . ' - Sustitorio y Aplazados')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Ingreso de notas</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="row" id="app">
        <form action="{{route('sustitorio.update', $curso)}}" method="POST" v-ajax
              id="form_susti">
            {{method_field('PATCH')}}
            <div class="col-md-10">
                <div class="panel panel-bordered-primary" id="panel_datos">
                    <div class="panel-heading">
                        <div class="panel-control">
                        </div>
                        <h3 class="panel-title">
                            Curso: {{$datoscurso->Nombre}}
                            <small>Escuela: {{$datoscurso->escuela->nombre}}</small>
                        </h3>
                        <input type="hidden" id="curso" value="{{$curso}}">
                        <input type="hidden" id="alumnos" value="{{$alumnos}}">
                        <input type="hidden" id="formulas" value="{{$formulas}}">
                        {{-- <input type="hidden" id="variables" value="{{$variables}}">
                         <input type="hidden" id="notas" value="{{$notas}}">--}}
                    </div>
                    <div class="panel-body" style="font-size: 11px">
                        <div class="alert alert-info">
                            <i class="fa fa-warning fa-2x">
                            </i>
                            <strong>Atención:</strong>
                            No olvide seleccionar el examen (Examen Parcial o Examen Final) que va a reemplazar en
                            el sustitorio. De no hacerse la selección, se seleccionará el primer examen tomado
                            automáticamente.
                        </div>
                        {{--}}  <h3 class="text-danger">Atención: Se está en proceso de impresión de Actas. El cambio realizado en este
                              periodo no será reflejado oficialmente hasta que el docente se apersone a la Oficina General de
                              Estudios.</h3> --}}
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table table-bordered table-condensed table-hover">
                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Código</th>
                                        <th>Alumno</th>
                                        <th>P. Parcial</th>
                                        <th width="6%">Susti.</th>
                                        <th style="white-space: nowrap">Nota | Peso | Variable</th>
                                        <th>P. Sustituido</th>
                                        <th width="6%">Apla.</th>
                                        <th>Nota Final</th>
                                        <th>Estado</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(index, alumno) in alumnos">
                                        <td>@{{ index+1 }}</td>
                                        <td>@{{ alumno.alumno }}</td>
                                        <td style="white-space: nowrap">@{{ alumno.NombreCompleto }}</td>
                                        <td class="text-right">@{{* alumno.promedio_final = Math.round(getPromedioFinal(alumno.notas).toFixed(2)) }}</td>
                                        <td class="pad-no">
                                            <div class="form-group mar-no">
                                                <input type="number" class="mar-no text-right form-control" v-model="alumno.sustitutorio"
                                                       placeholder="Sus." style="width: 100%; height: 100%"
                                                       :disabled="alumno.inhabilitado"
                                                       :value="alumno.sustitutorio>20 || alumno.sustitutorio < 0?'--':alumno.sustitutorio">
                                            </div>
                                        </td>
                                        <td class="pad-no">
                                            <select v-model="alumno.nota_id" v-on:change="recoverPromedio(alumno)"
                                                    class="mar-no form-control"
                                                    style="width: 100%; height: 100%">
                                                <option :value="sustituible.id" v-for="sustituible in alumno.sustituibles" 
                                                :disabled="alumno.inhabilitado"

                                                        :selected="menorSustituible(sustituible, alumno.sustituibles)">
                                                    @{{ sustituible.valor }} | @{{  sustituible.peso}}
                                                    | @{{ sustituible.descripcion }}
                                                </option>
                                            </select>
                                        </td>
                                        <td class="text-right">
                                            @{{ alumno.promedio_sustituido = Math.round(getPromedioFinalReemplazo(alumno, alumno.sustitutorio, alumno.nota_id)) }}
                                        </td>
                                        <td class="pad-no">
                                            <input type="number" class="mar-no text-right form-control" v-model="alumno.aplazado"
                                                   placeholder="Apl." style="width: 100%; height: 100%" lazy
                                                   :disabled="alumno.promedio_sustituido<8 || alumno.inhabilitado"
                                                   :value="alumno.aplazado>20 || alumno.aplazado < 0?'--':alumno.aplazado"></td>
                                        <td class="pad-no">
                                            <p style="display: none">@{{ alumno.promedio_original_final = calculaFinal(alumno) }}</p>
                                            <input type="number" v-model="alumno.promedio_calculado_final" min="0" max="20"
                                                   class="mar-no text-right form-control" readonly style="width: 100%; height: 100%"
                                                   :value="calculaFinal(alumno)">
                                        </td>
                                        <td class="pad-no text-center">
                            <span v-if="parseInt(alumno.promedio_calculado_final) >= 11" class="label label-success"
                                  style="display: block;">Aprobado</span>
                                            <span v-else class="label label-danger" style="display: block;">Desaprobado</span>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="panel panel-bordered-primary" id="app">
                    <div class="panel-body" style="font-size: 11px">
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <h3>
                                </h3>
                                <button type="submit" id="submitButton" data-target="#panel_datos" @click.prevent
                                        class="btn btn-primary btn-labeled btn-sm fa fa-save btn-block"
                                        v-on:click.prevent="guardarSustitutorios()">
                                    Guardar notas
                                </button>
                            </div>
                        </div>

                        <hr>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <a href="/nota/{{$curso->CursoProgramado}}" type="submit"
                                   class="btn btn-success btn-labeled btn-sm fa fa-search btn-block">
                                    Ver preacta
                                </a>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <a class="btn btn-danger btn-xs btn-block"
                                   href="{{route('variables.index', ['curso' => $curso->CursoProgramado])}}">Seleccionar
                                    criterios <br> sustituibles</a>
                            </div>
                        </div>
                        {{--}}
                        <div class="col-md-12">
                            <h5>Validar y <b>finalizar</b> preacta</h5>
                            <button type="submit" id="submitButton"
                                    class="btn btn-purple btn-labeled btn-sm fa fa-check pull-right"
                                    data-target="#panel_datos" v-on:click.prevent="finalizarActa()">
                                Validar preacta
                            </button>
                        </div>--}}
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }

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
    <script src="{{asset('js/plugins/bootbox.js')}}"></script>
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script>


        new Vue({
            el: '#app',
            data: {
                curso: {},
                alumnos: [],
                formulas: [],
                variable: {},
                notas: {}

                //  variables: [],
                //   notas: []
            },
            ready: function () {
                this.curso = JSON.parse($('#curso').val());
                this.alumnos = JSON.parse($('#alumnos').val());
                this.formulas = JSON.parse($('#formulas').val());
                // this.variables = JSON.parse($('#variables').val());
                //  this.notas = JSON.parse($('#notas').val());


                for (formula in this.formulas) {
                    for (alumno in this.alumnos) {
                        if (!this.alumnos[alumno].variable) {
                            this.alumnos[alumno].variable = this.formulas[formula].id;
                        }
                    }
                    break;
                }

                $('#curso').remove();
                $('#alumnos').remove();
                $('#formulas').remove();
                //  $('#variables').remove();
                //  $('#notas').remove();

                $('#submitButton').niftyOverlay();
            },
            created: function () {
            },
            methods: {
                guardarSustitutorios: function () {
                    this.submit();
                    this.$http.put($("#form_susti").attr('action'), this.$data)
                        .then(function () {
                            swal('Correcto', 'Sustitutorios y aplazados guardados', 'success');
                            $('#submitButton').niftyOverlay('hide');
                        })
                        .catch(function () {
                            $('#submitButton').niftyOverlay('hide');
                            swal('Error', 'No se pudo guardar', 'error')
                        });
                },
                updateVariables: function (variable) {
                    for (alumno in this.alumnos) {
                        this.alumnos[alumno].variable = variable;
                    }
                },
                menorSustituible: function (sustitutorio, sustituibles) {
                    //var menor = _.minBy(sustituibles, 'valor');

                    //  return sustitutorio == menor;
                },
                submit: function () {
                    console.log('asdas');
                    $('#submitButton').niftyOverlay('show');
                },
                reset: function () {
                    location.reload;
                    $('#submitButton').niftyOverlay('hide');
                },
                error: function () {
                    $('#submitButton').niftyOverlay('hide');
                },
                promedioVariable: function (variable) {
                    var peso = 0;
                    var valor = 0;
                    for (var i in variable) {
                        if (variable[i].valor < 21 && variable[i].valor >= 0) {
                            peso = parseFloat(variable[i].peso) + peso;
                            valor = valor + (variable[i].peso * variable[i].valor)
                        }
                    }
                    return valor / peso;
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
                getPromedioFinalReemplazo: function (alumno, sustitutorio, nota_id) {
                    for (var i in alumno.notas_sustituir.variables) {
                        var variables = alumno.notas_sustituir.variables;
                        if (variables[i].tipo == 1) {
                        }
                        else {
                            var suma_pesos = 0;
                            var suma_nota = 0;
                            for (var j in variables[i].detalles) {
                                if (nota_id == variables[i].detalles[j].nota_id) {
                                    suma_pesos = suma_pesos + parseFloat(variables[i].detalles[j].peso);
                                    suma_nota = suma_nota + parseFloat(variables[i].detalles[j].peso) * parseFloat(alumno.sustitutorio);
                                }
                                else {
                                    suma_pesos = suma_pesos + parseFloat(variables[i].detalles[j].peso);
                                    suma_nota = suma_nota + parseFloat(variables[i].detalles[j].peso) * parseFloat(variables[i].detalles[j].valor);
                                }
                            }
                            alumno.notas_sustituir.variables[i].valor = suma_nota / suma_pesos;
                        }
                    }

                    var suma_pesos = 0;
                    var suma_nota = 0;
                    for (var i in alumno.notas_sustituir.variables) {
                        var variables = alumno.notas_sustituir.variables;
                        if (nota_id == variables[i].nota_id) {
                            suma_pesos = suma_pesos + parseFloat(variables[i].peso);
                            suma_nota = suma_nota + parseFloat(variables[i].peso) * parseFloat(alumno.sustitutorio);
                        }
                        else {
                            suma_pesos = suma_pesos + parseFloat(variables[i].peso);
                            suma_nota = suma_nota + parseFloat(variables[i].peso) * parseFloat(variables[i].valor);
                        }
                    }
                    var promedio = suma_nota / suma_pesos;
                    return promedio;
                },
                calculaFinal: function (alumno) {
                    var sustituido = Math.round(this.getPromedioFinalReemplazo(alumno, alumno.sustitutorio, alumno.nota_id));
                    if (alumno.aplazado <= 20 && alumno.aplazado != "") {
                        return alumno.aplazado;
                    }
                    if (parseInt(sustituido)) {
                        return sustituido;
                    }
                    return alumno.promedio_final;
                },
                recoverPromedio: function (alumno) {
                    this.calculaFinal(alumno);
                },
                finalizarActa: function () {
                    var self = this;
                    this.submit();
                    this.$http.put($("#form_susti").attr('action'), this.$data)
                        .then(function () {
                            $('#submitButton').niftyOverlay('hide');
                            bootbox.confirm("¿Está seguro de que desea validar esta preacta? Esto autoriza a la " +
                                "Unidad de Registros y Certificaciones Académicas a Imprimir las actas finales del curso. " +
                                "Las notas ingresad as no podrán ser modificadas.", function (result) {
                                if (result) {
                                    self.submit();
                                    self.$http.patch('/actas/' + self.curso.CursoProgramado, self.$data).then(function (response) {
                                        self.notify('success', 'Notas guardadas');
                                        window.location = "/";
                                        $('#submitButton').niftyOverlay('hide');
                                    }).catch(function () {
                                        self.notify('danger', 'Error', '');
                                        $('#submitButton').niftyOverlay('hide');
                                    });
                                }
                                else {
                                    $('#submitButton').niftyOverlay('hide');
                                    self.notify('warning', 'No guardado', 'Cancelado');
                                }
                            });
                        })
                        .catch(function () {
                            $('#submitButton').niftyOverlay('hide');
                            self.notify('danger', 'No se pudieron guardar los sustitorios');
                        });
                }
            }
        });
    </script>
@endsection