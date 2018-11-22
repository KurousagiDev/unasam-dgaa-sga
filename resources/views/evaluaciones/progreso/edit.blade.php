@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h2 class="page-header text-overflow">Evaluación
        <small>{{$progreso->evaluacion->titulo}}</small>
    </h2>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Pregunta N° {{$numero_pregunta + 1}}</h3>
                </div>
                <form action="{{route('evaluaciones.progreso.update', [$progreso])}}" method="POST">
                    <div class="panel-body">
                        <p class="text-thin text-lg">
                            {!! utf8_encode($pregunta->descripcion) !!}
                        </p>
                        <hr>
                        <div class="row">
                            @foreach($pregunta->alternativas->shuffle() as $key=>$alternativa)
                                <input type="radio" class="labelauty" name="alternativa_id" value="{{$alternativa->id}}"
                                       required {{$respuesta==$alternativa->id?'checked':''}}
                                       data-labelauty="{{chr(64 + $key+1)}}) {{utf8_encode($alternativa->descripcion)}}">
                            @endforeach
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            {{csrf_field()}}
                            {{method_field('PUT')}}
                            <div class="col-md-6">
                                @if($numero_pregunta>0)
                                    <a href="{{route('evaluaciones.progreso.edit', [$progreso, 'pregunta' => $numero_pregunta-1])}}"
                                       class="btn btn-bordered-danger btn-hover-danger">
                                        <i class="ti-arrow-left"></i> Anterior</a>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <input type="hidden" name="pregunta_id" value={{$numero_pregunta}}>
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

@endsection
