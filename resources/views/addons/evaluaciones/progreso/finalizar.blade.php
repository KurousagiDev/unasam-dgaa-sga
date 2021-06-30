@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h2 class="page-header text-overflow">Finalizar evaluación
        <small>{{$progreso->evaluacion->titulo}}</small>
    </h2>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Finalizar evaluación</h3>
                </div>
                <form action="{{route('evaluaciones.progreso.update', [$progreso])}}" method="POST">
                    <div class="panel-body">
                        <p class="text-thin text-lg">
                            Gracias por participar de esta evaluación. <br> Para terminar haga click sobre el botón
                            <b>Finalizar evaluación</b> <br>
                            Recuerde que una vez que haga esto, no podrá modificar sus respuestas.
                            <br>
                            Gracias.
                        </p>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered">
                                    <thead>
                                    <tr>
                                        <th>Pregunta</th>
                                        <th>Correcto</th>
                                        <th>Puntaje</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($progreso->respuestas as $respuesta)
                                        <tr>
                                            <td>{{utf8_encode($respuesta->pregunta->descripcion)}}</td>
                                            <td>
                                                @if($respuesta->alternativa->correcta)
                                                    <div class="label label-success">Sí</div>
                                                @else
                                                    <div class="label label-danger">No</div>
                                                @endif
                                            </td>
                                            <td>
                                                {{$respuesta->alternativa->valor}}
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <h5>Si desea, puede volver a intentar esta evaluación haciendo click en el siguiente botón:</h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-md-offset-3">
                                <a href="{{route('evaluaciones.progreso.create', ['evaluacion' => 3])}}" class="btn btn-bordered-danger btn-hover-danger pull-right btn-block">Volver a intentarlo</a>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            {{csrf_field()}}
                            {{method_field('PUT')}}
                            <input type="hidden" name="terminado" value="1">
                            <input type="hidden" name="estado" value="finalizado">
                            <input type="hidden" name="finalizar_evaluacion" value="terminar">
                            <input type="hidden" name="alternativa_id" value="0">
                            <input type="hidden" name="pregunta_id" value="0">

                            <div class="col-md-6 col-md-offset-3">
                                <button type="submit"
                                        class="btn btn-bordered-primary btn-hover-primary pull-right btn-block">
                                    Finalizar evaluación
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
