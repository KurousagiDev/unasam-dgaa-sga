@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Estudiantes tutorados
            <div class="text-subtitle2 text-weight-light">
                {{$trabajador->NombreCompleto}}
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
        <div class="col-md-12 col-xs-12">
            <q-card>
                <q-card-section>
                    <input type="hidden" id="ruta_index"
                           value="{{route('api.tutoria.trabajador.tutorados.index', $trabajador->Trabajador)}}">
                    @include('tutoria.tutorado._selector_semestre', ['ruta' => "'/tutoria/trabajador/".$trabajador->Trabajador."/tutores?semestre='+semestre"])
                </q-card-section>
                <q-separator inset></q-separator>
                <q-card-section>
                    <div class="row">
                        <div class="col-xs-12 col-md-12">
                            <q-table :columns="columnas" :data="tutorados" row-key="id"
                                     flat bordered dense separator="vertical">
                                <q-tr slot="body" slot-scope="props" :props="props">
                                    <q-td key="codigo" :props="props">@{{ props.row.alumno.codigo }}</q-td>
                                    <q-td key="nombre_completo"
                                          :props="props">@{{ props.row.alumno.nombre_completo }}</q-td>
                                    <q-td key="ficha" :props="props">
                                        <q-btn type="a"
                                               :href="'/tutoria/alumno/'+ props.row.alumno.codigo +'/ficha/'+props.row.ficha_id"
                                               v-if="props.row.tiene_ficha" flat size="12px" target="_blank"
                                               label="Ver ficha" color="positive"></q-btn>
                                        <q-avatar color="negative" square text-color="white"
                                                  size="20px" font-size="15px"
                                                  v-else>
                                            <i aria-hidden="true" class="material-icons q-icon" style="font-size: 15px">close</i>
                                        </q-avatar>
                                    </q-td>
                                    <q-td key="seguimientos" :props="props">
                                        <q-btn type="a" :href="'/tutoria/tutorado/'+ props.row.id +'/seguimientos'"
                                               :label="props.row.seguimientos" color="primary" flat size="12px"></q-btn>
                                    </q-td>
                                    <q-td key="informes" :props="props">
                                        <q-btn type="a" :href="'/tutoria/tutorado/'+ props.row.id +'/informes'"
                                               :label="props.row.informes" color="teal" flat size="12px"></q-btn>
                                    </q-td>
                                </q-tr>
                            </q-table>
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
                tutor_id: 0,
                semestre: '{{$semestre}}',
                loading: false,
                semestres: [],
                tutorados: [],
                columnas: [
                    {name: 'codigo', align: 'left', label: 'Código', field: 'alumno.codigo', sortable: true},
                    {
                        name: 'nombre_completo',
                        align: 'left',
                        label: 'Apellidos y nombres',
                        field: 'alumno.nombre_completo',
                        sortable: true
                    },
                    {name: 'ficha', align: 'center', label: 'Tiene ficha', field: 'ficha', sortable: true},
                    {
                        name: 'seguimientos',
                        align: 'right',
                        label: 'Seguimientos',
                        field: 'seguimientos',
                        sortable: true
                    },
                    {name: 'informes', align: 'right', label: 'Informes', field: 'informes', sortable: true},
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
                        this.semestres = response.data.semestres;
                        this.semestre = response.data.semestre;
                        this.tutorados = response.data.tutorados;
                        this.loading = false;
                    }).catch(function (response) {
                        this.loading = false;
                    });
                }
            }
        });
    </script>
@endsection