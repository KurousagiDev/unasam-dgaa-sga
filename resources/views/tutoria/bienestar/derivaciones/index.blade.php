@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-12">
        <q-toolbar-title>
            Derivaciones
            <div class="text-subtitle2 text-weight-light">
                @{{semestre.nombre}}
            </div>
        </q-toolbar-title>
    </div>
@endsection
@section('content')
    <q-card class="relative-position" :flat="$q.screen.lt.md">
        <q-card-section>
            <div class="row q-col-gutter-md">
                <div class="col-md-2 col-xs-8">
                    <q-select label="Semestre" v-model="semestre_id"
                              :options="semestres" option-value="Semestre" option-label="Semestre" :options-dense="true"
                              emit-value outlined dense square>
                    </q-select>
                </div>
                <div class="col-md-2 col-xs-4">
                    <q-btn @click="obtenerDatos" flat
                           color="primary">Seleccionar
                    </q-btn>
                </div>
            </div>
        </q-card-section>
        <q-separator></q-separator>
        <q-card-section>
            <div class="row">
                <div class="col-12">
                    <q-table :columns="columnas" :data="seguimientos" row-key="id" :filter="filtro"
                             flat bordered separator="vertical">
                        <template #top-right>
                            <q-input dense debounce="300" v-model="filtro" placeholder="Buscar">
                                <template #append>
                                    <q-icon name="search"></q-icon>
                                </template>
                            </q-input>
                        </template>
                        <q-tr slot="body" slot-scope="props" :props="props">
                            <q-td key="foto" :props="props">
                                <q-avatar>
                                    <q-img :src="'/res/fotos/'+props.row.alumno.codigo+'.jpg'"
                                           class="fit">
                                        <template #error>
                                            <q-img src="/images/av3.png" v-if="props.row.alumno.sexo == 'M'"></q-img>
                                            <q-img src="/images/av6.png" v-if="props.row.alumno.sexo == 'F'"></q-img>
                                        </template>
                                    </q-img>
                                </q-avatar>
                            </q-td>
                            <q-td key="alumno" :props="props">@{{ props.row.alumno.nombre_completo }}</q-td>
                            <q-td key="alumno" :props="props">@{{ props.row.escuela.nombre }}</q-td>
                            <q-td key="tutor" :props="props">@{{ props.row.tutor.docente.nombre_completo }}</q-td>
                            <q-td key="sesion" :props="props">@{{ props.row.numero_sesion }}</q-td>
                            <q-td key="acciones" :props="props">
                                <q-btn flat color="primary" label="Ver ficha de seguimiento" target="_blank" size="sm"
                                       icon="description" type="a" :href="obtenerRutaSeguimiento(props.row)"></q-btn>
                            </q-td>
                        </q-tr>
                    </q-table>
                </div>
            </div>
        </q-card-section>
        <q-inner-loading :showing="loading">
            <q-spinner size="50px" color="primary"></q-spinner>
        </q-inner-loading>
    </q-card>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: function () {
                return {
                    semestre: {
                        id: 0,
                        nombre: ''
                    },
                    semestre_id: null,
                    semestres: [],
                    seguimientos: [],
                    loading: false,
                    filtro: '',
                    columnas: [
                        {
                            name: 'foto',
                            align: 'center',
                            label: 'Foto',
                            field: 'foto',
                            sortable: true,
                            exportable: false
                        },
                        {
                            name: 'alumno',
                            align: 'left',
                            label: 'Alumno',
                            field: row => row.alumno.nombre_completo,
                            sortable: true,
                            exportable: false
                        },
                        {
                            name: 'escuela',
                            align: 'left',
                            label: 'Escuela',
                            field: row => row.escuela.nombre,
                            sortable: true,
                            exportable: false
                        },
                        {
                            name: 'tutor',
                            align: 'left',
                            label: 'Tutor',
                            field: row => row.tutor.docente.nombre_completo,
                            sortable: true,
                            exportable: false
                        },
                        {
                            name: 'sesion',
                            align: 'right',
                            label: 'Sesión',
                            field: 'numero_sesion',
                            sortable: true,
                            exportable: false
                        },
                        {
                            name: 'acciones',
                            align: 'center',
                            label: 'Acciones',
                            field: 'acciones',
                            sortable: true,
                            exportable: false
                        }
                    ]
                }
            },
            mounted: function () {
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function () {
                    this.loading = true;
                    this.$http.get(this.ruta_index, {
                        params: {
                            semestre: this.semestre_id
                        }
                    }).then(function (response) {
                        this.semestre = response.data.semestre;
                        this.semestre_id = response.data.semestre.id;
                        this.semestres = response.data.semestres;
                        this.seguimientos = response.data.seguimientos;
                        this.loading = false;
                    }).catch(function (response) {
                        this.loading = false;
                    });
                },
                obtenerRutaSeguimiento: function (seguimiento) {
                    return '/tutoria/tutorado/' + seguimiento.tutorado_id + '/seguimientos/' + seguimiento.id
                },
            },
            computed: {
                ruta_index: function () {
                    return '/api/tutoria/bienestar/derivaciones';
                }
            }
        });
    </script>
@endsection