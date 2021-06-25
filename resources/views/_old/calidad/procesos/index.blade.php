@extends('layouts.calidad.app')
@section('title')
    <div class="col-xs-12 text-center">
        <q-toolbar-title>
            PROCESOS DEL SISTEMA DE GESTION DE LA CALIDAD
        </q-toolbar-title>
    </div>
@endsection
@section('content')
    <div class="row q-col-gutter-sm justify-center">
        <div class="col-8">
            <q-card>
                <q-card-section>
                    <div class="row">
                        <div class="col-12">
                            <div class="q-markup-table q-table--flat q-table--bordered q-table__container q-table--dense q-table--horizontal-separator">
                                <table class="q-table">
                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nombre</th>
                                        <th>Indicadores</th>
                                        <th>Acciones</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(proceso, index) in procesos">
                                        <td>@{{ index + 1 }}</td>
                                        <td>@{{ proceso.nombre }}</td>
                                        <td class="text-center">@{{ proceso.indicadores_count }}</td>
                                        <td class="text-center">
                                            <q-btn flat label="Ver indicadores" type="a" color="primary"
                                                   :href="'/calidad/proceso/'+proceso.proceso_id+'/indicador'"></q-btn>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </q-card-section>
            </q-card>

        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                procesos: []
            },
            created: function(){
                this.obtenerProcesos();
            },
            methods: {
                obtenerProcesos: function(){
                    this.$http.get('/api/calidad/proceso').then(function (response) {
                        this.procesos = response.data.procesos;
                    }).catch(function () {
                        swal('Error', 'No se pudo cargar', 'error');
                    });
                }
            }
        });
    </script>
@endsection