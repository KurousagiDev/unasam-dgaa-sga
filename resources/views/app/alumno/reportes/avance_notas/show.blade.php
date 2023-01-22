@extends('print.layout')

@section('title', 'Avance de notas - ' . $alumno->getId())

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
                        <h1 class="pad-no mar-no">Avance de notas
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
                        <h3>{{$curso->curso->Nombre}}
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

                @if($curso->formulas)
                    @if($curso->Encuesta || $semestre->Semestre != config('settings.semestre') || guard()=='admin')
                        <div class="row pad-all">
                            <table class="table table-bordered table-condensed" style="font-size: 9px; width: 100%">
                                <tr>
                                    <th width="5%">N°</th>
                                    <th width="10%">Criterio</th>
                                    <th width="45%">Descripción</th>
                                    <th width="20%">Peso</th>
                                    <th width="20%">Nota</th>
                                </tr>
                                <tbody>
                                @foreach($curso->formulas as $key=>$variable)
                                    <tr>
                                        <td class="text-bold">{{$key+1}}</td>
                                        <td class="text-bold">{{$variable->variable}}</td>
                                        <td class="text-bold">{{$variable->descripcion}}</td>
                                        <td class="text-bold text-right">{{$variable->peso}}</td>
                                        @if($variable->peso!=0)
                                            <td class="text-bold text-right">
                                                {{round($variable->valor_total/$variable->peso,2)>20?'--':round($variable->valor_total/$variable->peso,2)}}
                                            </td>
                                        @else
                                            <td>
                                                El peso es 0
                                            </td>
                                        @endif
                                    </tr>
                                    @foreach($variable->detalles as $key2=>$detalle)
                                        <tr>
                                            <td class="pad-lft">{{$key+1}}-{{$key2+1}}</td>
                                            <td class="pad-lft">{{$detalle->variable}}</td>
                                            <td class="pad-lft">{{$detalle->descripcion}}</td>
                                            <td class="pad-rgt text-right">{{$detalle->peso}}</td>
                                            @if($detalle->peso!=0)
                                                <td class="pad-rgt text-right">{{round($detalle->valor_total/$detalle->peso,2)>20?'--':round($detalle->valor_total/$detalle->peso,2)}}</td>
                                            @else
                                                <td>El peso es 0</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <td class=""></td>
                                    <td class=""></td>
                                    <td class=""></td>
                                    <td class="text-bold">Promedio</td>
                                    <td class="text-bold text-right">
                                        {{--round($curso->valor_total,2)>20?'--':round($curso->valor_total,2)--}}
                                    </td>
                                </tr>
                                @if($curso->sustitutorio)
                                    <tr>
                                        <td class=""></td>
                                        <td class=""></td>
                                        <td class=""></td>
                                        <td class="text-bold ">Sustitutorio</td>
                                        <td class="text-bold  text-right">
                                            {{$curso->sustitutorio->sustitutorio<=20?$curso->sustitutorio->sustitutorio:'--'}}
                                            ({{$curso->sustitutorio->sustitutorio<=20?$curso->sustitutorio->variable:'--'}}
                                            )
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class=""></td>
                                        <td class=""></td>
                                        <td class=""></td>
                                        <td class="text-bold">Aplazado</td>
                                        <td class="text-bold text-right">
                                            @if(substr($semestre->Semestre, 4, 2) == '-0')
                                                --
                                            @else
                                            {{$curso->sustitutorio->aplazado<=20?$curso->sustitutorio->aplazado:'--'}}
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            Srs. Estudiantes: Se les recuerda y exorta a cumplir puntualmente las normas de índole
                            académico, por lo que se les pide completar la encuesta al
                            desempeño docente dentro de las fechas establecidas.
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

        .pad-lft {
            padding-left: 10px !important;
        }

        .pad-rgt {
            padding-right: 10px !important;
        }
    </style>
@endsection