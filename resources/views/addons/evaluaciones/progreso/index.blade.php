@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Índice de evaluaciones</h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
       <div class="col-md-12">
           <h4 class="text-light">Pendientes</h4>
       </div>
    </div>
    <div class="row">
        @foreach($progresos->whereLoose('finalizado', false) as $progreso)
            <div class="col-md-4">
                <div class="panel">
                    <div class="panel-body text-center bg-{{$progreso->evaluacion->motivo?$progreso->evaluacion->motivo:'info'}}">
                        <h4 class="mar-n">{{utf8_encode($progreso->evaluacion->titulo)}}</h4>
                        <p class="text-sm"></p>
                        <ul class="list-unstyled text-center pad-top mar-no row">
                            <li class="col-xs-6">
                                <span class="text-lg text-semibold">{{$progreso->evaluacion->preguntas()->count()}}</span>
                                <p class="text-sm mar-no">Preguntas</p>
                            </li>
                            <li class="col-xs-6">
                                <span class="text-lg text-semibold">{{$progreso->respuestas()->count()}}</span>
                                <p class="text-sm mar-no">Respuestas</p>
                            </li>
                        </ul>
                    </div>
                    <div class="list-group bg-trans">
                        <a class="list-group-item"
                           href="{{route('evaluaciones.progreso.edit', [$progreso, 'pregunta' => 0])}}"><i
                                    class="ti-pencil-alt pull-right"></i> Continuar evaluación</a>
                        <a class="list-group-item" href="#"><i class="ti-search pull-right"></i> Ver resultado</a>
                    </div>
                </div>
                <!--===================================================-->

            </div>
        @endforeach
    </div>
    <div class="row">
        <div class="col-md-12">
            <h4 class="text-light">Terminadas</h4>
        </div>
    </div>
    <div class="row">
        @foreach($progresos->whereLoose('finalizado', true) as $progreso)
            <div class="col-md-4">
                <div class="panel">
                    <div class="panel-body text-center bg-{{$progreso->evaluacion->motivo?$progreso->evaluacion->motivo:'info'}}">
                        <h4 class="mar-n">{{utf8_encode($progreso->evaluacion->titulo)}}</h4>
                        <p class="text-sm"></p>
                        <ul class="list-unstyled text-center pad-top mar-no row">
                            <li class="col-xs-6">
                                <span class="text-lg text-semibold">{{$progreso->evaluacion->preguntas()->count()}}</span>
                                <p class="text-sm mar-no">Preguntas</p>
                            </li>
                            <li class="col-xs-6">
                                <span class="text-lg text-semibold">{{$progreso->respuestas()->count()}}</span>
                                <p class="text-sm mar-no">Respuestas</p>
                            </li>
                        </ul>
                    </div>
                    <div class="list-group bg-trans">
                        <a class="list-group-item"
                           href="{{route('evaluaciones.progreso.edit', [$progreso, 'pregunta' => 0])}}"><i
                                    class="ti-pencil-alt pull-right"></i> Continuar evaluación</a>
                        <a class="list-group-item" href="#"><i class="ti-search pull-right"></i> Ver resultado</a>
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
