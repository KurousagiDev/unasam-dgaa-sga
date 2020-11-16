@extends('layouts.certificados.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
           Certificados emitidos - Posgrado
        </q-toolbar-title>
    </div>
    <q-space></q-space>
@endsection
@section('content')
    <q-card>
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
                        <th>Número</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($certificados as $certificado)

                        <tr>
                            <td>{{$certificado->alumnopg->codigo}}</td>
                            <td>{{$certificado->alumnopg->persona->nombre_completo}}</td>
                            <td>{{sprintf('%04d',$certificado->numero)}}</td>
                            <td class="text-center">
                                <form action="/certificaciones/certificados/{{$certificado->id}}" method="POST">
                                    {{method_field('DELETE')}}
                                    {{csrf_field()}}
                                    <q-btn type="submit" label="Eliminar" icon="close" color="red" flat></q-btn>
                                    <q-btn flat label="Ver" icon="print" color="primary" type="a" target="_blank"
                                           href="/certificaciones/certificados/{{$certificado->id}}"></q-btn>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </q-card>
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',

        });
    </script>
@endsection