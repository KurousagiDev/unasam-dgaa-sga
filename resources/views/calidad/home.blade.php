@extends('layouts.calidad.app')
@section('title')
    <div class="col-xs-12 text-center">
        <q-toolbar-title>
            SISTEMA DE CALIDAD UNASAM
        </q-toolbar-title>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app"
        });
    </script>
@endsection