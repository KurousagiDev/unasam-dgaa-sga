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
    <q-btn icon="print" flat dense></q-btn>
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
                            <q-table :columns="columnas" row-key="id" :data="alumnos"
                                     flat bordered dense separator="vertical">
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
                                        <q-popup-edit v-model="props.row.tutor_id" buttons>
                                            <q-select v-model="props.row.tutor_id" dense square outlined :options="tutores"
                                                      option-value="id" option-label="nombre_completo" :options-dense="true"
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
                loading: false,
                escuelas: [],
                semestres: [],
                alumnos: [],
                tutores: [],
                columnas: [
                    {name: 'codigo', align: 'left', label: 'Código', field: 'codigo', sortable: true},
                    {name: 'nombre_completo', align:'left', label: 'Apellidos y nombres', field: 'nombre_completo', sortable: true},
                    {name: 'curricula', align: 'center', label: 'Currícula', field: 'curricula', sortable: true},
                    {name: 'sexo', align: 'center', label: 'Sexo', field: 'sexo', sortable: true},
                    {name: 'vez_maxima', align: 'right', label: 'Vez máxima', field: 'vez_maxima', sortable: true},
                    {name: 'cursos_matriculados', align: 'right', label: 'Cursos', field: 'cursos_matriculados', sortable: true},
                    {name: 'creditos_matriculados', align: 'right', label: 'Créditos', field: 'creditos_matriculados', sortable: true},
                    {name: 'tutor_id', align: 'center', label: 'Tutor', field: 'tutor_id', sortable: true}
                ]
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
                designarDocente: function (docente) {
                    let self = this;
                    docente.loading = true;
                    axios.post($("#ruta_index").val(), {
                        docente: docente.id,
                        semestre: self.semestre
                    }).then(function (response) {
                        docente.loading = false;
                        docente.es_tutor = response.data.es_tutor;
                        docente.tutor_id = response.data.tutor_id;
                    }).catch(function (response) {
                        docente.loading = false;
                    });
                },
                quitarDesignacion: function (docente) {
                    let self = this;
                    docente.loading = true;
                    axios.delete($("#ruta_index").val() + '/' + docente.tutor_id).then(function (response) {
                        docente.loading = false;
                        docente.es_tutor = response.data.es_tutor;
                        docente.tutor_id = response.data.tutor_id;
                    }).catch(function (response) {
                        docente.loading = false;
                    });
                }
            }
        });
    </script>
@endsection