@extends('certificados::layouts.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Impresión de actas
        </q-toolbar-title>
    </div>
    <q-space></q-space>
@endsection
@section('content')
    <q-card>
        <q-card-section>
            <div class="row q-col-gutter-md">
                <div class="col-12 col-sm-6 col-md-4">
                    <q-select label="Escuela" v-model="escuela" square dense outlined :options="escuelas" map-options emit-value></q-select>
                </div>
                <div class="col-12 col-sm-6 col-md-2">
                    <q-select label="Semestre" v-model="semestre" square dense outlined :options="semestres" map-options emit-value></q-select>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <q-checkbox name="solo_validados" v-model="solo_validados" label="Solo imprimir validados"></q-checkbox>
                </div>
                <div class="col-12 col-sm-6 col-md-3 text-right">
                  <q-btn target="_blank" :href="'/certificaciones/escuelas/' + escuela + '/actas/imprimir?semestre=' + semestre + '&solo_validados='+(solo_validados?1:0)" label="Imprimir" icon="print" color="primary"></q-btn>
                </div>
            </div>
        </q-card-section>
        <q-card-section>
            
            <div class="col-12">
                <q-btn target="_blank" :href="'/certificaciones/escuelas/' + escuela + '/actas/maestro?semestre=' + semestre" flat label="Listado maestro" icon="list" color="primary"></q-btn>
              </div>

            <q-table title="Resultados" square dense flat bordered :data="cursos" :columns="columns" separator="vertical"
                     :pagination="{ rowsPerPage: 15 }" :filter="filtro" :loading="loading">
                <template v-slot:top-right>
                    <q-input borderless dense debounce="300" v-model="filtro" placeholder="Buscar">
                        <template v-slot:append>
                            <q-icon name="search" />
                        </template>
                    </q-input>
                </template>
                <template v-slot:body="props">
                    <q-tr :props="props">
                        <q-td key="codigo" :props="props"> @{{ props.row.curso.codigo }} </q-td>
                        <q-td key="nombre" :props="props" class="text-center"> @{{ props.row.curso.nombre }} </q-td>
                        <q-td key="curricula" :props="props" class="text-center"> @{{ props.row.curricula }} </q-td>
                        <q-td key="seccion" :props="props" class="text-center"> @{{ props.row.seccion }} </q-td>
                        <q-td key="alumnos" :props="props" class="text-right"> @{{ props.row.alumnos_count }} </q-td>
                        <q-td key="validado" :props="props" class="text-center">
                            <q-badge v-if="props.row.validado" color="green" label="Validado"></q-badge>
                            <q-badge v-if="!props.row.validado" color="red" label="No validado"></q-badge>
                        </q-td>
                        <q-td key="acciones" :props="props">
                            <q-btn flat label="Ver" icon="print" color="primary" type="a" target="_blank"
                                   :href="'/certificaciones/escuelas/actas/' + props.row.curso_programado_id"></q-btn>
                        </q-td>
                    </q-tr>
                </template>
            </q-table>
        </q-card-section>
    </q-card>
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                filtro: '',
                escuelas: [],
                semestres: [],
                semestre: '',
                escuela: '',
                cursos: [],
                solo_validados: false,
                columns: [{
                    name: 'codigo',
                    label: 'Código',
                    field: row => row.curso.codigo,
                    align: 'center',
                    sortable: true
                }, {
                    name: 'nombre',
                    label: 'Nombre',
                    field: row => row.curso.nombre,
                    align: 'left',
                    sortable: true
                }, {
                    name: 'curricula',
                    label: 'Currícula',
                    field: row => row.curricula,
                    align: 'center',
                    sortable: true
                }, {
                    name: 'seccion',
                    label: 'Sección',
                    field: row => row.seccion,
                    align: 'center',
                    sortable: true
                }, {
                    name: 'alumnos',
                    label: 'Alumnos',
                    field: row => row.alumnos_count,
                    align: 'right',
                    sortable: true
                }, {
                    name: 'validado',
                    label: 'Validado',
                    field: row => row.validado,
                    align: 'center',
                    sortable: true
                },{
                    name: 'acciones',
                    label: 'Acción',
                    field: row => row.validado,
                    align: 'center'
                }, ]
            },
            created: function() {
                this.obtenerDatos();
            },
            methods: {
                obtenerEscuelas: function() {
                    this.loading = true;
                    this.$http.get('/certificaciones/escuelas/actas/escuelas', {
                        params: {
                            semestre: this.semestre
                        }
                    }).then(function(response) {
                        this.escuelas = response.data.escuelas;
                        this.escuela = response.data.escuela;
                        this.loading = false;
                    }).catch(function() {
                        this.loading = false;
                    });
                },
                obtenerDatos: function() {
                    this.loading = true;
                    this.$http.get('/certificaciones/escuelas/actas/datos',{
                        params: {
                            semestre: this.semestre,
                            escuela: this.escuela
                        }
                    }).then(function(response) {
                        this.escuelas = response.data.escuelas;
                        this.escuela = response.data.escuela;
                        this.semestres = response.data.semestres;
                        this.semestre = response.data.semestre;
                        this.loading = false;
                    }).catch(function() {
                        this.loading = false;
                    });
                },
                obtenerActas: function() {
                    this.loading = true;
                    this.$http.get('/certificaciones/escuelas/' + this.escuela + '/actas/cursos?semestre='+this.semestre).then(function(response) {
                        this.cursos = response.data.cursos;
                        this.loading = false;
                    }).catch(function() {
                        this.loading = false;
                    });
                }
            },
            watch: {
                escuela: function() {
                    this.obtenerActas();
                },
                semestre: function() {
                    this.obtenerEscuelas();
                },
            },
            computed: {
                idCompuesto() {
                    return this.escuela + this.semestre;
                },
            }
        });
    </script>
@endsection
