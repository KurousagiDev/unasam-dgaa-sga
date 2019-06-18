@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Ficha de perfil del estudiante
            <div class="text-subtitle2 text-weight-light">
                {{utf8_encode($alumno->NombreCompleto)}}
            </div>
        </q-toolbar-title>
    </div>
    <q-space></q-space>
    <q-toolbar-title class="text-right">
        {{--$semestre--}}
    </q-toolbar-title>
    <q-btn icon="print" flat dense></q-btn>
@endsection
@section('content')
    <q-card>
        <q-card-section>
            <input type="hidden" id="ruta_alumno_index" value="{{route('api.tutoria.alumno.ficha.index', [$alumno])}}">
            <q-table :columns="columnas" :data="fichas" row-key="id" flat bordered
                     separator="vertical">
                <q-tr slot="body" slot-scope="props" :props="props">
                    <q-td key="semestre" :props="props">@{{ props.row.semestre }}</q-td>
                    <q-td key="tutor" :props="props">@{{ props.row.tutor.docente.nombre_completo }}</q-td>
                    <q-td key="departamento" :props="props">@{{ props.row.tutor.docente.departamento.nombre }}</q-td>
                    <q-td key="fecha_registro" :props="props">@{{ props.row.fecha_registro }}</q-td>
                    <q-td key="acciones" :props="props">
                        <q-btn type="a" :href="'/tutoria/alumno/'+props.row.alumno.codigo+'/ficha/'+props.row.id"
                               color="primary" flat label="Ver" target="_blank"></q-btn>
                    </q-td>
                </q-tr>
            </q-table>
        </q-card-section>
    </q-card>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                columnas: [
                    {name: 'semestre', align: 'center', label: 'Semestre', field: 'semestre', sortable: true},
                    {
                        name: 'tutor',
                        align: 'left',
                        label: 'Tutor',
                        field: 'tutor.docente.nombre_completo',
                        sortable: true
                    },
                    {
                        name: 'departamento',
                        align: 'left',
                        label: 'Departamento',
                        field: 'tutor.docente.departamento.nombre',
                        sortable: true
                    },
                    {name: 'fecha_registro', align: 'center', label: 'Fecha', field: 'fecha_registro', sortable: true},
                    {name: 'acciones', align: 'center', label: 'Acciones', field: 'acciones', sortable: false},
                ],
                fichas: [],
                ruta_alumno_index: ''
            },
            mounted: function () {
                this.obtenerDatos();
            },
            created: function () {
                this.ruta_alumno_index = $("#ruta_alumno_index").val();
            },
            methods: {
                obtenerDatos: function () {
                    this.$http.get(this.ruta_alumno_index).then(function (response) {
                        this.fichas = response.data.fichas;
                    }).catch(function () {
                        swal('Error', 'No se pudo cargar', 'error');
                    });
                }
            }
        });
    </script>
@endsection
@section('css')
    <style>
        .control-label {
            font-weight: bold;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">

@endsection