@extends('layouts.calidad.app')
@section('title')
    <div class="col-xs-12 text-center">
        <q-toolbar-title>
            {{utf8_encode($proceso->nombre)}}: {{utf8_encode($indicador->nombre)}}
        </q-toolbar-title>
    </div>
@endsection
@section('content')
    <div class="row q-col-gutter-sm">
        <div class="col-4">
            <q-card square flat bordered class="relative-position">
                <q-card-section>
                    <div class="row q-col-gutter-sm">
                        <div class="col-12">
                            <div class="text-h6 text-weight-thin">Programa</div>
                        </div>
                        <div class="col-12">
                            <q-select label="Escuela" v-model="escuela_id"
                                      :options="escuelas" option-value="id" option-label="nombre" :options-dense="true"
                                      emit-value map-options outlined dense square>
                            </q-select>
                        </div>
                        <div class="col-12">
                            <div class="text-h6 text-weight-thin">Objetivo</div>
                        </div>
                        <div class="col-12">
                            @{{ indicador.objetivo }}
                        </div>
                        <div class="col-12">
                            <div class="row q-col-gutter-sm">
                                <div class="col-12">
                                    <div class="text-h6 text-weight-thin">Datos
                                        <q-btn flat icon="edit" color="primary" dense @click="editando = true"></q-btn>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="text-body2">Mínimo: @{{ indicador.minimo }}</div>
                                </div>
                                <div class="col-12">
                                    <div class="text-body2">Satisfactorio: @{{ indicador.satisfactorio }}</div>
                                </div>
                                <div class="col-12">
                                    <div class="text-body2">Sobresaliente: @{{ indicador.sobresaliente }}</div>
                                </div>
                                <div class="col-12">
                                    <div class="text-h6 text-weight-thin">Periodos</div>
                                </div>
                                <div class="col-12" v-if="indicador.periodos.length > 0">
                                    @{{ indicador.periodos[0].nombre }} --> @{{
                                    indicador.periodos[indicador.periodos.length-1].nombre }}
                                </div>
                            </div>
                        </div>
                    </div>
                </q-card-section>
                <q-separator></q-separator>
                <q-card-actions align="right">
                    <q-btn target="_blank" label="Descargar" icon="arrow_downward" type="a" :href="'/calidad/'+indicador.proceso_id+indicador.orden+'.xlsx'" color="primary" flat></q-btn>
                </q-card-actions>
                <q-inner-loading :showing="loading">
                    <q-spinner size="50px" color="primary"></q-spinner>
                </q-inner-loading>
            </q-card>
        </div>
        <div class="col-8">
            <div class="q-markup-table q-table--flat q-table--bordered q-table__container q-table--dense q-table--vertical-separator">
                <div class="q-table__top relative-position row items-center">
                    <div class="q-table__control">
                        <div class="q-table__title">
                            Programa de estudios: @{{ escuela.nombre }}
                        </div>
                    </div>
                </div>
                <div class="q-table__middle scroll">
                    <table class="q-table">
                        <thead>
                        <tr>
                            <th>Semestre</th>
                            <th>Alumnos</th>
                            <th>Rango</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="resultado in resultados">
                            <td>@{{ resultado.semestre_ingreso }}</td>
                            <td class="text-right">
                                @{{ resultado.alumnos }}
                            </td>
                            <td class="text-center">
                                <q-badge color="black" v-if="resultado.alumnos < indicador.minimo ">No aceptable
                                </q-badge>
                                <q-badge color="negative"
                                         v-else-if="resultado.alumnos >= indicador.minimo && resultado.alumnos < indicador.satisfactorio">
                                    Mínimo
                                </q-badge>
                                <q-badge color="warning"
                                         v-else-if="resultado.alumnos >= indicador.satisfactorio && resultado.alumnos < indicador.sobresaliente">
                                    Satisfactorio
                                </q-badge>
                                <q-badge color="positive" v-else-if="resultado.alumnos >= indicador.sobresaliente">
                                    Sobresaliente
                                </q-badge>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class="q-table__bottom relative-position row items-center">
                    <div class="q-table__control">
                        <div class="q-table__title">
                            @{{ indicador.numerador?indicador.numerador:'Ninguno' }} @{{ indicador.denominador?(' / ' +
                            indicador.denominador):'' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('calidad.indicadores._selector_cantidades')
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                indicador: {
                    minimo: 0,
                    satisfactorio: 0,
                    sobresaliente: 0,
                    minimo: 0,
                    periodos: [],
                    variables: []
                },
                resultados: [],
                escuela_id: 0,
                escuela: {},
                escuelas: [],
                valores: [],
                loading: false,
                editando: false
            },
            created: function () {
                this.obtenerEscuelas();
            },
            methods: {
                obtenerProcesos: function () {
                    this.loading = true;
                    this.$http.get('/api/calidad/proceso/{{$proceso->id}}/indicador/{{$indicador->id}}/admision/ingresantes', {
                        params: {
                            escuela_id: this.escuela_id
                        }
                    }).then(function (response) {
                        this.indicador = response.data.indicador;
                        this.resultados = response.data.resultados;
                        this.escuela = response.data.escuela;
                        this.loading = false;
                    }).catch(function (error) {
                        console.log(error);
                        this.loading = false;
                    });
                },
                random: function (min, max) {
                    return Math.floor(Math.random() * (max - min)) + min;
                },
                calcular: function (periodo) {
                    let numeradores = this.indicador.variables.filter(function (v) {
                        return v.numerador;
                    });
                    let denominadores = this.indicador.variables.filter(function (v) {
                        return !v.numerador;
                    });

                    let valor_numerador = 0;
                    for (let i in numeradores) {
                        valor_numerador = valor_numerador + this.valores[periodo.id + '-' + numeradores[i].id];
                    }
                    let valor_denominador = 0;
                    for (let i in denominadores) {
                        valor_denominador = valor_denominador + this.valores[periodo.id + '-' + denominadores[i].id];
                    }

                    let resultado = valor_numerador / (valor_denominador === 0 ? 1 : valor_denominador);
                    return Math.round(resultado * 100) / 100;
                },
                guardar: function () {
                }
            },
            watch: {
                escuela_id: function (e) {
                    if (e === 0) {
                        return;
                    }
                    this.obtenerProcesos();
                }
            }
        });
    </script>
@endsection