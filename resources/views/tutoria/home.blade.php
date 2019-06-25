@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-12 text-center">
        <q-toolbar-title>
            SISTEMA DE TUTORÍA UNASAM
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