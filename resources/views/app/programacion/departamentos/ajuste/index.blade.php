@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Ajuste de carga - ' . $departamento->nombre)

@section('title')
    <h1 class="page-header text-overflow">Ajuste de carga - {{$departamento->nombre}}</h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-primary panel-bordered-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Listado de cursos
                    </h3>
                </div>
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                cursos: []
            },
            ready: function () {
                this.fetchCursos('{{$departamento->nombre}}');
            },
            methods: {
                fetchCursos: function (departamento) {
                    this.$http.get('/departamento/' + departamento + '/cursos').then(function (response) {
                        this.cursos = response.data.cursos;
                    });
                }
            }
        });
    </script>
@endsection