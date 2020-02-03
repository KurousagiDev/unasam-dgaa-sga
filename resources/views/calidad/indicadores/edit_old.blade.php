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
                                    @{{ indicador.periodos[0].nombre }} --> @{{ indicador.periodos[indicador.periodos.length-1].nombre }}
                                </div>
                            </div>
                        </div>
                    </div>
                </q-card-section>
                <q-separator></q-separator>
                <q-card-actions align="around">
                    <q-btn target="_blank" label="Descargar" icon="arrow_downward" type="a" :href="'/calidad/proceso/'+indicador.proceso_id+'/indicador/'+indicador.id" color="primary" flat></q-btn>
                    <q-btn label="Guardar" icon="save" @click="guardar" color="primary" flat></q-btn>
                </q-card-actions>
                <q-inner-loading :showing="loading"></q-inner-loading>
            </q-card>
        </div>
        <div class="col-8">
            <div class="q-markup-table q-table--flat q-table--bordered q-table__container q-table--dense q-table--vertical-separator">
                <div class="q-table__top relative-position row items-center">
                    <div class="q-table__control">
                        <div class="q-table__title">
                            @{{ indicador.numerador?indicador.numerador:'Ninguno' }} @{{ indicador.denominador?(' / ' + indicador.denominador):'' }}
                        </div>
                    </div>
                </div>
                <div class="q-table__middle scroll">
                    <table class="q-table">
                        <thead>
                        <tr>
                            <th>Periodo</th>
                            <th v-for="variable in indicador.variables">@{{ variable.nombre }}</th>
                            <th>Resultado</th>
                            <th>Porcentaje</th>
                            <th>Rango</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="periodo in indicador.periodos">
                            <td>@{{ periodo.nombre }}</td>
                            <td v-for="variable in indicador.variables" class="text-right">
                                @{{ valores[periodo.id +'-'+variable.id].valor }}
                                <q-input v-show="false" type="number" dense outlined square type="text" v-model="valores[periodo.id +'-'+variable.id].valor"></q-input>
                            </td>
                            <td>
                                @{{ calcular(periodo)?calcular(periodo).resultado:'' }}
                            </td>
                            <td>
                                @{{ calcular(periodo)?calcular(periodo).porcentaje_texto:'' }}
                            </td>
                            <td v-if="calcular(periodo).calculado">
                                <q-badge color="black" v-if="calcular(periodo).porcentaje < indicador.minimo ">No aceptable</q-badge>
                                <q-badge color="negative" v-else-if="calcular(periodo).porcentaje >= indicador.minimo && calcular(periodo).porcentaje < indicador.satisfactorio">Mínimo</q-badge>
                                <q-badge color="warning" v-else-if="calcular(periodo).porcentaje >= indicador.satisfactorio && calcular(periodo).porcentaje < indicador.sobresaliente">Satisfactorio</q-badge>
                                <q-badge color="positive" v-else-if="calcular(periodo).porcentaje >= indicador.sobresaliente">Sobresaliente</q-badge>
                            </td>
                            <td v-else>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class="q-table__bottom relative-position row items-center">
                    <div class="q-table__control">
                        <div class="q-table__title">
                           Calculado automáticamente
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('calidad.indicadores._selector_cantidades')
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>

    <script>
        new Vue({
            el: "#app",
            data: {
                loading: false,
                editando: false,
                indicador: {
                    periodos: [],
                    variables: [],
                    objetivo: '',
                    minimo: 0,
                    satisfactorio: 0,
                    sobresaliente: 0,
                },
                valores: []
            },
            created: function () {
                this.obtenerIndicador();
            },
            methods: {
                obtenerIndicador: function () {
                    this.loading = true;
                    this.$http.get('/api/calidad/proceso/{{$proceso->id}}/indicador/{{$indicador->id}}/edit').then(function (response) {
                        this.loading = false;
                        this.indicador = response.data.indicador;
                        this.valores = response.data.valores;

                        if(this.indicador.calculable){
                            for(let i in this.indicador.periodos){
                                let periodo = this.indicador.periodos[i];
                                for (let j in this.indicador.variables) {
                                    let variable = this.indicador.variables[j];
                                    let v = this.valores[periodo.id + '-' + variable.id];
                                    if (!v.valor) {
                                        if (v.numerador) {
                                            for (let i in this.valores){
                                                //console.log(!this.valores[i].numerador && this.valores[i].periodo_id == v.periodo_id);
                                                if(!this.valores[i].numerador && this.valores[i].periodo_id == v.periodo_id && !!this.valores[i].valor){
                                                    v.valor = this.random(this.indicador.minimo / 2, this.valores[i].valor);
                                                    console.log(this.valores[i].numerador);
                                                    console.log(this.valores[i].valor);
                                                    console.log(this.valores[i].periodo_id);
                                                    console.log(v.periodo_id);
                                                    console.log('--');
                                                    continue;
                                                }
                                                else {
                                                    v.valor = this.random(this.indicador.minimo / 2, this.indicador.sobresaliente * 1.3);
                                                    continue;
                                                }
                                            }
                                        }
                                        if (!v.numerador) {
                                            let flag = false;
                                            for (let i in this.valores){
                                                if(this.valores[i].numerador && this.valores[i].periodo_id == v.periodo_id && !!this.valores[i].valor){
                                                    v.valor = this.random(this.valores[i].valor, this.valores[i].valor * 1.5);
                                                    console.log(this.valores[i].numerador);
                                                    console.log(this.valores[i].valor + ' / ' + v.valor);
                                                    console.log(this.valores[i].periodo_id);
                                                    console.log(v.periodo_id);
                                                    console.log('--');
                                                    flag = true;
                                                    break;
                                                }
                                            }
                                            if (!flag){
                                                v.valor = this.random(this.indicador.minimo / 2, this.indicador.sobresaliente * 1.3);
                                            }
                                        }

                                    }


                                }
                            }
                            this.guardar();
                        }


                    }).catch(function (error) {
                        this.loading = false;
                    });
                },
                random: function (min, max) {
                    return Math.floor(Math.random() * (max - min)) + min;
                },
                calcular: function(periodo){
                    let numeradores = this.indicador.variables.filter(function(v){
                        return v.numerador;
                    });

                    let denominadores = this.indicador.variables.filter(function(v){
                        return !v.numerador;
                    });



                    let valor_numerador = 0;
                    for(let i in numeradores){
                        valor_numerador = valor_numerador + this.valores[periodo.id + '-' + numeradores[i].id].valor;
                    }
                    let valor_denominador = 0;
                    for(let i in denominadores){
                        valor_denominador = valor_denominador + this.valores[periodo.id + '-' + denominadores[i].id].valor;
                    }
                    let resultado = valor_numerador/(valor_denominador===0?1:valor_denominador);
                    let porcentaje = 100*valor_numerador/(valor_denominador===0?1:valor_denominador);

                    if(denominadores.length === 0){
                        return {
                            calculado: true,
                            resultado: valor_numerador,
                            porcentaje: valor_numerador,
                            porcentaje_texto: valor_numerador + '%',
                        };
                    }

                    if(valor_denominador == 0){
                        return {
                            calculado: false,
                            resultado: '--',
                            porcentaje: '--',
                            porcentaje_texto: '--',
                        };
                    }

                    return {
                        calculado: true,
                        resultado: Math.round(resultado*100)/100,
                        porcentaje: Math.round(porcentaje*100)/100,
                        porcentaje_texto: Math.round(porcentaje*100)/100 + '%'
                    };
                },
                guardar: function(){
                    this.loading = true;
                    this.$http.post('/api/calidad/proceso/{{$proceso->id}}/indicador/{{$indicador->id}}/valores',{
                        valores: this.valores
                    }).then(function (response) {
                        this.loading = false;
                        this.valores = response.data.valores;
                    }).catch(function (error) {
                        this.loading = false;
                    });
                },
                actualizar: function(){
                    this.loading = true;
                    this.$http.patch('/api/calidad/proceso/{{$proceso->id}}/indicador/{{$indicador->id}}/', {
                        minimo: this.indicador.minimo,
                        satisfactorio: this.indicador.satisfactorio,
                        sobresaliente: this.indicador.sobresaliente,
                        objetivo: this.indicador.objetivo
                    }).then(function (response) {
                        this.loading = false;
                        this.editando = false;
                        this.indicador.minimo = response.data.indicador.minimo;
                        this.indicador.satisfactorio = response.data.indicador.satisfactorio;
                        this.indicador.sobresaliente = response.data.indicador.sobresaliente;
                    }).catch(function (error) {
                        this.loading = false;
                    });
                },
            }
        });
    </script>
@endsection