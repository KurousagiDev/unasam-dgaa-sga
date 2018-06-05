@extends('print.layout')

@section('title', $alumno->id)

@section('content')
    <div class="container">
        @foreach($cursos as $curso)
            <div style="page-break-inside: avoid" class="">
                <div class="row pad-all">
                    <div class="col-xs-12">
                        <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                             style="float: left;"
                             width="300px" height="75px" alt="Unasam">
                        <h4 class="text-center pull-right">Vicerrectorado académico <br>
                            <small> Oficina General de Estudios</small>
                        </h4>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-xs-8">
                        <h1 class="pad-no mar-no">Boleta de notas
                            <small>{{$semestre->Semestre}}</small>
                        </h1>
                    </div>
                    <div class="col-xs-1">

                    </div>
                    <div class="col-xs-3 pull-right" style="float: right">
                        <div class="text-right">
                            {{Carbon::now()}}
                            <br>
                            {{user()->getId()}}
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-8">
                        <h3>{{$curso->datoscurso->Nombre}}
                        </h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-8">
                        <p>
                            <strong>Escuela: </strong>{{$alumno->escuela->nombre}}
                        </p>
                    </div>
                    <div class="col-xs-4">
                        <p><strong>Currícula: </strong>{{$alumno->Curricula}}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-8">
                        <h4>{{$alumno->NombreCompleto}}
                            <small>{{$alumno->getId()}}</small>
                        </h4>
                    </div>
                </div>

                @if($curso->variables)
                    @if($curso->puede_ver_notas)
                        <div class="row pad-all">
                            <table class="table table-bordered" style="font-size: 9px; width: 100%">
                                <tr>
                                    <th width="5%">N°</th>
                                    <th width="10%">Criterio</th>
                                    <th width="45%">Descripción</th>
                                    <th width="20%">Peso</th>
                                    <th width="20%">Nota</th>
                                </tr>
                                <tbody>
                                @foreach($curso->variables as $key=>$variable)
                                    <tr class="{{$variable->variable_id == 0?'bg-gray-dark text-bold':''}}">
                                        <td style="padding-bottom: 0px;padding-top: 0px;">
                                            <div style="color: #202020">{{$key+1}}</div>
                                        </td>
                                        <td style="padding-bottom: 0px;padding-top: 0px;">
                                            <div style="color: #202020">{{$variable->variable}}</div>
                                        </td>
                                        <td style="padding-bottom: 0px;padding-top: 0px;">
                                            <div style="color: #202020">{{$variable->descripcion}}</div>
                                        </td>
                                        <td style="padding-bottom: 0px;padding-top: 0px;" class="text-right">
                                            <div style="color: #202020">
                                                @if ($variable->variable_id == 0)
                                                    {{$variable->peso}}
                                                @else
                                                    {{$variable->peso*100}}%
                                                @endif
                                            </div>
                                        </td>
                                        <td style="padding-bottom: 0px;padding-top: 0px;" class="text-right">
                                            <div style="color: #202020">
                                                {{$variable->valor>20?'No ingresado':$variable->valor}}
                                            </div>
                                        </td>
                                    </tr>
                                    @if($variable->tipo == 0)
                                        @foreach($variable->detalles as $key2=>$detalle)
                                            <tr>
                                                <td class="pad-no text-center">{{$key + 1}} - {{$key2 + 1}}</td>
                                                <td class="pad-no">{{$detalle->variable}}</td>
                                                <td class="pad-no">{{$detalle->descripcion}}</td>
                                                <td class="pad-no text-right">{{$detalle->peso}}</td>
                                                <td class="pad-no text-right">{{$detalle->valor<=20?$detalle->valor:'--'}}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <td class="pad-no"></td>
                                    <td class="pad-no"></td>
                                    <td class="pad-no"></td>
                                    <td class="text-bold pad-no">Promedio</td>
                                    <td class="text-bold pad-no text-right">
                                        {{--round($curso->promedio,0)--}}
                                    </td>
                                </tr>
                                @if($curso->sustitutorio)
                                    <tr>
                                        <td class="pad-no"></td>
                                        <td class="pad-no"></td>
                                        <td class="pad-no"></td>
                                        <td class="text-bold pad-no">Sustitutorio</td>
                                        <td class="text-bold pad-no text-right">
                                            {{$curso->sustitutorio->sustitutorio<=20?$curso->sustitutorio->sustitutorio:'--'}}
                                            ({{$curso->sustitutorio->sustitutorio<=20?$curso->sustitutorio->variable:'--'}}
                                            )
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="pad-no"></td>
                                        <td class="pad-no"></td>
                                        <td class="pad-no"></td>
                                        <td class="text-bold pad-no">Aplazado</td>
                                        <td class="text-bold pad-no text-right">
                                            {{$curso->sustitutorio->aplazado<=20?$curso->sustitutorio->aplazado:'--'}}
                                        </td>
                                    </tr>
                                @endif
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            El alumno no realizó el proceso de encuesta al desempeño docente
                        </div>
                    @endif
                @endif
            </div>
        @endforeach
    </div>
@endsection
@section('css')
    <style>
        @media print {
            table {
                page-break-after: auto
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto
            }

            td {
                page-break-inside: avoid;
                page-break-after: auto
            }

            thead {
                display: table-header-group
            }

            tfoot {
                display: table-footer-group
            }
        }
    </style>
@endsection