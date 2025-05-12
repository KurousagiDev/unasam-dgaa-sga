@extends('certificados::layouts.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Búsqueda de estudiantes - Pregrado
        </q-toolbar-title>
    </div>
    <q-space></q-space>
@endsection
@section('content')
    <q-card>
        <q-card-section>
            <form action="/certificaciones/alumnos" method="get">
                <div class="row">
                    <div class="col-2">
                        <input type="hidden" name="a" v-model="activo">
                        <label class="form-checkbox form-icon active">Solo alumnos activos
                            <q-checkbox type="checkbox" class="form-control" checked value="true" v-model="activo"></q-checkbox>
                        </label>
                    </div>
                    <div class="col-8">
                        <q-input type="text" name="q" class="form-control input-lg" placeholder="Buscar..."
                                 minlength="4" v-model="criterio" dense outlined square></q-input>
                    </div>
                    <div class="col-2">
                        <q-btn type="submit" label="Buscar" icon="search" class="btn btn-default btn-lg btn-labeled"
                               type="button" flat color="primary">
                        </q-btn>
                    </div>

                </div>
            </form>
        </q-card-section>
        @if (count($resultados) > 0)
            <q-separator></q-separator>
            <div class="q-markup-table q-table--flat q-table--bordered q-table__container q-table--dense q-table--vertical-separator">
                <div class="q-table__top relative-position row items-center">
                    <div class="q-table__control">
                        <div class="q-table__title">
                            Resultados
                        </div>
                    </div>
                </div>
                <div class="q-table__middle scroll">
                    <table class="q-table">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Alumno</th>
                                <th>Escuela</th>
                                <th>Emitir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($resultados as $resultado)
                                <tr>
                                    <td>{{ $resultado->alumno }}</td>
                                    <td>{{ $resultado->NombreCompleto }}</td>
                                    <td>{{ $resultado->escuela->nombre }}</td>
                                    <td class="text-center">
                                        <q-btn flat label="Emitir" icon="print" color="primary" type="a" target="_blank"
                                               href="/certificaciones/alumnos/{{ $resultado->alumno }}/certificado"></q-btn>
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
                activo: true,
            },
            mounted: function() {
                this.activo = ('{{ $activos }}' == '1' ? true : false);
            },
        });
    </script>
@endsection
