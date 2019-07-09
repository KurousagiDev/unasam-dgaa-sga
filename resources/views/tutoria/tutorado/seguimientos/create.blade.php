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
        <form method="POST" action="{{route('tutoria.tutorado.seguimientos.store', $tutorado)}}">
            {{csrf_field()}}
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
                                     tabindex="0">{{$numero}}</div>
                            </template>
                        </q-field>
                        <input type="hidden" value="{{$numero}}" name="numero_sesion">
                    </div>
                    <div class="col-md-4">
                        <q-input type="date" label="Fecha" readonly value="{{\Carbon\Carbon::now()->toDateString()}}">
                        </q-input>
                    </div>
                </div>
            </q-card-section>
            <q-card-section>
                <div class="text-h6">Temas o problemas que se trataron en la sesión</div>
            </q-card-section>
            <q-card-section>
                <div class="row q-col-gutter-md">
                    <div class="col-md-6">
                        <q-input v-model="seguimiento.problemas_academicos" name="problemas_academicos" filled
                                 type="textarea" label="Académicos"></q-input>
                    </div>
                    <div class="col-md-6">
                        <q-input v-model="seguimiento.problemas_personales" name="problemas_personales" filled
                                 type="textarea" label="Personales"></q-input>
                    </div>
                </div>
            </q-card-section>
            <q-card-section>
                <div class="text-h6">Acuerdos y/o soluciones resultantes la sesión</div>
            </q-card-section>
            <q-card-section>
                <div class="row q-col-gutter-md">
                    <div class="col-md-6">
                        <q-input v-model="seguimiento.soluciones_academicos" name="soluciones_academicos" filled
                                 type="textarea" label="Académicos"></q-input>
                    </div>
                    <div class="col-md-6">
                        <q-input v-model="seguimiento.soluciones_personales" name="soluciones_personales" filled
                                 type="textarea" label="Personales"></q-input>
                    </div>
                </div>
            </q-card-section>
            <q-card-section>
                <div class="text-h6">Observaciones sobre la sesión</div>
            </q-card-section>
            <q-card-section>
                <div class="row q-col-gutter-md">
                    <div class="col-md-6">
                        <q-input v-model="seguimiento.observaciones_academicos" name="observaciones_academicos" filled
                                 type="textarea" label="Académicos"></q-input>
                    </div>
                    <div class="col-md-6">
                        <q-input v-model="seguimiento.observaciones_personales" name="observaciones_personales" filled
                                 type="textarea" label="Personales"></q-input>
                    </div>
                </div>
            </q-card-section>
            <q-card-section>
                <div class="text-h6">Derivaciones</div>
            </q-card-section>
            <q-card-section>
                <div class="row q-col-gutter-md">
                    <div class="col-md-6 col-xs-12">
                        <q-list bordered separator>
                            <q-item tag="label" v-ripple>
                                <q-item-section side top>
                                    <q-checkbox v-model="derivado_bienestar"></q-checkbox>
                                    <input type="hidden" name="derivado_bienestar" v-model="derivado_bienestar">
                                </q-item-section>
                                <q-item-section>
                                    <q-item-label>Derivar a Bienestar Universitario</q-item-label>
                                </q-item-section>
                            </q-item>
                            <q-item tag="label" v-ripple>
                                <q-item-section side top>
                                    <q-checkbox v-model="derivado_director_escuela"></q-checkbox>
                                    <input type="hidden" name="derivado_director_escuela" v-model="derivado_director_escuela">
                                </q-item-section>
                                <q-item-section>
                                    <q-item-label>Derivar a Dirección de escuela</q-item-label>
                                </q-item-section>
                            </q-item>
                        </q-list>
                    </div>
                </div>
            </q-card-section>
            <q-card-actions align="center">
                <q-btn type="submit" :loading="loading" flat icon="save" color="primary"
                       label="Guardar seguimiento"></q-btn>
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
                seguimiento: {
                    numero_sesion: 0
                },
                derivado_bienestar: false,
                derivado_director_escuela: false
            }
        })
    </script>
@endsection