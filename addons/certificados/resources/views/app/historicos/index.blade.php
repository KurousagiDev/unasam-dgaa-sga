@extends('certificados::layouts.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Reimpresión de certificados históricos
        </q-toolbar-title>
    </div>
    <q-space></q-space>
@endsection
@section('content')
    <q-card>
        <q-card-section>
            <form action="{{ route('certificados.historicos.index') }}" method="get">
                <div class="row q-col-gutter-sm items-center">
                    <div class="col-10">
                        <q-input type="text" name="q" class="form-control" placeholder="Número, código, nombres, apellidos o DNI..."
                                 minlength="3" v-model="criterio" dense outlined square></q-input>
                    </div>
                    <div class="col-2">
                        <q-btn type="submit" label="Buscar" icon="search" flat color="primary"></q-btn>
                    </div>
                </div>
            </form>
        </q-card-section>
        @if ($criterio !== '' && count($resultados) === 0)
            <q-separator></q-separator>
            <q-card-section>
                <div class="text-grey">No se encontraron certificados históricos para “{{ $criterio }}”.</div>
            </q-card-section>
        @endif
        @if (count($resultados) > 0)
            <q-separator></q-separator>
            <div class="q-markup-table q-table--flat q-table--bordered q-table__container q-table--dense q-table--vertical-separator">
                <div class="q-table__top relative-position row items-center">
                    <div class="q-table__control">
                        <div class="q-table__title">
                            Resultados ({{ count($resultados) }})
                        </div>
                    </div>
                </div>
                <div class="q-table__middle scroll">
                    <table class="q-table">
                        <thead>
                            <tr>
                                <th>Número</th>
                                <th>Código</th>
                                <th>Alumno</th>
                                <th>DNI</th>
                                <th>Escuela</th>
                                <th>Currícula</th>
                                <th>Fecha emisión</th>
                                <th class="text-center">Cursos</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($resultados as $resultado)
                                <tr>
                                    <td>{{ $resultado->numero }}</td>
                                    <td>{{ $resultado->alumno }}</td>
                                    <td>{{ $resultado->nombre_completo }}</td>
                                    <td>{{ $resultado->dni }}</td>
                                    <td>{{ $resultado->escuela_nombre ?: $resultado->escuela }}</td>
                                    <td>{{ $resultado->curricula }}</td>
                                    <td>{{ $resultado->fecha_emision ? \Carbon\Carbon::parse($resultado->fecha_emision)->format('d/m/Y') : '' }}</td>
                                    <td class="text-center">{{ $resultado->cursos }}</td>
                                    <td class="text-center">
                                        <q-btn flat label="Ver" icon="visibility" color="primary" type="a"
                                               href="{{ route('certificados.historicos.show', ['numero' => $resultado->numero, 'alumno' => $resultado->alumno]) }}"></q-btn>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </q-card>
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                criterio: '{{ $criterio }}',
            },
        });
    </script>
@endsection
