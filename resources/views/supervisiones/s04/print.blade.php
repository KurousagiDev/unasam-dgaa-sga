@extends('print.layout')
@section('title', 'Formato S07')

{{--Content--}}
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-8">
                <h2>Formato de supervisión S07
                </h2>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-xs-4">
                    <label for="semana_supervision" class="control-label">Semana: </label>
                    {{$s07->semestre}}
                </div>
                <div class="col-xs-4">
                    <div class="form-group">
                        <label for="numero" class="control-label">Supervisión N°: </label>
                        {{$s07->numero}}
                    </div>
                </div>
                <div class="col-xs-4">
                    <div class="form-group">
                        <label for="semana_lectiva" class="control-label">Semana lectiva N°: </label>
                        {{$s07->semana_lectiva}}
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <div class="form-group">
                        <label for="semana_supervision" class="control-label">Semana: </label>
                        {{$s07->semana_supervision}}
                    </div>
                </div>
                <div class="col-xs-4">
                    <div class="form-group">
                        <label for="fecha_inicio" class="control-label">Fecha inicio: </label>
                        {{$s07->fecha_inicio->format('d/m/Y')}}
                    </div>
                </div>
                <div class="col-xs-4">
                    <div class="form-group">
                        <label for="fecha_fin" class="control-label">Fecha culminación: </label>
                        {{$s07->fecha_fin->format('d/m/Y')}}
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-3">
                    <div class="form-group">
                        <label for="asignaturas_programadas" class="control-label">Asignaturas
                            programadas</label>
                        {{$s07->asignaturas_programadas}}
                    </div>
                </div>
                <div class="col-xs-3">
                    <div class="form-group">
                        <label for="asignaturas_supervisadas" class="control-label">Asignaturas
                            supervisadas</label>
                        {{$s07->asignaturas_supervisadas}}
                    </div>
                </div>
                <div class="col-xs-3">
                    <div class="form-group">
                        <label for="integrados" class="control-label">Integrados: </label>
                        {{$s07->integrados}}
                    </div>
                </div>
                <div class="col-xs-3">
                    <div class="form-group">
                        <label for="dirigidos" class="control-label">Dirigidos: </label>
                        {{$s07->dirigidos}}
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
                                    ->whereLoose('formato_id', $s07->id)
                                    ->first()?$respuestas->whereLoose('alternativa_id',$alternativa->id)
                                    ->whereLoose('pregunta_id',$categoria->preguntas->first()->id)
                                    ->whereLoose('formato_id', $s07->id)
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
                                    ->whereLoose('pregunta_id',$pregunta->id)->whereLoose('formato_id', $s07->id)
                                    ->first()?$respuestas->whereLoose('alternativa_id',$alternativa->id)
                                    ->whereLoose('pregunta_id',$pregunta->id)->whereLoose('formato_id', $s07->id)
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
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        td, th {
            border-color: #7f7f7f !important;
        }
	td {
		vertical-align: middle !important;
	}
        td, th, tr, thead, tbody {
            page-break-inside: avoid !important;
        }
        .row {
            page-break-inside: avoid !important;
        }
    </style>
@endsection
@section('js')

@endsection
