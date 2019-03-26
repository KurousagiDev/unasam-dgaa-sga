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
                <div class="panel-heading">
                    <h3 class="panel-title">Pagos</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered table-condensed" style="font-size: 11px">
                                <thead>
                                <tr>
                                    <th colspan="6" class="text-center border-first">Padre</th>
                                    <th colspan="4" class="text-center border-first">Hijo</th>
                                    <th colspan="2" class="text-center border-first">Total</th>
                                </tr>
                                <tr>
                                    <th class="border-start">Escuela</th>
                                    <th class="border-center">Código</th>
                                    <th class="border-center">Currícula</th>
                                    <th class="border-center">Nombre</th>
                                    <th class="border-center">Alumnos</th>
                                    <th class="border-end">Pago</th>
                                    <th class="border-start">Escuela</th>
                                    <!--th>Código</th>
                                    <th>Currícula</th-->
                                    <th class="border-center">Nombre</th>
                                    <th class="border-center">Alumnos</th>
                                    <th class="border-end">Pago</th>
                                    <th class="border-start">Alumnos</th>
                                    <th class="border-end">Pago</th>
                                </tr>
                                </thead>
                                <tbody>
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
                                                <td rowspan="{{count($curso->hijos)}}" style="white-space: nowrap"
                                                    class="padre text-right border-end">
                                                    S/. {{sprintf('%.2f',$curso->padre->pago)}}
                                                </td>
                                            @endif
                                            <td>{{$hijo->escuela->abreviacion}}</td>
                                        <!--td>{{$hijo->curso->codigo}}</td>
                                            <td>{{$hijo->curso->curricula}}</td-->
                                            <td>{{$hijo->curso->nombre}}</td>
                                            <td class="text-right">{{$hijo->alumnos}}</td>
                                            <td class="text-right" style="white-space: nowrap">
                                                S/. {{sprintf('%.2f',$hijo->pago)}}</td>
                                            @if($key2==0)
                                                <td rowspan="{{count($curso->hijos)}}" class="padre text-right border-start">
                                                    {{$curso->alumnos}}
                                                </td>
                                                <td rowspan="{{count($curso->hijos)}}" style="white-space: nowrap"
                                                    class="padre text-right border-end">
                                                    S/. {{sprintf('%.2f',($curso->hijos->sum('pago') + $curso->padre->pago))}}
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