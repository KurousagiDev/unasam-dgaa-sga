@extends('print.layout')

@section('title', 'Indicadores del desempeño docente - ' . $semestre . ' - ' . $departamento_academico->nombre)

{{--Contenido--}}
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
                <h1>Indicadores del desempeño docente
                    <small>{{$semestre}}</small>
                </h1>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>{{$departamento_academico->nombre}}
                    <small>Departamento Académico</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>Listado general de docentes</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered table-hover table-condensed pad-top" id="docentes_table"
                               style="font-size: 11px; text-align: center">
                            <thead>
                            <tr class="bg-gray">
                                <th>Tipo de indicador:</th>
                                <th colspan="5" class="text-center">Indicadores académicos</th>
                                <th colspan="6" class="text-center">Indicadores de calidad para contenidos virtuales</th>
                            </tr>
                            <tr class="bg-gray">
                                <th width="20%">Docente</th>

                                <th width="6%" class="text-center">Legajo</th>
                                <th width="8%" class="text-center">Sílabo <br>ingresados</th>
                                <th width="8%" class="text-center">Sílabos <br>validados</th>
                                <th width="8%" class="text-center">Fórmula</th>
                                <th width="8%" class="text-center">Registro <br> de notas</th>
                                <!--th width="6%" class="text-center">Plan de <br>acción <br>semanal</th-->

                                <th class="text-center">Descripción <br>Didáctica</th>
                                <th class="text-center">Calidad <br>de los <br> contenidos</th>
                                <th class="text-center">Interactividad</th>
                                <th class="text-center">Motivación</th>
                                <th class="text-center">Capacidad <br>para generar <br>aprendizaje</th>
                                <th class="text-center">Formato <br>y diseño</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($docentes as $docente)
                                <tr>
                                    <td class="text-left">{{$docente->nombre_completo}}</td>
                                    <td>
                                        @if($docente->legajo)
                                            <span class="label label-table label-mint">Llenado</span>
                                        @else
                                            <span class="label label-md label-danger">No llenado</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{$docente->silabos }}/{{$docente->cursos }}
                                        -
                                        {{round($docente->silabos*100/$docente->cursos,2) }}%
                                        <div class="progress progress-sm mar-no pad-no">
                                            <div style="width: {{round($docente->silabos*100/$docente->cursos,2)}}%"
                                                 class="progress-bar"
                                                 :class="obtenerClase(docente.silabo.silabos, docente.silabo.total)">
                                                {{round($docente->silabos*100/$docente->cursos,2) }}
                                                %
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        {{$docente->silabos_validados }}/{{$docente->cursos }}
                                        -
                                        {{round($docente->silabos*100/$docente->cursos,2) }}%
                                        <div class="progress progress-sm mar-no pad-no">
                                            <div style="width: {{round($docente->silabos*100/$docente->cursos,2)}}%"
                                                 class="progress-bar"
                                                 :class="obtenerClase(docente.silabo.silabos, docente.silabo.total)">
                                                {{round($docente->silabos*100/$docente->cursos,2) }}
                                                %
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        {{$docente->formulas }}/{{$docente->cursos }}
                                        -
                                        {{round($docente->formulas*100/$docente->cursos,2) }}%
                                        <div class="progress progress-sm mar-no pad-no">
                                            <div style="width: {{round($docente->formulas*100/$docente->cursos,2)}}%"
                                                 class="progress-bar"
                                                 :class="obtenerClase(docente.silabo.formulas, docente.silabo.total)">
                                                {{round($docente->formulas*100/$docente->cursos,2) }}
                                                %
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        {{$docente->notas }}/{{$docente->cursos }}
                                        -
                                        {{round($docente->notas*100/$docente->cursos,2) }}%
                                        <div class="progress progress-xs mar-no pad-no">
                                            <div style="width: {{round($docente->notas*100/$docente->cursos,2)}}%"
                                                 class="progress-bar"
                                                 :class="obtenerClase(docente.silabo.notas, docente.silabo.total)">
                                                {{round($docente->notas*100/$docente->cursos,2) }}
                                                %
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="label label-{{$docente->didactica->color}}"> {{ $docente->didactica->calificacion }}</span>
                                    </td>
                                    <td>
                                        <span class="label label-{{$docente->calidad->color}}"> {{ $docente->calidad->calificacion }}</span>
                                    </td>
                                    <td>
                                        <span class="label label-{{$docente->interactividad->color}}"> {{ $docente->interactividad->calificacion }}</span>
                                    </td>
                                    <td>
                                        <span class="label label-{{$docente->motivacion->color}}"> {{ $docente->motivacion->calificacion }}</span>
                                    </td>
                                    <td>
                                        <span class="label label-{{$docente->capacidad->color}}"> {{ $docente->capacidad->calificacion }}</span>
                                    </td>
                                    <td>
                                        <span class="label label-{{$docente->formato->color}}"> {{ $docente->formato->calificacion }}</span>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        .label {
            padding: 5px !important;
            font-size: 100%;
        }

        td, th {
            vertical-align: middle !important;
        }
    </style>
@endsection
