@extends('certificados::layouts.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            CERTIFICADO DE ESTUDIOS N° CP{{substr(config('settings.anio'), -2)}} - {{sprintf('%04d',$numero)}}
        </q-toolbar-title>
    </div>
    <q-space></q-space>
@endsection
@section('content')
    <q-card>
        <q-card-actions align="end">
            <q-input outlined name="numero" v-model="numero"></q-input>
            <q-btn size="sm" type="a" @click="loading = true" :loading="loading" :href="'/certificaciones/alumnos/{{$alumno->id}}/posgrado/imprimir?numero='+numero+'&con_dni='+con_dni" label="Emitir certificado" color="primary" flat icon="print"></q-btn>
            <q-checkbox v-model="con_dni" label="Con DNI" color="primary" class="q-ma-sm"></q-checkbox>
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
                        @foreach($cursos->where('condicion', 'A') as $curso)
                            <tr>
                                <td class="text-center">{{$curso->codigo}}</td>
                                <td>{{$curso->nombre}}</td>
                                <td class="text-center">{{$curso->ciclo->romano}}</td>
                                <td class="text-center">{{$curso->numero_creditos}}</td>
                                <td class="text-center">{{$curso->promedio_final}}</td>
                                <td class="text-center">{{$curso->semestre}}</td>
                                <td></td>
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
                    <p><b>{{$resumen->creditos_obligatorios_aprobados + $resumen->creditos_electivos_aprobados}}</b></p>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <p><b>PROMEDIO PONDERADO DE CURSOS APROBADOS:</b></p>
                </div>
                <div class="col-1">
                    <p><b>{{sprintf('%.2f',$resumen->promedio_ponderado)}}</b></p>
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
                activo: true,
                loading: false,
                con_dni: false,
                numero: '{{$numero}}'
            },
            mounted: function(){
            }
        });
    </script>
@endsection