@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Asignar tutores
            <div class="text-subtitle2 text-weight-light">
                {{$escuela->nombre}}
            </div>
        </q-toolbar-title>
    </div>
    <q-space></q-space>
    <q-toolbar-title class="text-right">
        {{$semestre}}
    </q-toolbar-title>
    <q-btn icon="print" flat dense @click="dialog = !dialog"></q-btn>
@endsection
@section('content')
    <div class="row justify-left relative-position">
        <div class="col-md-12">
            <q-card square>
                <q-card-section>
                    @include('tutoria.escuela._selector_escuelas', ["ruta" => "'/tutoria/escuela/'+escuela_id+'/tutorados?semestre='+semestre"])
                </q-card-section>
                <q-separator inset></q-separator>
                <q-card-section>
                    <input type="hidden" id="ruta_index"
                           value="{{route('api.tutoria.escuela.tutorados.index', [$escuela])}}">
                    <div class="row">
                        <div class="col-md-12">
                            <q-table :columns="columnas" row-key="id" :data="alumnos" :pagination.sync="pagination"
                                     :filter="filtro" flat bordered dense separator="vertical">
                                <template #top-right>
                                    <q-input dense debounce="300" v-model="filtro" placeholder="Buscar">
                                        <template #append>
                                            <q-icon name="search"></q-icon>
                                        </template>
                                    </q-input>
                                </template>
                                <q-tr slot="body" slot-scope="props" :props="props">
                                    <q-td key="codigo" :props="props">@{{ props.row.codigo }}</q-td>
                                    <q-td key="nombre_completo" :props="props">@{{ props.row.nombre_completo }}</q-td>
                                    <q-td key="curricula" :props="props">@{{ props.row.curricula }}</q-td>
                                    <q-td key="sexo" :props="props">
                                        <q-avatar square v-if="props.row.sexo == 'M'" size="24px" color="primary"
                                                  text-color="white">M
                                        </q-avatar>
                                        <q-avatar square v-if="props.row.sexo == 'F'" size="24px" color="pink-12"
                                                  text-color="white">F
                                        </q-avatar>
                                    </q-td>
                                    <q-td key="vez_maxima" :props="props">@{{ props.row.vez_maxima }}</q-td>
                                    <q-td key="cursos_matriculados"
                                          :props="props">@{{ props.row.cursos_matriculados }}</q-td>
                                    <q-td key="creditos_matriculados"
                                          :props="props">@{{ props.row.creditos_matriculados }}</q-td>
                                    <q-td key="tutor_id" class="cursor-pointer">
                                        <q-btn size="12px" color="primary" flat>@{{ props.row.nombre_tutor }}</q-btn>
                                        <q-popup-edit v-model="props.row" persistent @cancel="cancelarDesignacion"
                                                      buttons @save="asignarTutor">
                                            <q-select v-model="props.row.tutor_id" dense square outlined
                                                      :options="tutores"
                                                      option-value="id" option-label="nombre_completo"
                                                      :options-dense="true"
                                                      emit-value map-options outlined dense square>
                                            </q-select>
                                        </q-popup-edit>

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
            <q-dialog v-model="dialog" position="left">
                <q-card>
                    <q-card-section class="row items-center no-wrap">
                        <div class="text-h6">Exportar datos</div>
                    </q-card-section>
                    <q-separator inset></q-separator>
                    <q-card-section>
                        <q-field label="Número de datos a exportar" stack-label>
                            <template v-slot:control>
                                <div class="self-center full-width no-outline" tabindex="0">
                                    @{{alumnos.length}}
                                </div>
                            </template>
                        </q-field>
                        <q-list dense bordered class="q-mt-md">
                            <q-item-label header>Columnas</q-item-label>
                            <q-item v-for="columna in columnas" clickable v-ripple :key="columna.name">
                                <q-item-section avatar style="min-width: 10px">
                                    <q-avatar color="primary" text-color="white" size="18px"
                                              icon="mdi-arrow-right-thick">
                                    </q-avatar>
                                </q-item-section>
                                <q-item-section>
                                    <q-item-label>@{{ columna.label }}</q-item-label>
                                </q-item-section>
                            </q-item>
                        </q-list>
                    </q-card-section>
                    <q-card-actions align="between">
                        <q-btn color="primary" flat label="Excel" icon="mdi-file-excel"
                               @click="exportaTablaExcel('tabla_exportar','Tutorados por escuela')"></q-btn>
                        <q-btn color="primary" flat label="Pdf" icon="mdi-file-pdf"></q-btn>
                        <q-btn color="primary" flat label="Copiar" icon="file_copy"></q-btn>
                    </q-card-actions>
                    <q-card-section style="display: none">
                        <table id="tabla_exportar">
                            <thead>
                            <tr>
                                <th>Código</th>
                                <th>Alumno</th>
                                <th>Currícula</th>
                                <th>Sexo</th>
                                <th>Vez máxima</th>
                                <th>Cursos</th>
                                <th>Créditos</th>
                                <th>Tutor</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="alumno in alumnos">
                                <td>@{{ alumno.codigo }}</td>
                                <td>@{{ alumno.nombre_completo }}</td>
                                <td>@{{ alumno.curricula }}</td>
                                <td>@{{ alumno.sexo }}</td>
                                <td>@{{ alumno.vez_maxima }}</td>
                                <td>@{{ alumno.cursos_matriculados }}</td>
                                <td>@{{ alumno.creditos_matriculados }}</td>
                                <td>@{{ alumno.nombre_tutor }}</td>
                            </tr>
                            </tbody>
                        </table>
                    </q-card-section>
                </q-card>
            </q-dialog>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                escuela_id: '{{$escuela->id}}',
                tutor_id: 0,
                semestre: '{{$semestre}}',
                semestre_seleccionado: '{{$semestre}}',
                loading: false,
                escuelas: [],
                semestres: [],
                alumnos: [],
                tutores: [],
                columnas: [
                    {name: 'codigo', align: 'left', label: 'Código', field: 'codigo', sortable: true},
                    {
                        name: 'nombre_completo',
                        align: 'left',
                        label: 'Apellidos y nombres',
                        field: 'nombre_completo',
                        sortable: true
                    },
                    {name: 'curricula', align: 'center', label: 'Currícula', field: 'curricula', sortable: true},
                    {name: 'sexo', align: 'center', label: 'Sexo', field: 'sexo', sortable: true},
                    {name: 'vez_maxima', align: 'right', label: 'Vez máxima', field: 'vez_maxima', sortable: true},
                    {
                        name: 'cursos_matriculados',
                        align: 'right',
                        label: 'Cursos',
                        field: 'cursos_matriculados',
                        sortable: true
                    },
                    {
                        name: 'creditos_matriculados',
                        align: 'right',
                        label: 'Créditos',
                        field: 'creditos_matriculados',
                        sortable: true
                    },
                    {name: 'tutor_id', align: 'center', label: 'Tutor', field: 'tutor_id', sortable: true}
                ],
                dialog: false,
                filtro: '',
                pagination: {rowsPerPage: 25}
            },
            created: function () {
                this.obtenerAlumnos();
            },
            methods: {
                obtenerAlumnos: function () {
                    this.loading = true;
                    this.$http.get($("#ruta_index").val(), {
                        params: {
                            semestre: this.semestre
                        }
                    }).then(function (response) {
                        this.escuelas = response.data.escuelas;
                        this.escuela_id = response.data.escuela;
                        this.semestres = response.data.semestres;
                        this.semestre = response.data.semestre;
                        this.alumnos = response.data.alumnos;
                        this.tutores = response.data.tutores;
                        this.loading = false;
                    }).catch(function (response) {
                        this.loading = false;
                    });
                },
                asignarTutor: function (docente) {
                    this.loading = true;
                    this.$http.patch($("#ruta_index").val() + '/' + docente.id, {
                        semestre: this.semestre_seleccionado,
                        tutor_id: docente.tutor_id
                    }).then(function (response) {
                        docente.nombre_tutor = response.data.tutor;
                        this.loading = false;
                    }).catch(function (response) {
                        this.loading = false;
                    });
                },
                cancelarDesignacion: function (docente, docente_inicial) {
                    docente.tutor_id = 0;
                }
            }
        });
    </script>
@endsection