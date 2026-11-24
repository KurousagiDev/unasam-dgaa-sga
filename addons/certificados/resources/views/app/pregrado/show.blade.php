@extends('certificados::layouts.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            CERTIFICADO DE ESTUDIOS N° C{{config('settings.anio')   }} - {{ sprintf('%04d', $numero) }}
        </q-toolbar-title>
    </div>
    <q-space></q-space>
@endsection
@section('content')
    <q-card>
        <q-card-actions align="end">
            <q-input outlined name="numero" v-model="numero"></q-input>
            <q-btn type="a" @click="loading = true" :loading="loading" :href="'/certificaciones/alumnos/{{ $alumno->alumno }}/certificado/imprimir?numero=' + numero + '&con_equivalencias=' + con_equivalencias + '&con_dni=' + con_dni" label="Emitir certificado"
                   color="primary" flat icon="print"></q-btn>
            <q-space></q-space>
            @if (user()->administrador())
                <q-btn size="sm" type="a" @click="loading = true" :loading="loading" :href="'/certificaciones/alumnos/{{ $alumno->alumno }}/certificado/imprimir-digital?numero=' + numero + '&con_equivalencias=' + con_equivalencias + '&con_dni=' + con_dni"
                   label="Emitir certificado digital" color="pink" outline icon="print"></q-btn>
            @endif
            <q-btn size="sm" type="a" @click="loading = true" :loading="loading" :href="'/certificaciones/alumnos/{{ $alumno->alumno }}/certificado/imprimir?con_horas=1&numero=' + numero + '&con_equivalencias=' + con_equivalencias + '&con_dni=' + con_dni"
                    label="Emitir certificado con horas" color="indigo" outline icon="print"></q-btn>
            <q-checkbox size="sm" v-model="con_equivalencias" label="Con equivalencias" color="primary" class="q-ma-sm"></q-checkbox>
            <q-checkbox size="sm" v-model="con_dni" label="Con DNI" color="primary" class="q-ma-sm"></q-checkbox>
        </q-card-actions>
        <q-separator></q-separator>
        <q-card-section>
            <div class="q-markup-table q-table--flat q-table--bordered q-table__container q-table--dense q-table--vertical-separator">
                <div class="q-table__top relative-position row items-center">
                    <div class="q-table__control">
                        <div class="q-table__title">
                            Cursos
                        </div>
                    </div>
                </div>
                <div class="q-table__middle scroll">
                    <table class="q-table">
                        <thead>
                            <tr>
                                <th class="text-center">CÓDIGO</th>
                                <th>NOMBRE</th>
                                <th class="text-center">CIC</th>
                                <th class="text-center">CRE.</th>
                                <th>NOTA</th>
                                <th class="text-center">SEMESTRE</th>
                                <th>OBSERVACIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cursos->sortBy('ciclete') as $curso)
                                <tr>
                                    <td class="text-center">{{ $curso->curso }}</td>
                                    <td>{{ $curso->nombre }}</td>
                                    <td class="text-center">{{ $curso->ciclo }}</td>
                                    <td class="text-center">{{ $curso->numerocreditos }}</td>
                                    <td>{{ $curso->promedio }} ({{ $curso->valor }})</td>
                                    <td class="text-center">{{ $curso->semestre }}</td>
                                    <td>{{ $curso->observacion }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </q-card-section>
        <q-separator inset></q-separator>
        <q-card-section>
            <div class="row">
                <div class="col-6">
                    <p><b>TOTAL DE CRÉDITOS APROBADOS:</b></p>
                </div>
                <div class="col-1">
                    <p><b>{{ $cursos->sum('numerocreditos') }}</b></p>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <p><b>PROMEDIO PONDERADO DE CURSOS APROBADOS:</b></p>
                </div>
                <div class="col-1">
                    <p><b>{{ sprintf('%.2f', $cursos->sum('valor_con_peso') / $cursos->sum('numerocreditos')) }}</b></p>
                </div>
            </div>
        </q-card-section>
    </q-card>
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                con_equivalencias: false,
                con_dni: false,
                activo: true,
                loading: false,
                numero: '{{ $numero }}'
            },
            mounted: function() {}
        });
    </script>
@endsection
