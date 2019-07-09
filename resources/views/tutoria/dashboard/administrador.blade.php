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
        <div class="col-md-4 col-xs-6">
            <q-card>
                <div class="row items-center bg-primary" style="height: 85px;">
                    <div class="col-3">
                        <div class="vertical-middle	text-white text-center ">{{$tutores}}</div>
                    </div>
                    <div class="col-9 bg-white">
                        <div class="text-h6">Tutores</div>
                        <div class="text-subtitle1">en el semestre {{$semestre}}</div>
                    </div>
                </div>
            </q-card>
            <hr>
            <div class="row items-center" style="height: 85px;">
                <div class="col-3 bg-primary text-white">
                    <div class="text-h6">Tutores</div>
                </div>
                <div class="col">
                    <div class="text-h6">Tutores</div>
                    <div class="text-subtitle1">en el semestre {{$semestre}}</div>
                </div>
            </div>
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