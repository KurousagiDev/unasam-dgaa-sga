@extends('certificados::layouts.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Certificados históricos emitidos
        </q-toolbar-title>
    </div>
    <q-space></q-space>
@endsection
@section('content')
    <q-card>
        <q-card-section>
            <div class="row items-center q-col-gutter-md">
                <div class="col">
                    <q-select label="Semestre de emisión" v-model="semestre" square dense outlined :options="semestres"
                              emit-value map-options></q-select>
                </div>
                <div class="col-auto">
                    <q-checkbox v-model="con_dni" label="Con DNI" color="primary"></q-checkbox>
                </div>
            </div>
        </q-card-section>
        <q-separator inset></q-separator>
        <q-card-section>
            <q-table title="Resultados" square dense flat bordered :data="certificados" :columns="columns"
                     separator="vertical" :pagination="{ rowsPerPage: 15 }" :filter="filtro">
                <template v-slot:top-right>
                    <q-input borderless dense debounce="300" v-model="filtro" placeholder="Buscar">
                        <template v-slot:append>
                            <q-icon name="search" />
                        </template>
                    </q-input>
                </template>
                <template v-slot:body="props">
                    <q-tr :props="props">
                        <q-td key="numero" :props="props"> @{{ props.row.numero }} </q-td>
                        <q-td key="codigo" :props="props"> @{{ props.row.codigo }} </q-td>
                        <q-td key="alumno" :props="props"> @{{ props.row.nombre_completo }} </q-td>
                        <q-td key="escuela" :props="props"> @{{ props.row.escuela_nombre || props.row.escuela }} </q-td>
                        <q-td key="curricula" :props="props"> @{{ props.row.curricula }} </q-td>
                        <q-td key="fecha" :props="props"> @{{ props.row.fecha_emision_fmt }} </q-td>
                        <q-td key="cursos" :props="props"> @{{ props.row.cursos }} </q-td>
                        <q-td key="acciones" :props="props">
                            <q-btn size="sm" flat label="Ver" icon="list" color="primary" type="a"
                                   :href="'/certificaciones/historicos/' + props.row.numero + '/' + props.row.codigo"></q-btn>
                            <q-btn size="sm" flat label="Vista previa" icon="visibility" color="grey-8" type="a" target="_blank"
                                   :href="'/certificaciones/historicos/' + props.row.numero + '/' + props.row.codigo + '/vista-previa?con_dni=' + con_dni"></q-btn>
                            <q-btn size="sm" flat label="Reimprimir" icon="print" color="primary" type="a" target="_blank"
                                   :href="'/certificaciones/historicos/' + props.row.numero + '/' + props.row.codigo + '/imprimir?con_dni=' + con_dni"></q-btn>
                        </q-td>
                    </q-tr>
                </template>
            </q-table>
        </q-card-section>
        <q-inner-loading :showing="loading">
            <q-spinner-gears size="50px" color="primary" />
        </q-inner-loading>
    </q-card>
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                loading: false,
                filtro: '',
                certificados: [],
                semestres: [],
                semestre: null,
                con_dni: false,
                columns: [{
                        name: 'numero',
                        label: 'Número',
                        field: 'numero',
                        align: 'center',
                        sortable: true
                    },
                    {
                        name: 'codigo',
                        label: 'Código',
                        field: 'codigo',
                        align: 'center',
                        sortable: true
                    },
                    {
                        name: 'alumno',
                        label: 'Alumno',
                        field: 'nombre_completo',
                        align: 'left',
                        sortable: true
                    },
                    {
                        name: 'escuela',
                        label: 'Escuela',
                        field: 'escuela_nombre',
                        align: 'left',
                        sortable: true
                    },
                    {
                        name: 'curricula',
                        label: 'Currícula',
                        field: 'curricula',
                        align: 'center',
                        sortable: true
                    },
                    {
                        name: 'fecha',
                        label: 'Fecha emisión',
                        field: 'fecha_emision_fmt',
                        align: 'center',
                        sortable: true
                    },
                    {
                        name: 'cursos',
                        label: 'Cursos',
                        field: 'cursos',
                        align: 'center',
                        sortable: true
                    },
                    {
                        name: 'acciones',
                        label: 'Acciones',
                        field: 'acciones',
                        align: 'center'
                    },
                ]
            },
            created: function() {
                this.obtenerSemestres();
            },
            methods: {
                obtenerSemestres: function() {
                    this.loading = true;
                    this.$http.get('/certificaciones/historicos/semestres').then(function(response) {
                        this.semestres = response.data.semestres;
                        this.semestre = response.data.semestre;
                        this.loading = false;
                    }).catch(function() {
                        this.loading = false;
                    });
                },
                obtenerCertificados: function() {
                    if (!this.semestre) {
                        this.certificados = [];
                        return;
                    }
                    this.loading = true;
                    this.$http.get('/certificaciones/historicos/certificados', {
                        params: {
                            semestre: this.semestre
                        }
                    }).then(function(response) {
                        this.certificados = response.data.certificados;
                        this.loading = false;
                    }).catch(function() {
                        this.loading = false;
                    });
                }
            },
            watch: {
                semestre: function() {
                    this.obtenerCertificados();
                }
            }
        });
    </script>
@endsection
