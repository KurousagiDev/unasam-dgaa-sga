@extends('layout.principal')

{{-- Titulo --}}
@section('pagetitle', 'Prorateo de pagos docentes')

@section('title')
    <h1 class="page-header text-overflow">Reporte de productividad docente</h1>
    <p class="text-light">Semestre {{ $semestre->Semestre }}</p>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="tab-base">

                <!--Nav tabs-->
                <ul class="nav nav-tabs tabs-right">
                    <li>
                        <a data-toggle="tab" href="#demo-rgt-tab-1">Resumen</a>
                    </li>
                    <li class="active">
                        <a data-toggle="tab" href="#demo-rgt-tab-2">Integrados <span
                                  class="badge badge-success">{{ $cursos_integrados->count() }}</span></a>
                    </li>
                    <li>
                        <a data-toggle="tab" href="#demo-rgt-tab-3">No integrados</a>
                    </li>
                </ul>

                <!--Tabs Content-->
                <div class="tab-content">
                    <div id="demo-rgt-tab-1" class="tab-pane fade">
                        @foreach ($cursos_integrados as $curso)
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h3>{{ $curso->docente->nombre_completo }}</h3>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <h4>{{ $curso->padre->curso->nombre }}
                                            <small>{{ $curso->padre->curso->codigo }}</small>
                                        </h4>
                                    </div>
                                    <div class="col-md-2">
                                        <h5><span class="label label-mint">Curso Integrado</span></h5>
                                    </div>
                                    <div class="col-md-2">
                                        <h5>
                                            <span
                                                  class="label label-{{ $curso->horas_dictadas / ($curso->horas > 0 ? $curso->horas : 1) >= 0.75 ? 'success' : ($curso->horas_dictadas / ($curso->horas > 0 ? $curso->horas : 1) >= 0.25 ? 'warning' : 'danger') }}">Horas
                                                dictadas: {{ $curso->horas_dictadas }}
                                                /{{ $curso->horas > 0 ? $curso->horas : 1 }}</span>
                                        </h5>
                                    </div>
                                    <div class="col-md-4">
                                        <h4>Total correspondiente: S/. {{ sprintf('%.2f', $curso->costo_dictado) }}
                                            <small>de S/. {{ sprintf('%.2f', $curso->costo_total) }}</small>
                                        </h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>Detalles</h5>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table class="table table-bordered table-condensed">
                                            <thead>
                                                <tr>
                                                    <th>Escuela</th>
                                                    <th>Código</th>
                                                    <th>Curso</th>
                                                    <th>Alumnos</th>
                                                    <th>Horas esperadas</th>
                                                    <th>Horas dictadas</th>
                                                    <th>Monto esperado</th>
                                                    <th>Monto dictado</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="8" class="text-bold text-center">Curso padre</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ $curso->padre->escuela->nombre }}</td>
                                                    <td>{{ $curso->padre->curso->curricula }}</td>
                                                    <td>{{ $curso->padre->curso->nombre }}</td>
                                                    <td class="text-right">{{ $curso->padre->alumnos }}</td>
                                                    <td class="text-right">{{ $curso->horas }}</td>
                                                    <td class="text-right">{{ $curso->horas_dictadas }}</td>
                                                    <td class="text-right">
                                                        S/. {{ sprintf('%.2f', $curso->padre->costo_total) }}</td>
                                                    <td class="text-right">
                                                        S/. {{ sprintf('%.2f', $curso->padre->costo_dictado) }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="8" class="text-bold text-center">Cursos hijo</td>
                                                </tr>
                                                @foreach ($curso->hijos as $hijo)
                                                    <tr>
                                                        <td>{{ $hijo->escuela->nombre }}</td>
                                                        <td>{{ $hijo->curso->curricula }}</td>
                                                        <td>{{ $hijo->curso->nombre }}</td>
                                                        <td class="text-right">{{ $hijo->alumnos }}</td>
                                                        <td class="text-right">{{ $curso->horas }}</td>
                                                        <td class="text-right">{{ $curso->horas_dictadas }}</td>
                                                        <td class="text-right">
                                                            S/. {{ sprintf('%.2f', $hijo->costo_total) }}</td>
                                                        <td class="text-right">
                                                            S/. {{ sprintf('%.2f', $hijo->costo_dictado) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <hr>
                        @endforeach
                    </div>
                    <div id="demo-rgt-tab-2" class="tab-pane fade active in">
                        <div class="row">
                            <div class="col-md-8">
                                <h3>Cursos Integrados</h3>
                            </div>
                            
                            <div class="col-md-4">
                                <button class="btn btn-primary" onclick="exportToExcel()">Exportar a Excel</button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 table-responsive" id="table-container">
                                <table class="table table-bordered table-condensed" style="font-size: 11px">
                                    <thead>
                                        <tr>
                                            <th colspan="10" class="text-center border-first">Padre</th>
                                            <th colspan="5" class="text-center border-first">Hijo</th>
                                            <th colspan="4" class="text-center border-first">Total</th>
                                        </tr>
                                        <tr>
                                            <th class="border-start">N°</th>
                                            <th class="border-start">Tipo</th>
                                            <th class="border-start">Escuela</th>
                                            <th class="border-center">Código</th>
                                            <th class="border-center">Currícula</th>
                                            <th class="border-center">Docente</th>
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

                                            <th class="border-start">Horas</th>
                                            <th class="border-start">Alumnos</th>
                                            <th class="border-center">Pago esperado</th>
                                            <th class="border-end">Pago real</th>
                                        </tr>
                                    </thead>
                                    <tbody class="border-all">
                                        @foreach ($cursos_integrados as $key => $curso)
                                            @foreach ($curso->hijos as $key2 => $hijo)
                                                <tr
                                                    class="{{ count($curso->hijos) == 1 ? 'border-all' : ($key2 == 0 ? 'border-first' : ($key2 == count($curso->hijos) ? 'border-last' : 'border-middle')) }}">
                                                    @if ($key2 == 0)
                                                        <td rowspan="{{ count($curso->hijos) }}" class="padre">
                                                            {{ $key + 1 }}
                                                        </td>
                                                        <td rowspan="{{ count($curso->hijos) }}" class="padre">
                                                            {{ $curso->tipo }}
                                                        </td>
                                                        <td rowspan="{{ count($curso->hijos) }}" class="padre">
                                                            {{ $curso->padre->escuela->abreviacion }}
                                                        </td>
                                                        <td rowspan="{{ count($curso->hijos) }}" class="padre">
                                                            {{ $curso->padre->curso->codigo }}
                                                        </td>
                                                        <td rowspan="{{ count($curso->hijos) }}" class="padre">
                                                            {{ $curso->padre->curso->curricula }}
                                                        </td>
                                                        <td rowspan="{{ count($curso->hijos) }}" class="padre">
                                                            {{ $curso->padre->curso->nombre }}
                                                        </td>
                                                        <td rowspan="{{ count($curso->hijos) }}" class="padre">
                                                            {{ $curso->docente->nombre_completo }}
                                                        </td>
                                                        <td rowspan="{{ count($curso->hijos) }}" class="padre text-right">
                                                            {{ $curso->padre->alumnos }}
                                                        </td>
                                                        <td rowspan="{{ count($curso->hijos) }}"
                                                            style="white-space: nowrap"
                                                            class="padre text-right">
                                                            S/. {{ sprintf('%.2f', $curso->padre->costo_total) }}
                                                        </td>
                                                        <td rowspan="{{ count($curso->hijos) }}"
                                                            style="white-space: nowrap"
                                                            class="padre text-right border-end">
                                                            S/. {{ sprintf('%.2f', $curso->padre->costo_dictado) }}
                                                        </td>
                                                    @endif
                                                    <td>{{ $hijo->escuela->abreviacion }}</td>
                                                    <!--td>{{ $hijo->curso->codigo }}</td>
                                                <td>{{ $hijo->curso->curricula }}</td-->
                                                    <td>{{ $hijo->curso->nombre }}</td>
                                                    <td class="text-right">{{ $hijo->alumnos }}</td>
                                                    <td class="text-right" style="white-space: nowrap">
                                                        S/. {{ sprintf('%.2f', $hijo->costo_total) }}
                                                    </td>
                                                    <td class="text-right" style="white-space: nowrap">
                                                        S/. {{ sprintf('%.2f', $hijo->costo_dictado) }}
                                                    </td>
                                                    @if ($key2 == 0)
                                                        <td rowspan="{{ count($curso->hijos) }}"
                                                            class="padre text-right border-start">
                                                            {{ $curso->horas }}
                                                        </td>
                                                        <td rowspan="{{ count($curso->hijos) }}"
                                                            class="padre text-right border-start">
                                                            {{ $curso->alumnos }}
                                                        </td>
                                                        <td rowspan="{{ count($curso->hijos) }}"
                                                            style="white-space: nowrap"
                                                            class="padre text-right">
                                                            S/. {{ sprintf('%.2f', $curso->costo_total) }}
                                                        </td>
                                                        <td rowspan="{{ count($curso->hijos) }}"
                                                            style="white-space: nowrap"
                                                            class="padre text-right border-end text-bold">
                                                            S/. {{ sprintf('%.2f', $curso->costo_dictado) }}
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
                    <div id="demo-rgt-tab-3" class="tab-pane fade">
                        <div class="row">
                            <div class="col-md-8">
                                <h3>Cursos No integrados</h3>
                            </div>
                            <div class="col-md-4 text-right">
                                <button class="btn btn-primary" onclick="exportToExcelNoIntegrados()">Exportar a Excel</button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table table-bordered table-condensed" style="font-size: 11px" id="tabla_no_integrados">
                                    <thead>
                                        <tr>
                                            <th>Escuela</th>
                                            <th>Currícula</th>
                                            <th>Código</th>
                                            <th>Docente</th>
                                            <th>Curso</th>
                                            <th>Alumnos</th>
                                            <th>Horas esperadas</th>
                                            <th>Pago esperado</th>
                                            <th>Horas reales</th>
                                            <th>Pago real</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($cursos_no_integrados as $key => $c)
                                            <tr>
                                                <td>{{ $c->escuela->nombre }}</td>
                                                <td>{{ $c->curricula }}</td>
                                                <td>{{ $c->codigo }}</td>
                                                <td>{{ $c->docente->nombre_completo }}</td>
                                                <td>{{ $c->nombre }}</td>
                                                <td>{{ $c->alumnos }}</td>
                                                <td class="text-right" style="white-space: nowrap">{{ $c->horas }}</td>
                                                <td class="text-right" style="white-space: nowrap">S/. {{ sprintf('%.2f', $c->costo_total) }}</td>
                                                <td class="text-right" style="white-space: nowrap">{{ $c->horas_dictadas }}</td>
                                                <td class="text-bold text-right" style="white-space: nowrap">
                                                    S/. {{ sprintf('%.2f', $c->ad_honorem ? 0 : $c->costo_dictado) }} {{ $c->ad_honorem ? '(' . $c->observaciones . ')' : '' }}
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
        </div>
    </div>
@endsection
@section('js')
    <script>
        function exportToExcel() {
            var location = 'data:application/vnd.ms-excel;base64,';
            var excelTemplate = '<html> ' +
                '<head> ' +
                '<meta http-equiv="content-type" content="text/plain; charset=UTF-8"/> ' +
                '</head> ' +
                '<body> ' +
                document.getElementById("table-container").innerHTML +
                '</body> ' +
                '</html>'
            window.location.href = location + window.btoa(excelTemplate);
        }

        function exportToExcelNoIntegrados() {
            // Datatable to Excel
            $('#tabla_no_integrados').DataTable();
        }
    </script>
@endsection
@section('css')
    <style>
        .padre,
        tr,
        td,
        th {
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
