@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h2 class="page-header text-overflow">Encuesta</h2>
    <p class="text-light">FICHA SOCIOECONÓMICA</p>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app2">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Por favor complete la siguiente encuesta</h3>
                </div>
                <form action="{{route('evaluaciones.tecnologias.store')}}" method="POST">
                    {{csrf_field()}}
                    <div class="panel-body">
                        <p class="text-thin text-lg">
                            1. Marque las opciones con las que cuenta en casa
                        </p>
                        <div class="row">
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="pc" name="pc"
                                       data-labelauty="Computadora de escritorio"
                                       v-model="pc" value="1" {{$tecnologia->pc?'checked':''}}>

                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="laptop" name="laptop"
                                       data-labelauty="Laptop"
                                       value="1" {{$tecnologia->laptop?'checked':''}}>
                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="smartphone" name="smartphone"
                                       data-labelauty="Smartphone"
                                       value="1" {{$tecnologia->smartphone?'checked':''}}>
                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="internet" name="internet"
                                       data-labelauty="Internet"
                                       value="1" {{$tecnologia->internet?'checked':''}}>
                            </div>
                        </div>
                        <hr>
                        <p class="text-thin text-lg">
                            2. ¿Cúal considera usted que es su dominio del uso de tecnologías de información?
                        </p>
                        <div class="row">
                            <div class="col-md-4">
                                <select name="nivel" id="nivel" class="form-control">
                                    <option value="5" {{$tecnologia->nivel === 5?'selected':''}}>Muy alto</option>
                                    <option value="4" {{$tecnologia->nivel === 4?'selected':''}}>Alto</option>
                                    <option value="3" {{$tecnologia->nivel === 3?'selected':''}}>Regular</option>
                                    <option value="2" {{$tecnologia->nivel === 2?'selected':''}}>Malo</option>
                                    <option value="1" {{$tecnologia->nivel === 1?'selected':''}}>Muy malo</option>
                                </select>
                            </div>
                        </div>
                        <hr>
                        <p class="text-thin text-lg">
                            3. ¿Usted presenta algún tipo de discapacidad que limite el desarrollo de su aprendizaje en la carrera profesional que viene estudiando?
                        </p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="text" value="{{utf8_encode($tecnologia->discapacidad)}}" class="form-control" id="discapacidad" name="discapacidad" required v-model="departamento">
                                </div>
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

        input.labelauty + label {
            display: block !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                ocupacion: 'otro'
            }
        });
    </script>
@endsection
