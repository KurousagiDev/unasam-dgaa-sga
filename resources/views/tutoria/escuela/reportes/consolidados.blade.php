@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Aprobados y desaprobados
            <div class="text-subtitle2 text-weight-light">
                @{{escuela.nombre}}, @{{semestre.nombre}}
            </div>
        </q-toolbar-title>
    </div>
    <q-space></q-space>
    <q-btn icon="print" flat dense @click="exportaExcel(alumnos, 'Alumnos')"></q-btn>
@endsection
@section('content')
    <div class="row justify-left relative-position">
        <div class="col-md-12 col-xs-12">
            <q-card square :flat="$q.screen.lt.md">
                <q-tabs v-model="tab" class="text-grey" active-color="primary"
                        indicator-color="primary" align="justify">
                    <q-tab name="alumnos" label="Por Alumno"></q-tab>
                    <q-tab name="cursos" label="Por Curso"></q-tab>
                    <q-tab name="docentes" label="Por Docente"></q-tab>
                </q-tabs>
                <q-separator></q-separator>
                <q-card-section>
                    @include('tutoria.escuela._selector_escuelas_api', ["action" => "obtenerConsolidados"])
                </q-card-section>
                <q-card-section>
                    <q-tab-panels v-model="tab" animated>
                        <q-tab-panel name="alumnos" class="q-pa-none">
                            <div class="row">
                                <div class="col-md-12 col-xs-12">
                                    <q-table :columns="columnas_alumnos" :data="alumnos" row-key="id" :filter="filtro"
                                             flat bordered dense separator="vertical">
                                        <template v-slot:top-right>
                                            <q-input borderless dense debounce="300" v-model="filtro" placeholder="Search">
                                                <template v-slot:append>
                                                    <q-icon name="search"/>
                                                </template>
                                            </q-input>
                                        </template>
                                    </q-table>
                                </div>
                            </div>
                        </q-tab-panel>
                        <q-tab-panel name="cursos" class="q-pa-none">
                            <div class="row">
                                <div class="col-md-12 col-xs-12">
                                    <q-table :columns="columnas_cursos" :data="cursos" row-key="id"
                                             flat bordered dense separator="vertical">
                                    </q-table>
                                </div>
                            </div>
                        </q-tab-panel>
                        <q-tab-panel name="docentes" class="q-pa-none">
                            <div class="row">
                                <div class="col-md-12 col-xs-12">
                                    <q-table :columns="columnas_docentes" :data="docentes" row-key="id"
                                             flat bordered dense separator="vertical">
                                    </q-table>
                                </div>
                            </div>
                        </q-tab-panel>
                    </q-tab-panels>
                </q-card-section>
                <q-inner-loading :showing="loading">
                    <q-spinner size="50px" color="primary"></q-spinner>
                </q-inner-loading>
            </q-card>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                filtro: '',
                escuelas: [],
                escuela: {nombre: ''},
                escuela_id: 0,
                semestres: [],
                semestre: {nombre: ''},
                semestre_id: '',
                loading: false,
                tab: 'alumnos',
                alumnos: [],
                cursos: [],
                docentes: [],
                columnas_alumnos: [
                    {name: 'codigo', align: 'left', label: 'Código', field: 'codigo', sortable: true},
                    {name: 'nombre_completo', align: 'left', label: 'Alumno', field: 'nombre_completo', sortable: true},
                    {
                        name: 'cursos_aprobados',
                        align: 'center',
                        label: 'Cursos aprobados',
                        field: 'cursos_aprobados',
                        sortable: true
                    },
                    {
                        name: 'cursos_desaprobados',
                        label: 'Cursos desaprobados',
                        field: 'cursos_desaprobados',
                        sortable: true
                    }, {
                        name: 'creditos_aprobados',
                        label: 'Créditos aprobados',
                        field: 'creditos_aprobados',
                        sortable: true
                    }, {
                        name: 'creditos_desaprobados',
                        label: 'Créditos desaprobados',
                        field: 'creditos_desaprobados',
                        sortable: true
                    }, {name: 'ponderado_semestre', label: 'Ponderado', field: 'ponderado_semestre', sortable: true},
                ],
                columnas_cursos: [
                    {name: 'codigo', align: 'left', label: 'Código', field: 'codigo', sortable: true},
                    {name: 'nombre', align: 'left', label: 'Nombre', field: 'nombre', sortable: true},
                    {name: 'ciclo', align: 'center', label: 'Ciclo', field: 'ciclo.romano', sortable: true},
                    {name: 'tipo_curso', align: 'center', label: 'Tipo', field: 'tipo_curso', sortable: true},
                    {name: 'numero_creditos', align: 'center', label: 'Créditos', field: 'tipo_curso', sortable: true},
                    {name: 'alumnos', label: 'Alumnos', field: 'alumnos', sortable: true},
                    {name: 'aprobados', label: 'Aprobados', field: 'aprobados', sortable: true},
                    {name: 'desaprobados', label: 'Desaprobados', field: 'desaprobados', sortable: true},
                    {name: 'promedio_ponderado', label: 'Promedio', field: 'promedio_ponderado', sortable: true}
                ],
                columnas_docentes: [
                    {name: 'codigo', align: 'left', label: 'Código', field: 'codigo', sortable: true},
                    {name: 'nombre', align: 'left', label: 'Nombre', field: 'nombre_completo', sortable: true},
                    {name: 'alumnos', label: 'Alumnos', field: 'alumnos', sortable: true},
                    {name: 'aprobados', label: 'Aprobados', field: 'aprobados', sortable: true},
                    {name: 'desaprobados', label: 'Desaprobados', field: 'desaprobados', sortable: true},
                    {name: 'promedio_ponderado', label: 'Promedio', field: 'promedio_ponderado', sortable: true}
                ]
            },
            created: function () {
                this.iniciaSelectoresEscuela(this.obtenerConsolidados);
            },
            methods: {
                iniciaSelectoresEscuela: function (callback) {
                    this.$http.get('/api/tutoria/escuela/selectores').then(function (response) {
                        this.escuelas = response.data.escuelas;
                        this.escuela = response.data.escuela;
                        this.escuela_id = response.data.escuela.id;
                        this.semestres = response.data.semestres;
                        this.semestre = response.data.semestre;
                        this.semestre_id = response.data.semestre.id;
                        this.loading = false;
                        callback();
                    }).catch(function (response) {
                        this.loading = false;
                    });
                },
                obtenerConsolidados: function () {
                    this.loading = true;
                    this.$http.get(this.ruta_index, {
                        params: {
                            semestre: this.semestre_id
                        }
                    }).then(function (response) {
                        this.alumnos = response.data.alumnos;
                        this.cursos = response.data.cursos;
                        this.docentes = response.data.docentes;
                        this.escuela = response.data.escuela;
                        this.semestre = response.data.semestre;
                        this.loading = false;
                    }).catch(function (response) {
                        this.loading = false;
                    });
                }
            },
            computed: {
                ruta_index: function () {
                    return '/api/tutoria/escuela/' + this.escuela_id + '/reportes/consolidados';
                }
            }
        });
    </script>
@endsection