@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h2 class="page-header text-overflow">Resultados
        <small>{{utf8_encode($evaluacion->titulo)}}</small>
    </h2>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <!--div class="panel-heading">
                    <h3 class="panel-title"></h3>
                </div-->
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4">
                            <h5 class="control-label">Semestre: </h5>
                            {{$evaluacion->semestre}}
                        </div>
                        <div class="col-md-8">
                            <h5 class="control-label">Dirigido a: </h5>
                            {{implode(', ',array_map('ucfirst', json_decode($evaluacion->dirigido_a)))}}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <h5 class="control-label">Fecha de creación: </h5>
                            {{--$evaluacion->created_at--}}
                        </div>
                    </div>
                    <hr>
                    <div class="row table-responsive">
                        <table class="table table-bordered" style="font-size: 11px" width="100%" id="tabla_resultados">
                            <thead>
                            <tr>
                                <th>Facultad</th>
                                <th>Departamento</th>
                                <th>Usuario</th>
                                @foreach($evaluacion->preguntas as $pregunta)
                                    <th class="text-center">{{$pregunta->numero}}</th>
                                @endforeach
                                <th class="text-right">Total</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($evaluacion->progresos as $progreso)
                                <tr>
                                    <?php $suma = 0;?>
                                    <td style="white-space: nowrap;">{{$progreso->usuario->getFacultad() }}</td>
                                    <td style="white-space: nowrap;">{{$progreso->usuario->getDepartamento() }}</td>
                                    <td style="white-space: nowrap;">{{utf8_encode($progreso->usuario->getName()) }}</td>
                                    @foreach($evaluacion->preguntas as $pregunta)
                                        <?php $respuesta = $progreso->respuestas->whereloose('pregunta_id', $pregunta->id)->first();?>
                                        <?php $suma = $suma + ($respuesta ? ($respuesta->alternativa->correcta * $respuesta->alternativa->valor) : 0);?>
                                        <td class="text-center">
                                            @if($respuesta)
                                                @if($respuesta->alternativa->correcta * $respuesta->alternativa->valor > 0)
                                                    <i class="text-success fa fa-check add-tooltip"
                                                       data-toggle="tooltip"
                                                       data-original-title="{{$respuesta->alternativa->correcta * $respuesta->alternativa->valor}} punto(s)."></i>
                                                    {{$respuesta->alternativa->correcta * $respuesta->alternativa->valor}}
                                                @else
                                                    <i class="text-danger fa fa-remove add-tooltip"
                                                       data-toggle="tooltip"
                                                       data-original-title="{{$respuesta->alternativa->correcta * $respuesta->alternativa->valor}} punto(s)."></i>
                                                    {{$respuesta->alternativa->correcta * $respuesta->alternativa->valor}}
                                                @endif
                                            @else
                                                <i class="text-primary ti-line-dashed add-tooltip"
                                                   data-toggle="tooltip" data-original-title="No respondió"></i>
                                            @endif
                                        </td>
                                    @endforeach
                                    <td class="text-right">
                                        {{$suma}}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                {{--}}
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
                   </div>--}}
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

        th {
            padding: 5px !important;
        }

        .text-thin {
            font-weight: 300 !important;
        }
    </style>
@endsection
@section('js')
    <script>
        $(document).ready(function () {
         //  $("#tabla_resultados").DataTable();
            $('#tabla_resultados').dataTable( {
                "columnDefs": [
                    { "visible": false, "targets": [0,1] }
                ]
            } );
        })
    </script>
@endsection
