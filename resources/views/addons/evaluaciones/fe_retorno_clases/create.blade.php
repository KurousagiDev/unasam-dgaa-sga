@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h2 class="page-header text-overflow">Encuesta</h2>
    <p class="text-light">ENCUESTA A LOS ESTUDIANTES PARA LA ENTREGA DE DATOS MÓVILES</p>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">ENCUESTA A LOS ESTUDIANTES PARA LA ENTREGA DE DATOS MÓVILES</h3>
                </div>
                <form action="{{route('evaluaciones.fe_retorno_clases.store')}}" method="POST">
                    {{csrf_field()}}
                    <div class="panel-body" id="panel" data-target="#panel">
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-thin text-lg">
                                    INSTRUCCIONES
                                </p>
                                <p>
                                    Ingrese en los siguientes campos la ubicación en la que se encuentra ACTUALMENTE
                                    recibiendo sus clases, use datos precisos y reales. Gracias.
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mar-top">
                                <b>1. ¿Para el semestre 2022-1, te gustaría que las clases sean?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <select name="tipo_clases" id="tipo_clases" v-model="tipo_clases" class="form-control">
                                        <option value="presencial">Presencial</option>
                                        <option value="no_presencial">No presencial (educación virtual)</option>
                                        <option value="semipresencial">Semipresencial</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row mar-top">
                            <div class="col-md-12">
                                <b>2. ¿Qué servicios de la universidad deberían atender de manera inmediata?</b>
                            </div>
                        </div>
                        <div class="row mar-top">
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="gimnasio" name="gimnasio"
                                       data-labelauty="Gimnasio" value="1" {{$entrega->gimnasio?'checked':''}}>
                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="biblioteca_facultades" name="biblioteca_facultades"
                                       data-labelauty="Biblioteca de las facultades" value="1" {{$entrega->biblioteca_facultades?'checked':''}}>
                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="biblioteca_central" name="biblioteca_central"
                                       data-labelauty="Biblioteca central" value="1" {{$entrega->biblioteca_central?'checked':''}}>
                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="comedor_universitario" name="comedor_universitario"
                                       data-labelauty="Comedor universitario" value="1" {{$entrega->comedor_universitario?'checked':''}}>
                            </div>
                        </div>
                        <div class="row mar-top">
                            <div class="col-xs-12">
                                <input type="text" class="form-control" name="sugerencia" value="{{$entrega->sugerencia}}">
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit"
                                        class="btn btn-bordered-primary btn-hover-primary pull-right">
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
        td, th {
            vertical-align: middle !important;
        }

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
   
@endsection
