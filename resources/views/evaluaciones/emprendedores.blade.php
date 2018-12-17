@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h2 class="page-header text-overflow">Encuesta
        <small>Estudiantes emprendedores</small>
    </h2>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Por favor complete la siguiente encuesta</h3>
                </div>
                <form action="{{route('evaluaciones.emprendedores.store')}}" method="POST">
                    {{csrf_field()}}
                    <div class="panel-body">
                        <p class="text-thin text-lg">
                            1. ¿Usted participó o participa en algún proyecto de emprendimiento?
                        </p>
                        <div class="row">
                            <div class="col-md-2 col-xs-6">
                                <input type="radio" class="form-control labelauty" id="emprendedor1" name="emprendedor"
                                       data-labelauty="Sí" style="display: inline;"
                                       v-model="emprendedor" value="1">

                            </div>
                            <div class="col-md-2 col-xs-6">
                                <input type="radio" class="form-control labelauty" id="emprendedor0" name="emprendedor"
                                       data-labelauty="No"
                                       v-model="emprendedor" value="0" selected>
                            </div>
                        </div>
                        <hr v-if="emprendedor == 1">
                        <p class="text-thin text-lg" v-if="emprendedor == 1">
                            2.	¿En qué año realizó el proyecto de emprendimiento?
                        </p>
                        <div class="row" v-if="emprendedor == 1">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <input type="number" min="1000" max="9999" class="form-control" id="anio_proyecto" name="anio_proyecto" v-model="anio_proyecto">
                                </div>
                            </div>
                        </div>
                        <hr v-if="emprendedor == 1">
                        <p class="text-thin text-lg" v-if="emprendedor == 1">
                            3.	¿Este proyecto fue promovido por la Universidad o por usted mismo?
                        </p>
                        <div class="row" v-show="emprendedor == 1">
                            <div class="col-md-4 col-xs-6">
                                <input type="radio" class="form-control labelauty" id="promovido_universidad1" name="promovido_universidad"
                                       data-labelauty="Promovido por la universidad"
                                       v-model="promovido_universidad" value="1">
                            </div>
                            <div class="col-md-4 col-xs-6">
                                <input type="radio" class="form-control labelauty" id="promovido_universidad0" name="promovido_universidad"
                                       data-labelauty="Promovido por mí"
                                       v-model="promovido_universidad" value="0" selected>
                            </div>
                        </div> <hr v-if="emprendedor == 1">
                        <p class="text-thin text-lg" v-if="emprendedor == 1">
                            4.	¿Continúa ejecutando este proyecto?
                        </p>
                        <div class="row" v-show="emprendedor == 1">
                            <div class="col-md-2 col-xs-6">
                                <input type="radio" class="form-control labelauty" id="proyecto_continua1" name="proyecto_continua"
                                       data-labelauty="Sí"
                                       v-model="proyecto_continua" value="1" selected>

                            </div>
                            <div class="col-md-2 col-xs-6">
                                <input type="radio" class="form-control labelauty" id="proyecto_continua0" name="proyecto_continua"
                                       data-labelauty="No"
                                       v-model="proyecto_continua" value="0">
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-bordered-primary btn-hover-primary pull-right">
                                    <i class="ti-save"></i> Guardar mi respuesta
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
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
    <script>
        new Vue({
            el: "#app",
            data: {
                emprendedor: 0,
                anio_proyecto: 2015,
                promovido_universidad: 0,
                proyecto_continua: 1
            }
        });
    </script>
@endsection
