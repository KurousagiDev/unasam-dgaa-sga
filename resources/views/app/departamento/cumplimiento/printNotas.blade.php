@extends('print.layout')

@section('title', 'Supervisión del cumplimiento de ingreso de notas al SGA - ' . $semestre . ' - ' . $departamento_academico->nombre)

{{-- Contenido --}}
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() . '/images/logo_frase_md.png' }}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-10">
                <h1>Supervisión del cumplimiento de ingreso de notas al SGA
                    <small>{{ $semestre }}</small>
                </h1>
            </div>
            <div class="col-xs-2 pull-right">
                <div class="text-right">
                    {{ Carbon::now() }}
                    <br>
                    {{ user()->getId() }}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>{{ $departamento_academico->nombre }}
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered table-condensed pad-top" id="docentes_table"
                               style="font-size: 11px">
                            <thead>
                                <tr class="bg-gray">
                                    <th class="text-center">Docente</th>
                                    <th colspan="2" class="text-center">Registro <br> de notas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($docentes as $index => $docente)
                                    @foreach ($docente->cursoprogramado as $index2 => $curso)
                                        <tr>
                                            @if($index2 === 0)
                                                <td width="20%" class="text-center text-primary"
                                                    rowspan="{{ $docente->cursoprogramado->count() > 0 ? $docente->cursoprogramado->count() : 1 }}">
                                                    {{ $docente->nombre_completo }}
                                                    <br>
                                                    <h4 class="text-muted">
                                                        {{ $docente->total_formulas_con_notas }} / {{ $docente->total_formulas }} ({{ $docente->porcentaje }}%)
                                                    </h4>
                                                </td>
                                            @endif
                                            <td width="30%">
                                                <h6 class="mar-no">{{ $curso->nombre_curso }}</h6>
                                                <div>{{ $curso->codigo_curso }} {{ $curso->nombre_escuela }}, Sección: {{ $curso->seccion }}</div>
                                                <br>
                                                <h6 class="text-muted">
                                                    {{ $curso->total_formulas_con_notas }} / {{ $curso->total_formulas }} ({{ $curso->porcentaje }}%)
                                                </h6>
                                            </td>
                                            <td>
                                                <table class="table table-bordered table-condensed">
                                                    <tbody>
                                                        @foreach ($curso->formulas_ingresables as $formula)
                                                            <tr>
                                                                <td width="5%" class="text-nowrap"> {{ $formula->variable }} </td>
                                                                <td width="45%"> {{ $formula->descripcion }} </td>
                                                                <td class="text-center" width="15%">
                                                                    <span><b>{{ $formula->fecha_programada }}</b></span>
                                                                </td>
                                                                @if(!$formula->es_en_el_futuro)
                                                                <td class="text-center">
                                                                    @if($formula->notas_ingresadas_count > 0)
                                                                    <span class="label label-success">Ingresado</span>
                                                                    @else
                                                                    <span class="label label-danger">No ingresado</span>
                                                                    @endif
                                                                </td>
                                                                @else
                                                                <td class="text-center text-muted">
                                                                    -
                                                                </td>
                                                                @endif
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </td>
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
@endsection
@section('css')
    <style>
        .label {
            padding: 5px !important;
            font-size: 100%;
        }

        td {
            vertical-align: middle !important;
        }
    </style>
@endsection
