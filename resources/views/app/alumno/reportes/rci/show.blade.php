@extends('print.layout')

@section('title', 'RCI - ' . $alumno->getId())

@section('content')
    <div class="container">
        @include('auth._header')
        <div class="row">
            <div class="col-xs-8">
                <h1>Record Curricular Integral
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
                <h3>{{$alumno->NombreCompleto}}
                    <small>{{$alumno->getId()}}</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p>
                    <strong>Escuela: </strong>{{$alumno->escuela->nombre}}
                </p>
            </div>
            <div class="col-xs-4">
                <p><strong>Currícula: </strong>{{$alumno->Curricula}}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h4>Cursos</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed" width="100%">
                    <thead>
                    <tr style="page-break-inside: avoid">
                        <th class="text-center">CODIGO</th>
                        <th>NOMBRE DE LA ASIGNATURA</th>
                        <th class="text-center">Tipo</th>
                        <th class="text-center">Con</th>
                        <th class="text-center">Cre.</th>
                        <th class="text-center">Sem</th>
                        <th class="text-center">Veces</th>
                        <th class="text-center">Prom</th>
                        <th class="text-center">TA</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($ciclos as $ciclo)
                        <tr class="text-bold bg-gray">
                            <td colspan="9">{{$ciclo->datos->romano}} ciclo</td>
                        </tr>
                        @foreach($ciclo->cursos as $curso)
                            <tr>
                                <td width="6%" class="pad-hor text-center">{{$curso->codigo}}</td>
                                <td class="pad-hor">{{$curso->nombre}}</td>
                                <td width="3%" class="pad-hor text-center">{{$curso->tipo}}</td>
                                <td width="3%"
                                    class="pad-hor text-center">{{$curso->promedio?'A':($curso->llevable?'[P]':'')}}</td>
                                <td width="3%" class="pad-hor text-right">{{$curso->numero_creditos}}</td>
                                <td width="5%" class="pad-hor text-center">{{$curso->semestre}}</td>
                            <!--td width="3%" class="pad-hor text-right">{{$curso->aprobado?$curso->veces + 1:''}}</td-->
                                <td width="3%" class="pad-hor text-right text-black">
                                    @if(!$curso->aprobado)
                                        @if($curso->veces == 2)
                                            <i class="fa fa-exclamation-circle text-warning"></i>
                                        @elseif($curso->veces == 3)
                                            <i class="fa fa-warning text-danger"></i>
                                        @elseif($curso->veces >= 4)
                                            <i class="fa fa-close text-danger"></i>
                                        @endif
                                    @endif
                                        {{$curso->aprobado?$curso->veces + 1:$curso->veces}}
                                </td>
                                <td width="3%" class="pad-hor text-right">{{$curso->promedio}}</td>
                                <td width="3%" class="pad-hor text-center">{{$curso->tipo_aprobacion}}</td>
                            </tr>
                        @endforeach
                        <tr class="text-bold">
                            <td colspan="3" class="text-right"><b>Créditos aprobados: </b></td>
                            <td colspan="2" class="text-right">
                                {{$ciclo->cursos->where('aprobado', true)->sum('numero_creditos')}}
                                /{{$ciclo->cursos->sum('numero_creditos')}}
                            </td>
                            <td colspan="2" class="text-right"><b>Promedio:</b></td>
                            <td colspan="2" class="text-right">
                                {{sprintf('%.2f',$ciclo->cursos->where('aprobado', true)->sum('promedio_por_creditos')/($ciclo->cursos->where('aprobado', true)->sum('numero_creditos') ? : 1))}}
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-7">
                <h4>Resumen</h4>
            </div>
            <div class="col-xs-5">
                <h4>En los cursos matriculados</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p><b>Total de créditos obligatorios aprobados: </b></p>
            </div>
            <div class="col-xs-1 text-right">
                <p>{{$datos->obligatorios_aprobados}}/{{$alumno->curricula->CreditosMinimosObligatorios}}</p>
            </div>
            <div class="col-xs-4 col-xs-offset-2">
                <p><b>Promedio ponderado acumulado:</b></p>
            </div>
            <div class="col-xs-1 text-right">
                <p>{{sprintf('%.2f',$datos->promedio_ponderado_acumulado)}}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <p><b>Total de créditos electivos aprobados:</b></p>
            </div>
            <div class="col-xs-1 text-right">
                <p>{{$datos->electivos_aprobados}}/{{$alumno->curricula->CreditosMinimosElectivos}}</p>
            </div>
            <div class="col-xs-4 col-xs-offset-2">
                <p><b>Promedio ponderado en el semestre anterior:</b></p>
            </div>
            <div class="col-xs-1 text-right">
                <p>{{sprintf('%.2f', $datos->promedio_semestre_anterior)}}</p>
            </div>
        </div>
        
        <!--div class="row">
            <div class="col-xs-7">
                <h4>En su currícula actual</h4>
            </div>
            <div class="col-xs-5">
                <h4>{{sprintf('%.2f', $datos->promedio_semestre_anterior)}}</h4>
            </div>
        </!--div-->
    </div>
@endsection
@section('css')
    <style>
        .pad-hor {
            padding: 0 5px 0 5px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
    </style>
@endsection