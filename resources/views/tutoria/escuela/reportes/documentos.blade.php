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
        <div class="col-md-4 col-xs-12">
            <q-card square :flat="$q.screen.lt.md">
                <q-card-section>
                    <div class="text-body1">Alumnos</div>
                    <q-input v-model="filtro" label="Filtro"></q-input>
                </q-card-section>
                <q-list>
                    <q-item v-for="alumno in alumnos">
                        @{{ alumno.nombre_completo }}
                    </q-item>
                </q-list>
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
                loading: false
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
                }
            }
        });
    </script>
@endsection