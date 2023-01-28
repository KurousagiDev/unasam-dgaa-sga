@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Índice de evaluaciones</h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
        @foreach($evaluaciones->whereLoose('id', 3) as $evaluacion)
            <div class="col-md-4">
                <div class="panel">
                    <div class="panel-body text-center bg-{{$evaluacion->motivo?$evaluacion->motivo:'info'}}">
                        <h4 class="mar-n">{{utf8_encode($evaluacion->titulo)}}</h4>

                        <p class="text-sm"></p>
                        <ul class="list-unstyled text-center pad-top mar-no row">
                            <li class="col-xs-6">
                                <span class="text-lg text-semibold">{{$evaluacion->preguntas()->count()}}</span>

                                <p class="text-sm mar-no">Preguntas</p>
                            </li>
                            <li class="col-xs-6">
                                <span class="text-lg text-semibold">{{$evaluacion->progresos()->count()}}</span>

                                <p class="text-sm mar-no">Respuestas</p>
                            </li>
                        </ul>
                    </div>
                    <div class="list-group">
                        @if(user()->administrador())
                            <a class="list-group-item" href="#"><i class="ti-pencil-alt pull-right"></i> Modificar
                                evaluación</a>
                            <a class="list-group-item" href="#"><i class="ti-ruler-pencil pull-right"></i> Modificar
                                preguntas</a>
                            <a class="list-group-item" href="{{route('evaluaciones.evaluacion.show', ['evaluacion' => $evaluacion->id])}}"><i class="ti-search pull-right"></i> Ver resultados</a>
                        @endif
                        <a class="list-group-item list-group-item-primary"
                           href="{{route('evaluaciones.progreso.create', ['evaluacion' => $evaluacion->id])}}"><i
                                    class="ti-check pull-right"></i> Comenzar evaluación</a>
                    </div>
                </div>
                <!--===================================================-->

            </div>
        @endforeach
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
