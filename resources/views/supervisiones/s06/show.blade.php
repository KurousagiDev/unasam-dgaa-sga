@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Formato S06
        <small>Formato de control de acciones de supervisión de la dirección de escuela sobre la actividad de
            aprendizaje
        </small>
    </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Oficina General de Estudios
                        <small>
                            Unidad de Programación y Control Académico
                        </small>
                    </h3>
                </div>
                <div class="panel-body">
                    <h4>Datos generales</h4>

                    <div class="row">
                        <div class="col-md-4">
                            <h4 class="text-thin"><b>Semestre:</b> {{config('settings.semestre')}}</h4>
                        </div>
                        <div class="col-md-8">
                            <div class="form-inline">
                                <label for="numero" class="control-label">Supervisión N°: </label>
                                {{$s06->numero}}
                            </div>
                        </div>

                    </div>
                    <h4>Periodo de supervisión en el departamento académico</h4>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="semana_lectiva" class="control-label">Semana lectiva N°: </label>
                                {{$s06->semana_lectiva}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="fecha_inicio" class="control-label">Fecha inicio: </label>
                                {{$s06->fecha_inicio}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="fecha_fin" class="control-label">Fecha culminación: </label>
                                {{$s06->fecha_fin}}
                            </div>
                        </div>
                    </div>
                    <hr>
                    <h4>Contenido</h4>

                    <div class="row">
                        @foreach($categorias as $key0=>$categoria)
                            <table class="table table-bordered" style="font-size: 11px">
                                <tbody>
                                <tr>
                                    <th style="vertical-align: middle" class="text-center" width="15%"
                                        rowspan="{{$categoria->preguntas()->count()+$categoria->alternativas()->count()}}">
                                        {{utf8_encode($categoria->descripcion)}}</th>
                                    <th colspan="3">{{utf8_encode($categoria->preguntas->first()->descripcion)}}</th>
                                </tr>
                                @foreach($categoria->preguntas->first()->alternativas as $key=>$alternativa)
                                    <tr>
                                        <td class="pad-hor"
                                            width="70%">{{utf8_encode($alternativa->descripcion)}}</td>
                                        <td class="pad-no"
                                            colspan="{{$alternativa->valor == 0 || $alternativa->id==120?'1':'2'}}">
                                            {{$respuestas->whereLoose('alternativa_id',$alternativa->id)->whereLoose('formato_id', $s06->id)
                                            ->whereLoose('pregunta_id',$categoria->preguntas->first()->id)->first()?
                                            $respuestas->whereLoose('alternativa_id',$alternativa->id)->whereLoose('formato_id', $s06->id)
                                            ->whereLoose('pregunta_id',$categoria->preguntas->first()->id)->first()->cantidad:'--'}}
                                        </td>
                                        @if($alternativa->valor == 0)
                                            <td class="pad-no">
                                                {{$respuestas->whereLoose('alternativa_id',$alternativa->id)->whereLoose('formato_id', $s06->id)
                                            ->whereLoose('pregunta_id',$categoria->preguntas->first()->id)->first()?
                                            $respuestas->whereLoose('alternativa_id',$alternativa->id)->whereLoose('formato_id', $s06->id)
                                            ->whereLoose('pregunta_id',$categoria->preguntas->first()->id)->first()->memos_emitidos:'--'}}
                                            </td>
                                        @endif
                                        @if($alternativa->id==120)
                                            <th class="pad-no text-center">
                                                Memos emitidos
                                            </th>
                                        @endif
                                    </tr>
                                @endforeach
                                <?php $categoria->preguntas->shift(); ?>
                                @if($categoria->preguntas()->count() > 1)
                                    @foreach($categoria->preguntas as $key=>$pregunta)
                                        <tr>
                                            <th colspan="2">{{utf8_encode($pregunta->descripcion)}}</th>
                                            <th>
                                                {{$respuestas->whereLoose('alternativa_id',$alternativa->id)->whereLoose('formato_id', $s06->id)
                                          ->whereLoose('pregunta_id',$pregunta->id)->sum('')}}
                                            </th>
                                        </tr>
                                        @foreach($pregunta->alternativas as $key2=>$alternativa)

                                            <tr>
                                                <td class="pad-hor"
                                                    width="70%">{{utf8_encode($alternativa->descripcion)}}</td>
                                                <td class="pad-no"
                                                    colspan="{{$alternativa->valor == 0 || $alternativa->id==120?'1':'2'}}">
                                                    {{$respuestas->whereLoose('alternativa_id',$alternativa->id)->whereLoose('formato_id', $s06->id)
                                           ->whereLoose('pregunta_id',$pregunta->id)->first()?
                                           $respuestas->whereLoose('alternativa_id',$alternativa->id)->whereLoose('formato_id', $s06->id)
                                           ->whereLoose('pregunta_id',$pregunta->id)->first()->cantidad:'--'}}
                                                </td>
                                                @if($alternativa->valor == 0)
                                                    <td class="pad-no">
                                                        {{$respuestas->whereLoose('alternativa_id',$alternativa->id)->whereLoose('formato_id', $s06->id)
                                           ->whereLoose('pregunta_id',$pregunta->id)->first()?
                                           $respuestas->whereLoose('alternativa_id',$alternativa->id)->whereLoose('formato_id', $s06->id)
                                           ->whereLoose('pregunta_id',$pregunta->id)->first()->memos_emitidos:'--'}}
                                                    </td>
                                                @endif
                                                @if($alternativa->id==120)
                                                    <th class="pad-no text-center">
                                                        Memos emitidos
                                                    </th>
                                                @endif
                                            </tr>
                                        @endforeach
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        @endforeach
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

        input.labelauty + label {
            display: inline-block !important;
        }

        td {
            vertical-align: middle !important;
            height: 30px !important;
        }

        .pad-hor {
            pad-left: 15px;
            pad-right: 15px;
            pad-top: 0;
            pad-bottom: 0;
        }

        .control-label {
            font-weight: bold;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            /* display: none; <- Crashes Chrome on hover */
            -webkit-appearance: none;
            margin: 0; /* <-- Apparently some margin are still there even though it's hidden */
        }
    </style>
@endsection
@section('js')
    <script>
        $(document).ready(function () {
            $.niftyNav('collapse')
        })
    </script>
@endsection
