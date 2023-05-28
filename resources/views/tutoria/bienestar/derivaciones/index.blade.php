@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Derivaciones
            <div class="text-subtitle2 text-weight-light">
                @{{ semestre.nombre }}
            </div>
        </q-toolbar-title>
    </div>
    <q-space></q-space>
    <q-btn icon="download" flat dense @click="exportaExcel(seguimientosExportar, 'Seguimientos')"></q-btn>
@endsection
@section('content')
    <q-card class="relative-position" :flat="$q.screen.lt.md">
        <q-card-section>
            <div class="row q-col-gutter-md">
                <div class="col-md-2 col-8">
                    <q-select label="Semestre" v-model="semestre_id"
                              :options="semestres" option-value="Semestre" option-label="Semestre" :options-dense="true"
                              emit-value outlined dense square>
                    </q-select>
                </div>
                <div class="col-md-2 col-4">
                    <q-btn @click="obtenerDatos" flat color="primary">Seleccionar </q-btn>
                </div>
                <div class="col-md-4 col-4">
                    <q-checkbox v-model="filtro_atendidos" :val="0" label="Pendientes"></q-checkbox>
                    <q-checkbox v-model="filtro_atendidos" :val="1" label="Atendidos"></q-checkbox>
                </div>
            </div>
        </q-card-section>
        <q-separator></q-separator>
        <q-card-section>
            <div class="row">
                <div class="col-12">
                    <q-table :columns="columnas" :data="seguimientosFiltrados" row-key="id" :filter="filtro"
                             flat bordered separator="vertical">
                        <template #top-right>
                            <q-input dense debounce="300" v-model="filtro" placeholder="Buscar">
                                <template #append>
                                    <q-icon name="search"></q-icon>
                                </template>
                            </q-input>
                        </template>
                        <q-tr slot="body" slot-scope="props" :props="props">

                            <q-td key="estado" :props="props">
                                <q-btn flat color="positive" label="Atendido" target="_blank" size="sm" v-if="props.row.atendido" :loading="props.row.loading"
                                       type="a" @click="marcar(props.row, false)"></q-btn>
                                <q-btn flat color="negative" label="Pendiente" target="_blank" size="sm" v-else :loading="props.row.loading"
                                       type="a" @click="marcar(props.row, true)"></q-btn>
                            </q-td>
                            <q-td key="foto" :props="props">
                                <q-avatar>
                                    <q-img :src="'/res/fotos/' + props.row.alumno.codigo + '.jpg'"
                                           class="fit">
                                        <template #error>
                                            <img class="fit" src="/images/av3.png" v-if="props.row.alumno.sexo == 'M'">
                                            <img class="fit" src="/images/av6.png" v-if="props.row.alumno.sexo == 'F'">
                                        </template>
                                    </q-img>
                                </q-avatar>
                            </q-td>
                            <q-td key="alumno" :props="props">
                                <q-btn class="url" target="_blank" :href="'/alumno/' + props.row.alumno.codigo + '/reportes'" flat dense
                                       color="primary">
                                    @{{ props.row.alumno.nombre_completo }}</q-btn> <br>
                                <span class="text-caption text-grey">@{{ props.row.alumno.codigo }}</span>
                            </q-td>
                            <q-td key="celular" :props="props">
                                <q-list dense>
                                    <q-item>
                                        <q-item-section side>
                                            <q-badge color="primary" outline>
                                                <q-tooltip>Celular</q-tooltip> Cel.
                                            </q-badge>
                                        </q-item-section>
                                        <q-item-section>@{{ props.row.alumno.celular }}</q-item-section>
                                    </q-item>
                                    <q-item v-if="trim(props.row.alumno.celular) !== trim(props.row.alumno.telefono)">
                                        <q-item-section side>
                                            <q-badge color="teal" outline>
                                                <q-tooltip>Teléfono</q-tooltip> Tel.
                                            </q-badge>
                                        </q-item-section>
                                        <q-item-section>@{{ props.row.alumno.telefono }}</q-item-section>
                                    </q-item>
                                </q-list>
                            </q-td>
                            <q-td key="email" :props="props">
                                <q-list dense>
                                    <q-item>
                                        <q-item-section side>
                                            <q-badge color="light-blue" outline>
                                                <q-tooltip>Personal</q-tooltip> Per.
                                            </q-badge>
                                        </q-item-section>
                                        <q-item-section>@{{ props.row.alumno.email }}</q-item-section>
                                    </q-item>
                                    <q-item v-if="trim(props.row.alumno.email) !== trim(props.row.alumno.correo_institucional)">
                                        <q-item-section side>
                                            <q-badge color="red" outline>
                                                <q-tooltip>Institucional</q-tooltip> Ins.
                                            </q-badge>
                                        </q-item-section>
                                        <q-item-section>@{{ props.row.alumno.correo_institucional }}</q-item-section>
                                    </q-item>
                                </q-list>
                            </q-td>
                            <q-td key="escuela" :props="props">@{{ props.row.escuela.nombre }}</q-td>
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
            data: function() {
                return {
                    semestre: {
                        id: 0,
                        nombre: ''
                    },
                    semestre_id: null,
                    semestres: [],
                    seguimientos: [],
                    filtro_atendidos: [0],
                    loading: false,
                    filtro: '',
                    columnas: [{
                            name: 'estado',
                            align: 'center',
                            label: 'Estado',
                            field: row => row.atentido ? 'Atentido' : 'Pendiente',
                            sortable: true,
                            exportable: true
                        },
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
                            exportable: true
                        },
                        {
                            name: 'celular',
                            align: 'left',
                            label: 'Celular',
                            field: row => row.alumno.celular,
                            sortable: true,
                            exportable: true
                        },
                        {
                            name: 'email',
                            align: 'left',
                            label: 'Correo',
                            field: row => row.alumno.email,
                            sortable: true,
                            exportable: true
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
                            exportable: true
                        },
                        {
                            name: 'sesion',
                            align: 'right',
                            label: 'Sesión',
                            field: 'numero_sesion',
                            sortable: true,
                            exportable: true
                        },
                        {
                            name: 'acciones',
                            align: 'center',
                            label: 'Acciones',
                            field: 'acciones',
                            sortable: true,
                            exportable: false
                        },
                    ]
                }
            },
            mounted: function() {
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function() {
                    this.loading = true;
                    this.$http.get(this.ruta_index, {
                        params: {
                            semestre: this.semestre_id
                        }
                    }).then(function(response) {
                        this.semestre = response.data.semestre;
                        this.semestre_id = response.data.semestre.id;
                        this.semestres = response.data.semestres;
                        this.seguimientos = response.data.seguimientos;
                        this.loading = false;
                    }).catch(function(response) {
                        this.loading = false;
                    });
                },
                obtenerRutaSeguimiento: function(seguimiento) {
                    return '/tutoria/tutorado/' + seguimiento.tutorado_id + '/seguimientos/' + seguimiento.id
                },
                marcar(seguimiento, atendiendo) {
                    seguimiento.loading = true;
                    this.$http.patch(this.ruta_index + '/' + seguimiento.id, {
                        atendido: atendiendo
                    }).then(function(response) {
                        seguimiento.atendido = response.data.atendido;
                        seguimiento.loading = false;
                    }).catch(function(response) {
                        seguimiento.loading = false;
                    });
                },
                trim(text) {
                    return text.trim();
                }
            },
            computed: {
                ruta_index: function() {
                    return '/api/tutoria/bienestar/derivaciones';
                },
                seguimientosFiltrados() {
                    let self = this;
                    return this.seguimientos.filter(function(c) {
                        return self.filtro_atendidos.includes(c.atendido ? 1 : 0);
                    });
                },
                seguimientosExportar() {
                    let self = this;
                    let arr =  self.seguimientosFiltrados.map(function(c) {
                        return {
                            estado: c.atendido ? 'Atendido' : 'Pendiente',
                            alumno: c.alumno.nombre_completo,
                            codigo: c.alumno.codigo,
                            sexo: c.alumno.sexo,
                            escuela: c.escuela.nombre,
                            celular: c.alumno.celular,
                            telefono: c.alumno.telefono,
                            email: c.alumno.email,
                            correo_institucional: c.alumno.correo_institucional,
                            tutor: c.tutor.docente.nombre_completo,
                            sesion: c.numero_sesion,
                        }
                    });

                    return arr;
                }
            }
        });
    </script>
@endsection
