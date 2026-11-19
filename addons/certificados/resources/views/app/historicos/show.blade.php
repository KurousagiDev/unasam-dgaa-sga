@extends('certificados::layouts.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            CERTIFICADO DE ESTUDIOS N° C{{ $anio }} - {{ sprintf('%04d', $numero) }}
        </q-toolbar-title>
    </div>
    <q-space></q-space>
@endsection
@section('content')
    <q-card>
        <q-card-section>
            <div class="row q-col-gutter-md">
                <div class="col-8">
                    <div><b>{{ $alumno->NombreCompleto }}</b></div>
                    <div class="text-caption">{{ $alumno->alumno }} — {{ $alumno->escuela ? $alumno->escuela->nombre : '' }}</div>
                    <div class="text-caption">Plan de estudios: {{ $curricula }}</div>
                    <div class="text-caption">Folio histórico: {{ $numero_historico }}</div>
                    <div class="text-caption">Nuevo número: C{{ $anio }} - {{ sprintf('%04d', $numero) }}</div>
                    @if ($fecha_emision)
                        <div class="text-caption">Emisión original: {{ \Carbon\Carbon::parse($fecha_emision)->format('d/m/Y') }}</div>
                    @endif
                </div>
                <div class="col-4 text-right">
                    <q-checkbox v-model="con_dni" label="Con DNI" color="primary" class="q-ma-sm"></q-checkbox>
                    <q-btn size="sm" type="a" target="_blank" color="grey-8" flat icon="visibility" label="Vista previa"
                           :href="'{{ route('certificados.historicos.vista_previa', ['numero' => $numero_historico, 'alumno' => $alumno->alumno]) }}?con_dni=' + con_dni"></q-btn>
                    <q-btn size="sm" type="a" target="_blank" color="primary" flat icon="print" label="Reimprimir"
                           :href="'{{ route('certificados.historicos.imprimir', ['numero' => $numero_historico, 'alumno' => $alumno->alumno]) }}?con_dni=' + con_dni"></q-btn>
                    <q-btn size="sm" type="a" flat icon="arrow_back" label="Volver"
                           href="{{ route('certificados.historicos.index') }}"></q-btn>
                </div>
            </div>
        </q-card-section>
        <q-separator></q-separator>
        <q-card-section>
            <div class="q-markup-table q-table--flat q-table--bordered q-table__container q-table--dense q-table--vertical-separator">
                <div class="q-table__top relative-position row items-center">
                    <div class="q-table__control">
                        <div class="q-table__title">
                            Cursos ({{ $cursos->count() }})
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
                            @foreach ($cursos as $curso)
                                <tr>
                                    <td class="text-center">{{ $curso->curso }} <small>{{ $curso->curricula }}</small></td>
                                    <td>{{ $curso->nombre }} @if($curso->descripcion)<small class="text-muted">{{ $curso->descripcion }}</small>@endif</td>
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
                    <p><b>{{ sprintf('%.2f', $cursos->sum('valor_con_peso') / ($cursos->sum('numerocreditos') > 0 ? $cursos->sum('numerocreditos') : 1)) }}</b></p>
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
                con_dni: false,
            },
        });
    </script>
@endsection
