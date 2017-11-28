@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Comenzar una nueva evaluación</h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary">

                <div class="panel-body">
                    <h3 class="text-center">
                        {{utf8_encode($evaluacion->titulo)}}
                    </h3>
                    <hr>
                    <div class="row">
                        {!! utf8_encode($evaluacion->descripcion) !!}
                    </div>
                    <hr>
                    <h4>
                       Atención
                    </h4>
                    <h5>Usted dispondrá de 24 horas para realizar el examen desde que haga click en el botón Comenzar evaluación</h5>
                    <div class="row">
                        <div class="col-md-6">

                        </div>
                        <div class="col-md-6">
                            <form action="{{route('evaluaciones.progreso.store')}}" method="POST">
                                {{csrf_field()}}
                                <input type="hidden" name="evaluacion" value="{{$evaluacion->id}}">
                                <button class="btn btn-bordered-primary btn-hover-primary pull-right" type="submit">
                                    <i class="ti-pencil-alt"></i> Comenzar evaluación
                                </button>
                            </form>
                        </div>
                    </div>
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

@endsection
