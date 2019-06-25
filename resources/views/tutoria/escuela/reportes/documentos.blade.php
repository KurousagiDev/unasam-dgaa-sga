@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Documentos
            <div class="text-subtitle2 text-weight-light">
                @{{escuela.nombre}}, @{{semestre.nombre}}
            </div>
        </q-toolbar-title>
    </div>
    <q-space></q-space>
    <q-btn icon="print" flat dense @click="exportaExcel(alumnos, 'Alumnos')"></q-btn>
@endsection
@section('content')
    <div class="row q-col-gutter-md justify-left relative-position">
        <div class="col-md-12 col-xs-12">
            <q-card square :flat="$q.screen.lt.md">
                <q-card-section>
                    @include('tutoria.escuela._selector_escuelas_api', ["action" => "obtenerAlumnos"])
                </q-card-section>
                <q-inner-loading :showing="loading">
                    <q-spinner size="50px" color="primary"></q-spinner>
                </q-inner-loading>
            </q-card>
        </div>
        <div class="col-md-6 col-xs-12">
            <q-card :flat="$q.screen.lt.md">
                <q-table :columns="columnas" :data="alumnos" grid selection="single"
                         :selected.sync="selected" row-key="id" square
                         :loading="loading" title="Alumnos" :filter="filtro">
                    <template #top-right>
                        <q-input dense debounce="300" v-model="filtro" placeholder="Buscar">
                            <template #append>
                                <q-icon name="search"></q-icon>
                            </template>
                        </q-input>
                    </template>
                    <template #item="props">
                        <div class="col-md-12 col-xs-12 grid-style-transition"
                             :style="props.selected ? 'transform: scale(0.95);' : ''">
                            <q-list :class="props.selected ? 'bg-grey-3' : ''">
                                <q-item tag="label" v-ripple>
                                    <q-item-section side top>
                                        <q-checkbox v-model="props.selected"></q-checkbox>
                                    </q-item-section>
                                    <q-item-section>
                                        <q-item-label lines="1">@{{ props.row.nombre_completo }}</q-item-label>
                                        <q-item-label caption>@{{ props.row.codigo }}</q-item-label>
                                    </q-item-section>
                                    <q-item-section side>
                                        <q-avatar color="blue" text-color="white" square size="24px"
                                                  v-if="props.row.sexo == 'M'">M
                                        </q-avatar>
                                        <q-avatar color="pink" text-color="white" square size="24px"
                                                  v-if="props.row.sexo == 'F'">F
                                        </q-avatar>
                                    </q-item-section>
                                </q-item>
                            </q-list>
                        </div>
                    </template>
                </q-table>
            </q-card>
        </div>
        <div class="col-md-6 col-xs-12" v-if="alumno">
            <q-card :flat="$q.screen.lt.md">
                <q-card-section>
                    <div class="text-h6 text-weight-regular">Reportes @{{ semestre_id }}</div>
                    <div class="text-subtitle1">@{{ alumno.nombre_completo }}</div>
                    <div class="text-subtitle1 text-caption">@{{ alumno.codigo }}</div>
                </q-card-section>
                <q-list>
                    <q-item tag="a" clickable v-ripple target="_blank"
                            :href="'/alumno/'+alumno.codigo+'/consolidado_notas/'+semestre_id+'?tipo=historico'">
                        <q-item-section avatar>
                            <q-avatar color="teal" text-color="white" icon="mdi-notebook" size="36px"></q-avatar>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>Consolidado de notas históricas</q-item-label>
                        </q-item-section>
                    </q-item>
                    <q-item tag="a" clickable v-ripple target="_blank"
                            :href="'/alumno/'+alumno.codigo+'/consolidado_notas/'+semestre_id+'?tipo=aprobados'">
                        <q-item-section avatar>
                            <q-avatar color="yellow" icon="mdi-notebook-multiple"
                                      size="36px"></q-avatar>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>Consolidado de notas aprobadas</q-item-label>
                        </q-item-section>
                    </q-item>
                    <q-item tag="a" clickable v-ripple target="_blank"
                            :href="'/alumno/'+alumno.codigo+'/rci'">
                        <q-item-section avatar>
                            <q-avatar color="blue" text-color="white" icon="mdi-account-badge" size="36px"></q-avatar>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>Record Curricular Integral</q-item-label>
                        </q-item-section>
                    </q-item>
                    <q-item tag="a" clickable v-ripple target="_blank"
                            :href="'/alumno/'+alumno.codigo+'/inasistencias?semestre='+semestre_id">
                        <q-item-section avatar>
                            <q-avatar color="red" text-color="white" icon="mdi-check-circle" size="36px"></q-avatar>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>Listado de asistencias</q-item-label>
                        </q-item-section>
                    </q-item>
                </q-list>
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
                selected: [],
                semestres: [],
                semestre: {nombre: ''},
                semestre_id: '',
                loading: false,
                columnas: [
                    {name: 'codigo', field: 'codigo', label: 'Código', sortable: true, align: 'left'},
                    {name: 'nombre_completo', field: 'nombre_completo', label: 'Nombre', sortable: true, align: 'left'},
                ],
                alumnos: []
            },
            created: function () {
                this.iniciaSelectoresEscuela(this.obtenerAlumnos);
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
                obtenerAlumnos: function () {
                    this.loading = true;
                    this.$http.get(this.ruta_alumnos, {
                        params: {
                            semestre: this.semestre_id
                        }
                    }).then(function (response) {
                        this.alumnos = response.data.alumnos;
                        this.semestre = response.data.semestre;
                        this.loading = false;
                    }).catch(function (response) {
                        this.loading = false;
                    });
                }
            },
            computed: {
                ruta_alumnos: function () {
                    return '/api/tutoria/escuela/' + this.escuela_id + '/reportes/alumnos';
                },
                alumno: function () {
                    return this.selected[0];
                }
            }
        });
    </script>
@endsection