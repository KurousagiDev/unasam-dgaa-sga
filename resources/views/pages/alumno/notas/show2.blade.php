@extends('print.layout')

@section('title',$alumno->id)

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/unasam-logo-sm.jpg'}}"
                     style="float: left;"
                     width="50px" height="50px" alt="Unasam">

                <h3 class="text-center">Universidad Nacional Santiago Antúnez de Mayolo <br>
                    <small>"Una nueva universidad para el desarrollo"</small>
                </h3>
            </div>
        </div>
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Boleta de notas</h3>
            </div>
            < class="panel-body">
            <div class="row">
                <div class="form-group">
                    <div class="col-xs-4">
                        <p class="text-center"><strong>Fecha y hora: </strong>{{Carbon::now()}}</p>
                    </div>
                    <div class="col-xs-4">
                        <p class="text-center">
                            <strong>Usuario: </strong>{{Auth::guard(Session::get('guard'))->user()->id}}
                        </p>
                    </div>
                    <div class="col-xs-4">
                        <p class="text-center"><strong>Semestre: </strong>{{$semestre->Semestre}}</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="form-group">
                    <div class="col-xs-4">
                        <p class="text-center"><strong>Alumno: </strong>{{$alumno->NombreCompleto}}</p>
                    </div>
                    <div class="col-xs-4">
                        <p class="text-center"><strong>Código: </strong>{{$alumno->id}}</p>
                    </div>
                    <div class="col-xs-4">
                        <p class="text-center">
                            <strong>Escuela: </strong>{{$alumno->escuela->nombre}}
                        </p>
                    </div>
                </div>
            </div>
            @foreach($cursos as $curso)
                <h4>{{$curso->datoscurso->Nombre}}</h4>
                @if($curso->variables)
                    <div class="row">
                        <table class="table table-bordered" width="100%">
                            <thead>
                            <tr>
                                <th width="5%">N°</th>
                                <th width="10%">Criterio</th>
                                <th width="45%">Descripción</th>
                                <th width="20%">Peso</th>
                                <th width="20%">Nota</th>
                            </tr>
                            </thead>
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
                                            <td class="pad-no text-right">{{$detalle->valor}}</td>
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
                                    {{round($curso->promedio,2)}}
                                    {{--
                                    @if($variables->whereLoose('tipo','1')->whereLoose('curso_programado_id', $curso->CursoProgramado)->sum('peso')!=0)
                                        {{round($variables->whereLoose('tipo','1')->whereLoose('curso_programado_id', $curso->CursoProgramado)->sum('nota')/$variables->whereLoose('tipo','1')->whereLoose('curso_programado_id', $curso->CursoProgramado)->sum('peso'))}}
                                    @endif--}}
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
                                </tr>
                            @endif
                            </tfoot>
                        </table>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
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