@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Reporte de encuestas por alumno
    </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-4 col-xs-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Filtros</h3>
                </div>
                <div class="panel-body" id="filtros" data-target="#filtros">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="semestre" class="control-label">Semestre</label>
                            <select class="form-control" id="semestre" name="semestre" v-model="semestre">
                                <option :value="semestre.Semestre" v-for="semestre in semestres">@{{semestre.Semestre}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="escuela" class="control-label">Escuela</label>
                            <select class="form-control" id="escuela" name="escuela" v-model="escuela">
                                <option :value="escuela.escuela_id" v-for="escuela in escuelas">@{{escuela.nombre}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary pull-right">
                            Buscar
                        </button>
                    </div>
                    <hr>
                </div>
            </div>
        </div>

    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        .breadcrumb {
            padding: 0;
            margin: 0;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/echarts/dist/echarts-all-english-v2.js')}}"></script>
    <script>
        $('#escuela_encuesta_index').attr('class', 'active');

        new Vue({
            el: "#app",
            data: {
                escuelas: [],
                escuela: 0,
                semestres: [],
                semestre: ''
            },
            ready: function () {
                $("#filtros").niftyOverlay();
                $("#filtros").niftyOverlay('show');
                this.$http.get('/api/escuelas').then(function (response) {
                    this.escuelas = response.data.escuelas;
                    this.escuela = response.data.escuela;
                    $("#filtros").niftyOverlay('hide');
                }).catch(function (response) {
                    swal('Error', response.data, 'error');
                    $("#filtros").niftyOverlay('hide');
                });
                this.$http.get('/api/semestres').then(function (response) {
                    this.semestres = response.data.semestres;
                    this.semestre = response.data.semestre_activo;
                    $("#filtros").niftyOverlay('hide');
                }).catch(function (response) {
                    swal('Error', response.data, 'error');
                    $("#filtros").niftyOverlay('hide');
                });
            }
        });
    </script>
@endsection
