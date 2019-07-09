@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Ficha de seguimiento de tutoría por sesión
            <div class="text-subtitle2 text-weight-light">
                {{utf8_encode($tutorado->alumno->NombreCompleto)}}
            </div>
        </q-toolbar-title>
    </div>
    <q-space></q-space>
    <q-toolbar-title class="text-right">
        {{$tutorado->tutor->semestre}}
    </q-toolbar-title>
    <q-btn icon="print" flat dense></q-btn>
@endsection
@section('content')
    <q-card>
        <form method="POST" action="{{route('tutoria.tutorado.informes.store', $tutorado)}}">
            {{csrf_field()}}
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
                        <q-list bordered separator dense>
                            @foreach($dificultades as $dificultad)
                                <q-item tag="label" v-ripple>
                                    <q-item-section side top>
                                        <q-checkbox v-model="informe.dificultades" val="{{$dificultad->id}}"></q-checkbox>
                                    </q-item-section>
                                    <q-item-section>
                                        <q-item-label>{{ $dificultad->nombre }}</q-item-label>
                                    </q-item-section>
                                </q-item>
                            @endforeach
                        </q-list>
                    </div>
                </div>
                <div class="row q-col-gutter-md q-mt-md">
                    <div class="col-md-12 col-xs-12">
                        <input type="hidden" v-model="informe.dificultades" name="dificultades">
                        <q-input v-model="informe.otros" name="otros" filled
                                 type="textarea" label="Otros"></q-input>
                    </div>
                </div>
            </q-card-section>
            <q-card-section>
                <div class="text-body1">2. Recomendaciones</div>
            </q-card-section>
            <q-card-section>
                <div class="row q-col-gutter-md">
                    <div class="col-md-12 col-xs-12">
                        <q-input v-model="informe.recomendaciones" name="recomendaciones" filled
                                 type="textarea" label="Recomendaciones"></q-input>
                    </div>
                </div>
            </q-card-section>
            <q-card-actions align="center">
                <q-btn type="submit" :loading="loading" flat icon="save" color="primary"
                       label="Guardar informe"></q-btn>
            </q-card-actions>
            <q-inner-loading :showing="loading">
                <q-spinner size="50px" color="primary"></q-spinner>
            </q-inner-loading>
        </form>
    </q-card>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                loading: false,
                informe: {
                    dificultades: [],
                    recomendaciones: '',
                    otros: ''
                },
                recomendaciones: ''
            }
        })
    </script>
@endsection