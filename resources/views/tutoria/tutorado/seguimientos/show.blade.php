@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Ficha de seguimiento de tutoría por sesión
            <div class="text-subtitle2 text-weight-light">
                {{utf8_encode($tutorado->alumno->NombreCompleto)}}, Sesión: {{$seguimiento->numero_sesion}}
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
            <div class="row q-gutter-md">
                <div class="col-md-4">
                    <q-field label="Nombre del tutorado" stack-label>
                        <template v-slot:control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$tutorado->alumno->NombreCompleto}}</div>
                        </template>
                    </q-field>
                </div>
                <div class="col-md-4">
                    <q-field label="Nombre del tutor" stack-label>
                        <template v-slot:control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$tutorado->tutor->trabajador->NombreCompleto}}</div>
                        </template>
                    </q-field>
                </div>
            </div>
            <div class="row q-gutter-md">
                <div class="col-md-4">
                    <q-field label="Número de sesión" stack-label>
                        <template v-slot:control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$seguimiento->numero_sesion}}</div>
                        </template>
                    </q-field>
                </div>
                <div class="col-md-4">
                    <q-field label="Fecha" stack-label>
                        <template v-slot:control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{--\Carbon\Carbon::parse($seguimiento->created_at)->format('d/m/Y')--}}</div>
                        </template>
                    </q-field>
                </div>
            </div>
        </q-card-section>
        <q-card-section>
            <div class="text-h6">Temas o problemas que se trataron en la sesión</div>
        </q-card-section>
        <q-card-section>
            <div class="row q-col-gutter-md">
                <div class="col-md-6">
                    <q-field label="Académicos" stack-label>
                        <template #control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$seguimiento->problemas_academicos}}</div>
                        </template>
                    </q-field>
                </div>
                <div class="col-md-6">
                    <q-field label="Personales" stack-label>
                        <template #control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$seguimiento->problemas_personales}}</div>
                        </template>
                    </q-field>
                </div>
            </div>
        </q-card-section>
        <q-card-section>
            <div class="text-h6">Acuerdos y/o soluciones resultantes la sesión</div>
        </q-card-section>
        <q-card-section>
            <div class="row q-col-gutter-md">
                <div class="col-md-6">
                    <q-field label="Académicos" stack-label>
                        <template #control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$seguimiento->soluciones_academicos}}</div>
                        </template>
                    </q-field>
                </div>
                <div class="col-md-6">
                    <q-field label="Académicos" stack-label>
                        <template #control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$seguimiento->soluciones_personales}}</div>
                        </template>
                    </q-field>
                </div>
            </div>
        </q-card-section>
        <q-card-section>
            <div class="text-h6">Observaciones sobre la sesión</div>
        </q-card-section>
        <q-card-section>
            <div class="row q-col-gutter-md">
                <div class="col-md-6">
                    <q-field label="Académicos" stack-label>
                        <template #control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$seguimiento->observaciones_academicos}}</div>
                        </template>
                    </q-field>
                </div>
                <div class="col-md-6">
                    <q-field label="Académicos" stack-label>
                        <template #control>
                            <div class="self-center full-width no-outline"
                                 tabindex="0">{{$seguimiento->observaciones_personales}}</div>
                        </template>
                    </q-field>
                </div>
            </div>
        </q-card-section>
        <q-card-section>
            <div class="text-h6">Derivaciones</div>
        </q-card-section>
        <q-card-section>
            <div class="row q-col-gutter-md">
                <div class="col-md-6 col-xs-12">
                    <div class="row">
                        <div class="col-xs-6">
                            <p>({{$seguimiento->derivado_bienestar?'X':''}})Derivar a Bienestar Universitario</p>
                        </div>
                        <div class="col-xs-6">
                            <p>({{$seguimiento->derivado_director_escuela?'X':''}})Derivar a Dirección de escuela</p>
                        </div>
                    </div>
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