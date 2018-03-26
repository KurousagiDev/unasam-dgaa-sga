@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Formato S07
        <small>Formato de control de acciones de supervisión de la dirección de escuela sobre la actividad de
            aprendizaje
        </small>
    </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Oficina General de Estudios
                        <small>
                            Unidad de Programación y Control Académico
                        </small>
                    </h3>
                </div>
                <form action="{{route('supervision.s07.update', $s07)}}" method="POST">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-4">
                                <h4 class="text-thin"><b>Semestre:</b> {{config('settings.semestre')}}</h4>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="numero" class="control-label">Supervisión N°: </label>
                                    <input required type="number" class="form-control" id="numero" name="numero"
                                           v-model="numero" value="{{$s07->numero}}"
                                           style="">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="semana_lectiva" class="control-label">Semana lectiva N°: </label>
                                    <input required type="number" class="form-control" id="semana_lectiva"
                                           name="semana_lectiva" value="{{$s07->semana_lectiva}}"
                                           style="" v-model="semana_lectiva">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="semana_supervision" class="control-label">Semana: </label>
                                    <input required type="number" class="form-control" id="semana_supervision"
                                           value="{{$s07->semana_supervision}}"
                                           name="semana_supervision" v-model="semana_supervision" style="">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fecha_inicio" class="control-label">Fecha inicio: </label>
                                    <input required type="date" class="form-control" id="fecha_inicio"
                                           style="line-height: 1" value="{{$s07->fecha_inicio->format('Y-m-d')}}"
                                           name="fecha_inicio" v-model="fecha_inicio">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fecha_fin" class="control-label">Fecha culminación: </label>
                                    <input required type="date" class="form-control" id="fecha_fin" name="fecha_fin"
                                           value="{{$s07->fecha_fin->format('Y-m-d')}}"
                                           v-model="fecha_fin" style="line-height: 1">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="asignaturas_supervisadas" class="control-label">Asignaturas
                                        supervisadas</label>
                                    <input type="number" class="form-control" id="asignaturas_supervisadas"
                                           value="{{$s07->asignaturas_supervisadas}}"
                                           name="asignaturas_supervisadas" v-model="asignaturas_supervisadas">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="integrados" class="control-label">Integrados: </label>
                                    <input type="number" class="form-control" id="integrados" name="integrados"
                                           value="{{$s07->integrados}}"
                                           v-model="integrados">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dirigidos" class="control-label">Dirigidos: </label>
                                    <input type="number" class="form-control" id="dirigidos" name="dirigidos"
                                           value="{{$s07->dirigidos}}"
                                           v-model="dirigidos">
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
                                            rowspan="{{$categoria->preguntas->count()*2}}">{{utf8_encode($categoria->descripcion)}}</th>
                                        <th colspan="{{$categoria->preguntas->first()->alternativas->count()*2}}">{{utf8_encode($categoria->preguntas->first()->descripcion)}}</th>
                                    </tr>
                                    <tr>
                                        @foreach($categoria->preguntas->first()->alternativas as $key=>$alternativa)
                                            <td width="8%" class="pad-no">
                                                <input type="hidden"
                                                       name="respuestas[{{$key0}}{{$key}}0][alternativa_id]"
                                                       value="{{$alternativa->id}}">
                                                <input type="hidden" name="respuestas[{{$key0}}{{$key}}0][pregunta_id]"
                                                       value="{{$categoria->preguntas->first()->id}}">
                                                <input required type="number" class="form-control pad-no"
                                                       name="respuestas[{{$key0}}{{$key}}0][cantidad]" value="{{$respuestas->whereLoose('alternativa_id',$alternativa->id)
                                                ->whereLoose('pregunta_id',$categoria->preguntas->first()->id)
                                                ->whereLoose('s07_id', $s07->id)
                                                ->first()?$respuestas->whereLoose('alternativa_id',$alternativa->id)
                                                ->whereLoose('pregunta_id',$categoria->preguntas->first()->id)
                                                ->whereLoose('s07_id', $s07->id)
                                                ->first()->cantidad:'--'}}"
                                                       width="45px" style="text-align: right;" step="1">
                                            </td>
                                            <td class="pad-hor">{{utf8_encode($alternativa->descripcion)}}</td>
                                        @endforeach
                                    </tr>
                                    <?php $categoria->preguntas->shift(); ?>
                                    @if($categoria->preguntas()->count() > 1)
                                        @foreach($categoria->preguntas as $key=>$pregunta)
                                            <tr>
                                                <th colspan="{{$pregunta->alternativas->count()*2}}">{{utf8_encode($pregunta->descripcion)}}</th>
                                            </tr>
                                            <tr>
                                                @foreach($pregunta->alternativas as $key2=>$alternativa)
                                                    <td width="8%" class="pad-no">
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
                                                ->whereLoose('pregunta_id',$pregunta->id)->whereLoose('s07_id', $s07->id)
                                                ->first()?$respuestas->whereLoose('alternativa_id',$alternativa->id)
                                                ->whereLoose('pregunta_id',$pregunta->id)->whereLoose('s07_id', $s07->id)
                                                ->first()->cantidad:'--'}}"
                                                               style="text-align: right;" step="1">
                                                    </td>
                                                    <td class="pad-hor">{{utf8_encode($alternativa->descripcion)}}</td>
                                                @endforeach
                                            </tr>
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
                                    <i class="ti-save"></i> Modificar formato S07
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
