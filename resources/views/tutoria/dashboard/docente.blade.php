@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-12 text-center">
        <q-toolbar-title>
            SISTEMA DE TUTORÍA UNASAM
        </q-toolbar-title>
    </div>
@endsection
@section('content')
    <div class="row q-col-gutter-md">
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <q-card>
                <q-card-section class="row items-center">
                    <div class="col-3">
                        <q-avatar color="blue" text-color="white" square>{{$tutorados}}</q-avatar>
                    </div>
                    <div class="col-9">
                        <div class="text-h4">Tutorados</div>
                        <div class="text-subtitle1 text-weight-thin">Tutorados en el semestre {{$semestre}}</div>
                    </div>
                </q-card-section>
                <q-separator inset></q-separator>
                <q-card-actions align="center">
                    <q-btn label="Ver tutorados" flat color="blue" type="a" href="{{route('tutoria.trabajador.tutorados.index', [user()->getId()])}}"></q-btn>
                </q-card-actions>
            </q-card>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app"
        });
    </script>
@endsection