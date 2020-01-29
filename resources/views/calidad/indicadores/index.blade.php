@extends('layouts.calidad.app')
@section('title')
    <div class="col-8">
        <q-toolbar-title>
            {{utf8_encode($proceso->nombre)}}
        </q-toolbar-title>
    </div>
    <div class="col-4 text-right">
        <q-btn target="_blank" label="Consolidado" icon="view_carousel" type="a" href="/calidad/Proceso{{$proceso->id}}.xlsx" color="primary" flat></q-btn>
    </div>
@endsection
@section('content')
    <div class="row q-col-gutter-sm">
        <div class="col-6" v-for="indicador in proceso.indicadores">
            <q-card square>
                <q-card-section>
                    <div class="text-body2">@{{ indicador.nombre }}</div>
                </q-card-section>
                <q-separator inset></q-separator>
                <q-card-section>
                    <div class="row q-col-gutter-sm">
                        <div class="col-12">
                            <div class="text-body1"><b>Calculable automáticamente: </b>
                                <q-badge v-if="indicador.calculable">Sí</q-badge>
                                <q-badge v-else color="red">No</q-badge>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row q-col-gutter-sm">
                                <div class="col-12">
                                    <div class="text-h6 text-weight-thin">Datos</div>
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
                        <div class="col-6">
                            <div class="row q-col-gutter-sm">
                                <div class="col-12">
                                    <div class="text-h6 text-weight-thin">Fórmula</div>
                                </div>
                                <div class="col-12" v-if="indicador.variables.length > 0">
                                    <div class="text-weight-light">Numerador:</div> @{{ indicador.numerador?indicador.numerador:'Ninguno' }}
                                </div>
                                <div class="col-12" v-if="indicador.variables.length > 0">
                                    <div class="text-weight-light">Denominador:</div>  @{{ indicador.denominador?indicador.denominador:'Ninguno' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </q-card-section>
                <q-card-actions align="around">
                    <!--q-btn flat label="Ver reporte" type="a" icon="table"
                           :href="'/calidad/proceso/'+proceso.id+'/indicador/'+indicador.id"></q-btn-->

                    <!--q-btn target="_blank" label="Descargar" icon="arrow_downward" type="a"
                           :href="'/calidad/'+indicador.proceso_id+indicador.orden+'.xlsx'" color="primary" flat></q-btn-->
                    <q-btn flat label="Ingreso de datos" :color="proceso.color" type="a" icon="edit"
                           :href="'/calidad/proceso/'+proceso.id+'/indicador/'+indicador.id+'/edit'"></q-btn>

                </q-card-actions>

            </q-card>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                proceso: {
                    indicadores: []
                }
            },
            created: function () {
                this.obtenerProcesos();
            },
            methods: {
                obtenerProcesos: function () {
                    this.$http.get('/api/calidad/proceso/' + '{{$proceso->id}}' + '/indicador').then(function (response) {
                        this.proceso = response.data.proceso;
                    }).catch(function () {
                        swal('Error', 'No se pudo cargar', 'error');
                    });
                }
            }
        });
    </script>
@endsection