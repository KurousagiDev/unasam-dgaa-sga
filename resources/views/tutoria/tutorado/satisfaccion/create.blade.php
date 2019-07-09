@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Ficha de satisfacción de tutoría
            <div class="text-subtitle2 text-weight-light">
                {{utf8_encode($tutorado->alumno->NombreCompleto)}}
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
            <input type="hidden" id="ruta_create"
                   value="{{route('api.tutoria.tutorado.satisfaccion.create', $tutorado)}}">
            <div class="text-body1">Seleccione la respuesta apropiada a cada una de las siguientes preguntas:</div>

            <div class="row q-col-gutter-md">
                <div class="col-md-6 col-xs-12">
                    <q-field borderless label="Facultad" stack-label>
                        <template v-slot:control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$tutorado->alumno->escuela->facultad->nombre}}</div>
                        </template>
                    </q-field>
                </div>
                <div class="col-md-6 col-xs-12">
                    <q-field borderless label="Escuela" stack-label>
                        <template v-slot:control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$tutorado->alumno->escuela->nombre}}</div>
                        </template>
                    </q-field>
                </div>
                <div class="col-md-6 col-xs-12">
                    <q-field borderless label="Tutor" stack-label>
                        <template v-slot:control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$tutorado->tutor->trabajador->NombreCompleto}}</div>
                        </template>
                    </q-field>
                </div>
            </div>
        </q-card-section>
        <q-card-section>
            <div class="row q-col-gutter-md" v-for="pregunta in encuesta.preguntas">
                <div class="col-md-12 col-xs-12 q-mt-md">
                    <div class="text-subtitle1 text-weight-bold">@{{ pregunta.nombre }}</div>
                </div>
                <div v-for="valoracion in pregunta.valoraciones">
                    <q-radio v-model="pregunta.valoracion_id" :val="valoracion.id"
                             :label="valoracion.nombre"></q-radio>
                </div>
            </div>
        </q-card-section>
        <q-card-actions align="center">
            <q-btn color="primary" icon="save" label="Guardar encuesta" flat></q-btn>
        </q-card-actions>
    </q-card>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                encuesta: {
                    nombre: '',
                    preguntas: []
                },
                respuestas: [],
                loading: false
            },
            mounted: function () {
                this.obtenerDatos();
            },
            created: function () {
                this.ruta_create = $("#ruta_create").val();
            },
            methods: {
                obtenerDatos: function () {
                    this.$http.get(this.ruta_create).then(function (response) {
                        this.encuesta = response.data.encuesta;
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