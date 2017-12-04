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
                <form action="{{route('supervision.s06.update', $s06)}}" method="POST">
                    <div class="panel-body">
                        <h4>Datos generales</h4>

                        <div class="row">
                            <div class="col-md-4">
                                <h4 class="text-thin"><b>Semestre:</b> {{config('settings.semestre')}}</h4>
                            </div>
                            <div class="col-md-8">
                                <div class="form-inline">
                                    <label for="numero" class="control-label">Supervisión N°: </label>
                                    <input required type="radio" class="labelauty" id="numero1" name="numero"
                                           checked data-labelauty="1" value="1" {{$s06->numero=='1'?'checked':''}}>
                                    <input required type="radio" class="labelauty" id="numero2" name="numero"
                                           data-labelauty="2" value="2"{{$s06->numero=='2'?'checked':''}}>
                                    <input required type="radio" class="labelauty" id="numero3" name="numero"
                                           data-labelauty="3" value="3"{{$s06->numero=='3'?'checked':''}}>
                                    <input required type="radio" class="labelauty" id="numero4" name="numero"
                                           data-labelauty="4" value="4"{{$s06->numero=='4'?'checked':''}}>
                                </div>
                            </div>

                        </div>
                        <h4>Periodo de supervisión en el departamento académico</h4>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="semana_lectiva" class="control-label">Semana lectiva N°: </label>
                                    <input required type="number" class="form-control" id="semana_lectiva"
                                           name="semana_lectiva" value="{{$s06->semana_lectiva}}"
                                           style="" v-model="semana_lectiva">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fecha_inicio" class="control-label">Fecha inicio: </label>
                                    <input required type="date" class="form-control" id="fecha_inicio"
                                           style="line-height: 1" value="{{$s06->fecha_inicio->format('Y-m-d')}}"
                                           name="fecha_inicio" v-model="fecha_inicio">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fecha_fin" class="control-label">Fecha culminación: </label>
                                    <input required type="date" class="form-control" id="fecha_fin" name="fecha_fin"
                                           value="{{$s06->fecha_fin->format('Y-m-d')}}"
                                           v-model="fecha_fin" style="line-height: 1">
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
                                                <input type="hidden"
                                                       name="respuestas[{{$key0}}{{$key}}0][alternativa_id]"
                                                       value="{{$alternativa->id}}">
                                                <input type="hidden" name="respuestas[{{$key0}}{{$key}}0][pregunta_id]"
                                                       value="{{$categoria->preguntas->first()->id}}">
                                                <input required type="number" class="form-control pad-no"
                                                       name="respuestas[{{$key0}}{{$key}}0][cantidad]" value="{{$respuestas->whereLoose('alternativa_id',$alternativa->id)
                                            ->whereLoose('pregunta_id',$categoria->preguntas->first()->id)->first()?
                                            $respuestas->whereLoose('alternativa_id',$alternativa->id)
                                            ->whereLoose('pregunta_id',$categoria->preguntas->first()->id)->first()->cantidad:'--'}}"
                                                       width="45px" style="text-align: right;" step="1">
                                            </td>
                                            @if($alternativa->valor == 0)
                                                <td class="pad-no">
                                                    <input required type="number" class="form-control pad-no"
                                                           name="respuestas[{{$key0}}{{$key}}0][memos_emitidos]"
                                                           value="{{$respuestas->whereLoose('alternativa_id',$alternativa->id)
                                            ->whereLoose('pregunta_id',$categoria->preguntas->first()->id)->first()?
                                            $respuestas->whereLoose('alternativa_id',$alternativa->id)
                                            ->whereLoose('pregunta_id',$categoria->preguntas->first()->id)->first()->memos_emitidos:'--'}}"
                                                           width="45px" style="text-align: right;" step="1">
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
                                                <th colspan="3">{{utf8_encode($pregunta->descripcion)}}</th>
                                            </tr>
                                            @foreach($pregunta->alternativas as $key2=>$alternativa)

                                                <tr>
                                                    <td class="pad-hor"
                                                        width="70%">{{utf8_encode($alternativa->descripcion)}}</td>
                                                    <td class="pad-no"
                                                        colspan="{{$alternativa->valor == 0 || $alternativa->id==120?'1':'2'}}">
                                                        <input type="hidden"
                                                               name="respuestas[{{$key0+1}}{{($key+1)}}{{($key2+1)}}][alternativa_id]"
                                                               value="{{$alternativa->id}}">
                                                        <input type="hidden"
                                                               name="respuestas[{{$key0+1}}{{($key+1)}}{{($key2+1)}}][pregunta_id]"
                                                               value="{{$pregunta->id}}">
                                                        <input required type="number" class="form-control pad-no"
                                                               width="45px"
                                                               name="respuestas[{{$key0+1}}{{($key+1)}}{{($key2+1)}}][cantidad]"
                                                               value="{{$respuestas->whereLoose('alternativa_id',$alternativa->id)
                                           ->whereLoose('pregunta_id',$pregunta->id)->first()?
                                           $respuestas->whereLoose('alternativa_id',$alternativa->id)
                                           ->whereLoose('pregunta_id',$pregunta->id)->first()->cantidad:'--'}}"
                                                               style="text-align: right;" step="1">
                                                    </td>
                                                    @if($alternativa->valor == 0)
                                                        <td class="pad-no">
                                                            <input required type="number" class="form-control pad-no"
                                                                   name="respuestas[{{$key0+1}}{{($key+1)}}{{($key2+1)}}][memos_emitidos]"
                                                                   value="{{$respuestas->whereLoose('alternativa_id',$alternativa->id)
                                           ->whereLoose('pregunta_id',$pregunta->id)->first()?
                                           $respuestas->whereLoose('alternativa_id',$alternativa->id)
                                           ->whereLoose('pregunta_id',$pregunta->id)->first()->memos_emitidos:'--'}}"
                                                                   width="45px" style="text-align: right;" step="1">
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
                    <div class="panel-footer">
                        <div class="row">
                            {{csrf_field()}}
                            {{method_field('PUT')}}
                            <div class="col-md-6">
                            </div>
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-bordered-primary btn-hover-primary pull-right">
                                    <i class="ti-save"></i> Modificar formato S06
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
