@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Prorateo de pagos docentes')

@section('title')
    <h1 class="page-header text-overflow">Reporte de pagos docentes</h1>
    <p class="text-light">{{$semestre}}</p>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                @foreach($cursos as $curso)
                    <div class="panel-heading">
                        <h3 class="panel-title">{{$curso->docente->nombre_completo}}</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h4>{{$curso->padre->curso->nombre}}
                                    <small>{{$curso->padre->curso->codigo}}</small>
                                </h4>
                            </div>
                            <div class="col-md-3 text-right">
                                <h3>Total correspondiente:</h3>
                            </div>
                            <div class="col-md-3">
                                <h3>S/. {{sprintf('%.2f',$curso->costo_dictado)}}</h3>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <h5>{{$curso->padre->escuela->nombre}}</h5>
                            </div>
                            <div class="col-md-3">

                            </div>
                            <div class="col-md-3">
                                <h6>de S/. {{sprintf('%.2f',$curso->costo_total)}}</h6>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <table class="table table-bordered table-condensed">
                                    <thead>
                                    <tr>
                                        <th>Horas <br> esperadas <br>(1)</th>
                                        <th>Horas <br> dictadas <br>(2)</th>
                                        <th>Monto <br> por hora <br>(3)</th>
                                        <th>Alumnos en el <br>curso padre <br>(4)</th>
                                        <th>Alumnos en los <br>cursos hijo <br>(5)</th>
                                        <th>Monto real <br>curso padre <br> (2)*(3)*(4)/(4)+(5)</th>
                                        <th>Monto real <br>cursos hijo</th>
                                        <th>Monto real <br>total</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>{{$curso->horas_esperadas}}</td>
                                        <td>{{$curso->horas_dictadas}}</td>
                                        <td>S/. 25.00</td>
                                        <td>{{$curso->padre->alumnos}}</td>
                                        <td>{{$curso->hijos->sum('alumnos')}}</td>
                                        <td>S/. {{sprintf('%.2f',$curso->padre->costo_total)}}</td>
                                        <td>S/. {{sprintf('%.2f',$curso->hijos->sum('costo_total'))}}</td>
                                        <td>S/. {{sprintf('%.2f',$curso->costo_total)}}</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <p><b>Horas esperadas:</b> {{$curso->horas_esperadas}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <p><b>Horas dictadas:</b> {{$curso->horas_dictadas}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <h4>Curso padre</h4>
                            </div>
                            <div class="col-md-2">
                                <h4>Cursos hijo</h4>
                            </div>
                            <div class="col-md-2">
                                <h4>Total</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <h5>Monto esperado: <span
                                            class="text-thin">S/. {{sprintf('%.2f',$curso->padre->costo_total)}}</span>
                                </h5>
                            </div>
                            <div class="col-md-2">
                                <h5>Monto esperado: <span
                                            class="text-thin">S/. {{sprintf('%.2f',$curso->hijos->sum('costo_total'))}}</span>
                                </h5>
                            </div>
                            <div class="col-md-2">
                                <h5>Monto esperado: <span
                                            class="text-thin">S/. {{sprintf('%.2f',$curso->costo_total)}}</span>
                                </h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <h5>Monto real: <span
                                            class="text-thin">S/. {{sprintf('%.2f',$curso->padre->costo_dictado)}}</span>
                                </h5>
                            </div>
                            <div class="col-md-2">
                                <h5>Monto real: <span
                                            class="text-thin">S/. {{sprintf('%.2f',$curso->hijos->sum('costo_dictado'))}}</span>
                                </h5>
                            </div>
                            <div class="col-md-2">
                                <h5>Monto real: <span
                                            class="text-thin">S/. {{sprintf('%.2f',$curso->costo_dictado)}}</span>
                                </h5>
                            </div>
                        </div>
                    </div>
                    <hr>
                @endforeach
            </div>

            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Pagos</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered table-condensed" style="font-size: 11px">
                                <thead>
                                <tr>
                                    <th colspan="7" class="text-center border-first">Padre</th>
                                    <th colspan="5" class="text-center border-first">Hijo</th>
                                    <th colspan="3" class="text-center border-first">Total</th>
                                </tr>
                                <tr>
                                    <th class="border-start">Escuela</th>
                                    <th class="border-center">Código</th>
                                    <th class="border-center">Currícula</th>
                                    <th class="border-center">Nombre</th>
                                    <th class="border-center">Alumnos</th>
                                    <th class="border-center">Pago esperado</th>
                                    <th class="border-end">Pago real</th>

                                    <th class="border-start">Escuela</th>
                                    <!--th>Código</th>
                                    <th>Currícula</th-->
                                    <th class="border-center">Nombre</th>
                                    <th class="border-center">Alumnos</th>
                                    <th class="border-center">Pago esperado</th>
                                    <th class="border-end">Pago real</th>

                                    <th class="border-start">Alumnos</th>
                                    <th class="border-center">Pago esperado</th>
                                    <th class="border-end">Pago real</th>
                                </tr>
                                </thead>
                                <tbody class="border-all">
                                @foreach($cursos as $key=>$curso)
                                    @foreach($curso->hijos as $key2=>$hijo)
                                        <tr class="{{count($curso->hijos)==1?'border-all':($key2==0?'border-first':($key2==count($curso->hijos)?'border-last':'border-middle'))}}">
                                            @if($key2==0)
                                                <td rowspan="{{count($curso->hijos)}}" class="padre">
                                                    {{$curso->padre->escuela->abreviacion}}
                                                </td>
                                                <td rowspan="{{count($curso->hijos)}}" class="padre">
                                                    {{$curso->padre->curso->codigo}}
                                                </td>
                                                <td rowspan="{{count($curso->hijos)}}" class="padre">
                                                    {{$curso->padre->curso->curricula}}
                                                </td>
                                                <td rowspan="{{count($curso->hijos)}}" class="padre">
                                                    {{$curso->padre->curso->nombre}}
                                                </td>
                                                <td rowspan="{{count($curso->hijos)}}" class="padre text-right">
                                                    {{$curso->padre->alumnos}}
                                                </td>
                                                <td rowspan="{{count($curso->hijos)}}"
                                                    style="white-space: nowrap"
                                                    class="padre text-right">
                                                    S/. {{sprintf('%.2f',$curso->padre->costo_total)}}
                                                </td>
                                                <td rowspan="{{count($curso->hijos)}}"
                                                    style="white-space: nowrap"
                                                    class="padre text-right border-end">
                                                    S/. {{sprintf('%.2f',$curso->padre->costo_dictado)}}
                                                </td>
                                            @endif
                                            <td>{{$hijo->escuela->abreviacion}}</td>
                                        <!--td>{{$hijo->curso->codigo}}</td>
                                            <td>{{$hijo->curso->curricula}}</td-->
                                            <td>{{$hijo->curso->nombre}}</td>
                                            <td class="text-right">{{$hijo->alumnos}}</td>
                                            <td class="text-right" style="white-space: nowrap">
                                                S/. {{sprintf('%.2f',$hijo->costo_total)}}
                                            </td>
                                            <td class="text-right" style="white-space: nowrap">
                                                S/. {{sprintf('%.2f',$hijo->costo_dictado)}}
                                            </td>
                                            @if($key2==0)
                                                <td rowspan="{{count($curso->hijos)}}"
                                                    class="padre text-right border-start">
                                                    {{$curso->alumnos}}
                                                </td>
                                                <td rowspan="{{count($curso->hijos)}}"
                                                    style="white-space: nowrap"
                                                    class="padre text-right">
                                                    S/. {{sprintf('%.2f',($curso->costo_total))}}
                                                </td>
                                                <td rowspan="{{count($curso->hijos)}}"
                                                    style="white-space: nowrap"
                                                    class="padre text-right border-end text-bold">
                                                    S/. {{sprintf('%.2f',($curso->costo_dictado))}}
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        .padre {
            vertical-align: middle !important;
        }

        .border-first {
            border-top: 2px solid !important;
            border-right: 2px solid !important;
            border-left: 2px solid !important;
        }

        .border-middle {
            border-right: 2px solid !important;
            border-left: 2px solid !important;
        }

        .border-last {
            border-bottom: 2px solid !important;
            border-right: 2px solid !important;
            border-left: 2px solid !important;
        }

        .border-all {
            border: 2px solid !important;
        }

        .border-start {
            border-top: 2px solid !important;
            border-left: 2px solid !important;
            border-bottom: 2px solid !important;
        }

        .border-center {
            border-top: 2px solid !important;
            border-bottom: 2px solid !important;
        }

        .border-end {
            border-bottom: 2px solid !important;
            border-top: 2px solid !important;
            border-right: 2px solid !important;
        }

        th {
            text-align: center;
        }
    </style>
@endsection