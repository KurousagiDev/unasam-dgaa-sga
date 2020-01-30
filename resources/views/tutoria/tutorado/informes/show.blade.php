@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Informes del docente tutor
            <div class="text-subtitle2 text-weight-light">
                {{utf8_encode($tutorado->alumno->NombreCompleto)}}
            </div>
        </q-toolbar-title>
    </div>
    <q-space></q-space>
    <form action="" method="get" target="_blank">
        <q-btn icon="print" flat type="submit">
            <q-tooltip anchor="center left" self="center right">Imprimir</q-tooltip>
        </q-btn>
        <input type="hidden" name="pdf" value="1">
    </form>
@endsection
@section('content')
    <q-card>
        <q-card-section>
            <div class="text-h6">Datos generales</div>
        </q-card-section>
        <q-card-section>
            <div class="row q-col-gutter-md">
                <div class="col-xs-12 col-md-4">
                    <q-field label="Facultad" stack-label>
                        <template v-slot:control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$tutorado->alumno->escuela->facultad->nombre}}</div>
                        </template>
                    </q-field>
                </div>
                <div class="col-xs-12 col-md-4">
                    <q-field label="Escuela" stack-label>
                        <template v-slot:control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$tutorado->alumno->escuela->nombre}}</div>
                        </template>
                    </q-field>
                </div>
            </div>
            <div class="row q-col-gutter-md q-mt-xs">
                <div class="col-xs-12 col-md-6">
                    <q-field label="Nombre del estudiante" stack-label>
                        <template v-slot:control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$tutorado->alumno->NombreCompleto}}</div>
                        </template>
                    </q-field>
                </div>
                <div class="col-xs-12 col-md-6">
                    <q-field label="Nombre del tutor" stack-label>
                        <template v-slot:control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$tutorado->tutor->trabajador->NombreCompleto}}</div>
                        </template>
                    </q-field>
                </div>
            </div>
        </q-card-section>
        <q-card-section>
            <div class="text-h6">Situación del estudiante</div>
            <div class="text-body1">1. ¿Qué dificultades ha presentado el estudiante?</div>
        </q-card-section>
        <q-card-section>
            <div class="row q-col-gutter-md">
                <div class="col-xs-12 col-md-6">
                    <q-list bordered separator>
                        @foreach($informe->dificultades as $dificultad)
                            <q-item tag="label" v-ripple>
                                <q-item-section>
                                    <q-item-label>{{ utf8_encode($dificultad->nombre) }}</q-item-label>
                                </q-item-section>
                            </q-item>
                        @endforeach
                    </q-list>
                </div>
            </div>
        </q-card-section>
        <q-card-section>
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <div class="col-xs-12 col-md-4">
                        <q-field label="Otros" stack-label>
                            <template v-slot:control>
                                <div class="self-center full-width no-outline"
                                     tabindex="0">{{$informe->otros}}</div>
                            </template>
                        </q-field>
                    </div>
                </div>
            </div>
        </q-card-section>
        <q-card-section>
            <div class="text-body1">2. Recomendaciones</div>
        </q-card-section>
        <q-card-section>
            <div class="row q-col-gutter-md">
                <div class="col-md-12 col-xs-12">
                    <q-field label="Recomendaciones" stack-label>
                        <template v-slot:control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$informe->recomendaciones}}</div>
                        </template>
                    </q-field>
                </div>
            </div>
        </q-card-section>
    </q-card>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                loading: false,
                seguimiento: {
                    numero_sesion: 0
                },
                derivado_bienestar: false,
                derivado_director_escuela: false
            }
        })
    </script>
@endsection