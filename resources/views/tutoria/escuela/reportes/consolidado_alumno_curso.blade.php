@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Consolidado de cursos aprobados por alumno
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
                    @include('tutoria.escuela._selector_escuelas', ["ruta" => "'/tutoria/escuela/'+escuela_id+'/reportes/consolidado_alumno_curso?semestre='+semestre"])
                </q-card-section>
                <q-separator inset></q-separator>
                <q-card-section>
                    <input type="hidden" id="ruta_index"
                           value="{{route('api.tutoria.escuela.reportes.consolidado_alumno_curso', [$escuela])}}">
                    <div class="row">
                        <div class="col-md-12">
                            <q-table :columns="columnas" :data="alumnos" row-key="id"
                                     flat bordered dense separator="vertical"></q-table>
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
                semestre: '{{$semestre}}',
                loading: false,
                alumnos: [],
                escuelas: [],
                semestres: [],
                columnas: [
                    {name: 'codigo', align: 'left', label: 'Código', field: 'alumno.codigo', sortable: true},
                    {name: 'nombre_completo', align: 'left', label: 'Alumno', field: 'alumno.nombre_completo', sortable: true},
                    {name: 'cursos_aprobados', align: 'center', label: 'Cursos aprobados', field: 'cursos_aprobados', sortable: true},
                    {name: 'cursos_desaprobados', align: 'right', label: 'Cursos desaprobados', field: 'cursos_desaprobados', sortable: true},
                    {name: 'creditos_aprobados', align: 'right', label: 'Créditos aprobados', field: 'creditos_aprobados', sortable: true},
                    {name: 'creditos_desaprobados', align: 'right', label: 'Créditos desaprobados', field: 'creditos_desaprobados', sortable: true},
                    {name: 'ponderado_semestre', align: 'right', label: 'Ponderado', field: 'ponderado_semestre', sortable: true},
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
                        this.alumnos = response.data.alumnos;
                        this.escuelas = response.data.escuelas;
                        this.escuela_id = response.data.escuela;
                        this.semestres = response.data.semestres;
                        this.semestre = response.data.semestre;
                        this.loading = false;
                    }).catch(function (response) {
                        this.loading = false;
                    });
                }
            }
        });
    </script>
@endsection