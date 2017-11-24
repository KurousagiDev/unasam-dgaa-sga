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
                <form action="{{route('supervision.s06.store')}}" method="POST">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="semana_supervision" class="control-label">Semana: </label>
                                {{$s06->semestre}}
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="numero" class="control-label">Supervisión N°: </label>
                                    {{$s06->numero}}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="semana_lectiva" class="control-label">Semana lectiva N°: </label>
                                    {{$s06->semana_lectiva}}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="semana_supervision" class="control-label">Semana: </label>
                                    {{$s06->semana_supervision}}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fecha_inicio" class="control-label">Fecha inicio: </label>
                                    {{$s06->fecha_inicio->format('d/m/Y')}}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fecha_fin" class="control-label">Fecha culminación: </label>
                                    {{$s06->fecha_fin->format('d/m/Y')}}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="asignaturas_programadas" class="control-label">Asignaturas
                                        programadas</label>
                                    {{$s06->asignaturas_programadas}}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="asignaturas_supervisadas" class="control-label">Asignaturas
                                        supervisadas</label>
                                    {{$s06->asignaturas_supervisadas}}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="integrados" class="control-label">Integrados: </label>
                                    {{$s06->integrados}}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="dirigidos" class="control-label">Dirigidos: </label>
                                    {{$s06->dirigidos}}
                                </div>
                            </div>
                        </div>
                        <hr>
                        <h4>Contenido</h4>

                        <div class="row">
                            @foreach($categorias as $categoria)
                                <table class="table table-bordered" style="font-size: 11px">
                                    <tbody>
                                    <tr>
                                        <th style="vertical-align: middle" class="text-center" width="15%"
                                            rowspan="{{$categoria->preguntas->count()*2}}">{{utf8_encode($categoria->descripcion)}}</th>
                                        <th colspan="{{$categoria->preguntas->first()->alternativas->count()*2}}">{{utf8_encode($categoria->preguntas->first()->descripcion)}}</th>
                                    </tr>
                                    <tr>
                                        @foreach($categoria->preguntas->first()->alternativas as $key=>$alternativa)
                                            <td width="8%" class="pad-no text-center">
                                                {{$respuestas->whereLoose('alternativa_id',$alternativa->id)
                                                ->whereLoose('pregunta_id',$categoria->preguntas->first()->id)
                                                ->whereLoose('s06_id', $s06->id)
                                                ->first()?$respuestas->whereLoose('alternativa_id',$alternativa->id)
                                                ->whereLoose('pregunta_id',$categoria->preguntas->first()->id)
                                                ->whereLoose('s06_id', $s06->id)
                                                ->first()->cantidad:'--'}}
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
                                                    <td width="8%" class="pad-no text-center">
                                                        {{$respuestas->whereLoose('alternativa_id',$alternativa->id)
                                                ->whereLoose('pregunta_id',$pregunta->id)->whereLoose('s06_id', $s06->id)
                                                ->first()?$respuestas->whereLoose('alternativa_id',$alternativa->id)
                                                ->whereLoose('pregunta_id',$pregunta->id)->whereLoose('s06_id', $s06->id)
                                                ->first()->cantidad:'--'}}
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
                            <div class="col-md-6">
                            </div>
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-bordered-primary btn-hover-primary pull-right">
                                    <i class="ti-save"></i> Guardar formato S06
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
