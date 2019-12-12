@extends('layouts.calidad.app')
@section('title')
    <div class="col-xs-12 text-center">
        <q-toolbar-title>
            PROCESOS DEL SISTEMA DE GESTION DE LA CALIDAD
        </q-toolbar-title>
    </div>
@endsection
@section('content')
    <div class="row q-col-gutter-sm">
       <div class="col-4" v-for="proceso in procesos">
           <q-card square :class="'text-white bg-'+proceso.color">
               <q-card-section>
                   <div class="text-h5">@{{ proceso.nombre }}</div>
               </q-card-section>
               <q-separator inset></q-separator>
               <q-card-section>
                  <div class="row q-col-gutter-sm">
                      <div class="col-12">
                          <div class="text-body1"><b>Indicadores: </b>@{{ proceso.indicadores_count }}</div>
                      </div>
                  </div>
               </q-card-section>
               <q-card-actions align="right">
                   <q-btn flat label="Ver indicadores" type="a" :href="'/calidad/proceso/'+proceso.id+'/indicador'"></q-btn>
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