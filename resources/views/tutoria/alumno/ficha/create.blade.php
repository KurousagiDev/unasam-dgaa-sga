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
        <q-form id="form_1">
            <q-card-section>
                <div class="text-h6">I. Datos generales</div>
            </q-card-section>
            <q-card-section>
                <input type="hidden" id="ruta_alumno_show"
                       value="{{route('api.tutoria.alumno.ficha.create', [$alumno])}}">
                <input type="hidden" id="ruta_alumno_store"
                       value="{{route('api.tutoria.alumno.ficha.store', [$alumno])}}">
                @include('tutoria.alumno.ficha._create._datos_generales')
            </q-card-section>
            <q-separator inset></q-separator>
            <q-card-section>
                <div class="text-h6">II. Datos personales</div>
            </q-card-section>
            <q-card-section>
                @include('tutoria.alumno.ficha._create._datos_personales')
            </q-card-section>
            <q-separator inset></q-separator>
            <q-card-section>
                <div class="text-h6">III. ¿Cómo apoya tu familia tu rol como universitario?</div>
            </q-card-section>
            <q-card-section>
                @include('tutoria.alumno.ficha._create._apoyo_familiar')
            </q-card-section>
            <q-separator inset></q-separator>
            <q-card-section>
                <div class="text-h6">IV. Hábitos de estudio</div>
            </q-card-section>
            <q-card-section>
                @include('tutoria.alumno.ficha._create._habitos_estudio')
            </q-card-section>
            <q-separator inset></q-separator>
            <q-card-section>
                <div class="text-h6">V. ¿Cuál es la razón mas importante por la que quieres estudiar?</div>
            </q-card-section>
            <q-card-section>
                @include('tutoria.alumno.ficha._create._razones_estudio')
            </q-card-section>
            <q-separator inset></q-separator>
            <q-card-section>
                <div class="text-h6">VI. ¿Qué cosas afectan tu aprendizaje?</div>
            </q-card-section>
            <q-card-section class="panel-body">
                @include('tutoria.alumno.ficha._create._riesgos_aprendizaje')
            </q-card-section>
            <q-separator inset></q-separator>
            <q-card-section>
                <div class="text-h6">VII. Principales pasatiempos</div>
            </q-card-section>
            <q-card-section class="panel-body">
                @include('tutoria.alumno.ficha._create._pasatiempos')
            </q-card-section>
            <q-separator inset></q-separator>
            <q-card-section>
                <div class="text-h6">VIII. Desarrollo personal</div>
            </q-card-section>
            <q-card-section>
                @include('tutoria.alumno.ficha._create._desarrollo_personal')
            </q-card-section>
            <q-separator></q-separator>
            <q-card-actions align="center">
                <q-btn :loading="loading" flat icon="save" color="primary" label="Guardar ficha de perfil"
                       @click="guardarFicha"></q-btn>
            </q-card-actions>
            <q-inner-loading :showing="loading">
                <q-spinner size="50px" color="primary"></q-spinner>
            </q-inner-loading>
        </q-form>
    </q-card>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                ruta_alumno_show: '',
                ruta_alumno_store: '',
                alumno: {
                    NombreCompleto: '',
                    ModalidadIngreso: 'A',
                    FechaNacimiento: '',
                    Direccion: '',
                    Telefono: '',
                    Celular: '',
                    Email: '',
                    Varon: 0,
                    escuela: {
                        facultad: {}
                    }
                },
                ficha: {
                    alumno_id: '',
                    semestre: '{{$semestre}}',
                    persona_contacto: '',
                    telefono_contacto: '',
                    hermanos: 0,
                    lugar_nacimiento: '',
                    observaciones: '',
                    familiares: [{
                        nombre_familiar: 'Padre',
                        nivel_instruccion_id: 1,
                        telefono: '',
                        idiomas: [],
                        vivo: 1
                    }],
                    apoyos_familiares: [],
                    habitos_estudio: [],
                    razones_estudio: [],
                    riesgos_aprendizaje: [],
                    pasatiempos: [],
                    desarrollos_personales: []
                },
                modalidades_ingreso: [],
                niveles: [],
                idiomas: [],
                apoyos: [],
                habitos: [],
                razones: [],
                riesgos: [],
                pasatiempos: [],
                desarrollos: [],
                loading: false
            },
            mounted: function () {
                this.obtenerDatos();
            },
            created: function () {
                this.ruta_alumno_show = $("#ruta_alumno_show").val();
                this.ruta_alumno_store = $("#ruta_alumno_store").val();
            },
            methods: {
                obtenerDatos: function () {
                    this.$http.get(this.ruta_alumno_show).then(function (response) {
                        this.alumno = response.data.alumno;
                        this.modalidades_ingreso = response.data.modalidades_ingreso;
                        this.niveles = response.data.niveles;
                        this.idiomas = response.data.idiomas;
                        this.apoyos = response.data.apoyos;
                        this.habitos = response.data.habitos;
                        this.razones = response.data.razones;
                        this.riesgos = response.data.riesgos;
                        this.pasatiempos = response.data.pasatiempos;
                        this.desarrollos = response.data.desarrollos;
                    }).catch(function () {
                        swal('Error', 'No se pudo cargar', 'error');
                    });
                },
                agregarFamiliar: function () {
                    this.ficha.familiares.push({
                        nombre_familiar: '',
                        nivel_instruccion_id: 1,
                        telefono: '',
                        idiomas: [],
                        vivo: 1
                    });
                },
                guardarFicha: function () {
                    if (!$('#form_1')[0].checkValidity()) {
                        $('<input type="submit">').hide().appendTo('#form_1').click().remove();
                        return;
                    }

                    this.loading = true;
                    this.$http.post(this.ruta_alumno_store, this.$data).then(function () {
                        this.loading = false;
                        this.$q.dialog({title: 'Completado', message: 'Ficha guardada', position: 'bottom'});
                    }).catch(function () {
                        this.loading = false;
                        this.$q.dialog({title: 'Error', message: 'No se pudo guardar', position: 'bottom'});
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