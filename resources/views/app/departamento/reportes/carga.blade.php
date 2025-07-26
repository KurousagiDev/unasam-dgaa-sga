@extends('print.layout')

@section('title', 'Resumen de carga académica - ' . $semestre->Semestre)

@section('content')
    <div class="container">
        @include('auth._header')
        <div class="row">
            <div class="col-xs-8">
                <h1>Resumen de Carga Académica</h1>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{ Carbon::now()->format('d/m/Y H:i') }}
                    <br>
                    {{ user()->getId() }}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h3>{{ $semestre->Semestre }}
                    <small>Semestre</small>
                </h3>
            </div>
        </div>

        @php
            // Agrupar datos por facultad y departamento para los resúmenes
            $docentes_agrupados = collect($docentes);
            $por_facultad = $docentes_agrupados->groupBy('facultad');
            $por_departamento = $docentes_agrupados->groupBy('departamento');
        @endphp

        <!-- Resumen por Facultad -->
        <div class="row">
            <div class="col-xs-12">
                <h3>Resumen por Facultad</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr class="bg-primary">
                            <th class="text-center">Facultad</th>
                            <th class="text-center">Total Docentes</th>
                            <th class="text-center">Total Horas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($por_facultad as $facultad => $docentes_facultad)
                            <tr>
                                <td class="text-left"><strong>{{ $facultad }}</strong></td>
                                <td class="text-center">{{ $docentes_facultad->count() }}</td>
                                <td class="text-center"><strong>{{ $docentes_facultad->sum('horas') }}</strong></td>
                            </tr>
                        @endforeach
                        <tr class="bg-gray text-bold">
                            <td class="text-right"><strong>TOTAL GENERAL</strong></td>
                            <td class="text-center"><strong>{{ $docentes_agrupados->count() }}</strong></td>
                            <td class="text-center"><strong>{{ $docentes_agrupados->sum('horas') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Resumen por Departamento -->
        <div class="row">
            <div class="col-xs-12">
                <h3>Resumen por Departamento Académico</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr class="bg-info text-dark">
                            <th class="text-center">Facultad</th>
                            <th class="text-center">Departamento Académico</th>
                            <th class="text-center">Total Docentes</th>
                            <th class="text-center">Total Horas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($por_departamento as $departamento => $docentes_depto)
                            <tr>
                                <td class="text-left">{{ $docentes_depto->first()->facultad }}</td>
                                <td class="text-left"><strong>{{ $departamento }}</strong></td>
                                <td class="text-center">{{ $docentes_depto->count() }}</td>
                                <td class="text-center"><strong>{{ $docentes_depto->sum('horas') }}</strong></td>
                            </tr>
                        @endforeach
                        <tr class="bg-gray text-bold">
                            <td class="text-right" colspan="2"><strong>TOTAL GENERAL</strong></td>
                            <td class="text-center"><strong>{{ $docentes_agrupados->count() }}</strong></td>
                            <td class="text-center"><strong>{{ $docentes_agrupados->sum('horas') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        @foreach ($por_facultad as $facultad => $docentes_facultad)
            <!-- Crear una tabla que contenga todo el contenido de la facultad -->
            <table class="facultad-container" style="page-break-inside: avoid !important; width: 100%; border: none; margin: 0; padding: 0; page-break-before: always;">
                <tr>
                    <td style="border: none; padding: 0; vertical-align: top;">
                        <!-- Encabezado de Facultad -->
                        <div class="row">
                            <div class="col-xs-12">
                                <h4 class="text-primary"
                                    style="margin-top: 30px; margin-bottom: 20px; padding: 10px; background-color: #f8f9fa; border-left: 4px solid #007bff; page-break-after: avoid !important;">
                                    <i class="fa fa-university"></i> {{ $facultad }}
                                    <small class="pull-right">Total: {{ $docentes_facultad->sum('horas') }} horas</small>
                                </h4>
                            </div>
                        </div>

                        @foreach ($docentes_facultad->groupBy('departamento') as $departamento => $docentes_depto)
                        <div class="departamento-section" style="page-break-inside: avoid !important; display: table; width: 100%;">
                            <!-- Encabezado de Departamento -->
                            <div class="row">
                                <div class="col-xs-12">
                                    <h5 class="text-info"
                                        style="margin-top: 20px; margin-bottom: 15px; padding: 8px; background-color: #e9f7ff; border-left: 3px solid #17a2b8;">
                                        <i class="fa fa-building"></i> {{ $departamento }}
                                        <small class="pull-right">Subtotal: {{ $docentes_depto->sum('horas') }} horas</small>
                                    </h5>
                                </div>
                            </div>

                            <!-- Tabla de docentes del departamento -->
                            <div class="row">
                                <div class="col-xs-12">
                                    <table class="table table-bordered table-condensed" style="margin-bottom: 0; page-break-inside: avoid !important;">
                                        <thead>
                                            <tr class="bg-warning">
                                                <th class="text-center">Docente</th>
                                                <th class="text-center">Horas</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($docentes_depto as $docente)
                                                <tr style="page-break-inside: avoid !important;">
                                                    <td class="text-left">{{ $docente->docente_nombre }}</td>
                                                    <td class="text-center"><strong>{{ $docente->horas }}</strong></td>
                                                </tr>
                                            @endforeach
                                            <tr class="text-bold bg-light-gray" style="page-break-inside: avoid !important;">
                                                <td class="text-right"><strong>Subtotal {{ $departamento }}:</strong></td>
                                                <td class="text-center"><strong>{{ $docentes_depto->sum('horas') }}</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach

                        <!-- Total de la facultad -->
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="alert alert-info" style="margin-top: 10px; margin-bottom: 30px;">
                                    <strong><i class="fa fa-calculator"></i> Total {{ $facultad }}: {{ $docentes_facultad->sum('horas') }} horas</strong>
                                    <span class="pull-right">{{ $docentes_facultad->count() }} docentes</span>
                                </div>
                            </div>
                        </div>

                    </td>
                </tr>
            </table>
        @endforeach

        <!-- Estadísticas adicionales -->
        <div class="row">
            <div class="col-xs-6">
                <h4>Estadísticas Generales</h4>
                <p><b>Total de docentes:</b> {{ $docentes_agrupados->count() }}</p>
                <p><b>Total de horas asignadas:</b> {{ $docentes_agrupados->sum('horas') }}</p>
                <p><b>Promedio de horas por docente:</b> {{ number_format($docentes_agrupados->avg('horas'), 2) }}</p>
                <p><b>Total de facultades:</b> {{ $por_facultad->count() }}</p>
                <p><b>Total de departamentos:</b> {{ $por_departamento->count() }}</p>
            </div>
            <div class="col-xs-6">
                <h4>Información del Reporte</h4>
                <p><b>Fecha de generación:</b> {{ Carbon::now()->format('d/m/Y H:i:s') }}</p>
                <p><b>Usuario:</b> {{ user()->NombreCompleto ?? user()->getId() }}</p>
                <p><b>Semestre:</b> {{ $semestre->Semestre }}</p>
                @if (isset($semestre->descripcion))
                    <p><b>Descripción:</b> {{ $semestre->descripcion }}</p>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        .pad-lft {
            padding-left: 15px !important;
        }

        .pad-lft-2 {
            padding-left: 30px !important;
        }

        .bg-light-gray {
            background-color: #f8f9fa !important;
        }

        .table-condensed td,
        .table-condensed th {
            padding: 4px 8px !important;
            font-size: 11px;
        }

        h3 {
            margin-top: 25px;
            margin-bottom: 15px;
            color: #333;
        }

        tr,
        th,
        td {
            vertical-align: middle;
        }

        .text-bold {
            font-weight: bold !important;
        }

        @media print {
            .page-break {
                page-break-before: always;
            }
            
            /* CRÍTICO: Usar tabla real para evitar page-break */
            .facultad-container {
                page-break-inside: avoid !important;
                page-break-before: always !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            
            .facultad-container tr,
            .facultad-container td {
                page-break-inside: avoid !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            
            /* Evitar que los departamentos se separen */
            .departamento-section {
                page-break-inside: avoid !important;
                display: table !important;
                width: 100% !important;
            }
            
            /* Asegurar que las tablas de datos no se rompan */
            table.table {
                page-break-inside: avoid !important;
            }
            
            /* CRÍTICO: Evitar que los encabezados queden huérfanos */
            h4, h5 {
                page-break-after: avoid !important;
                page-break-inside: avoid !important;
                orphans: 3;
                widows: 3;
            }
            
            /* Mantener filas de tabla juntas */
            tr {
                page-break-inside: avoid !important;
            }
            
            /* Asegurar que el encabezado de facultad esté con contenido */
            .facultad-container h4 {
                page-break-after: avoid !important;
                page-break-inside: avoid !important;
                orphans: 3;
                widows: 3;
            }
            
            /* Evitar que el primer departamento se separe del encabezado */
            .departamento-section:first-of-type {
                page-break-before: avoid !important;
            }
            
            /* Forzar que haya al menos 3 líneas antes del salto */
            .facultad-container * {
                orphans: 3;
                widows: 3;
            }
        }
    </style>
@endsection
