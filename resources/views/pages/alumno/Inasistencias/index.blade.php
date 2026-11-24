@extends('layouts.nifty3.app')
@section('pagetitle', 'Reporte de inasistencias - ' . encode($alumno->NombreCompleto))

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Alumno</a></li>
            <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ encode($alumno->NombreCompleto) }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Inasistencias</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">
        Reportes: {{ encode($alumno->NombreCompleto) }}
        <small class="fs-5">{{ $alumno->getId() }}</small>
    </h1>
    <p class="lead mb-0">Escuela: {{ encode($alumno->escuela->nombre) }}</p>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Consolidado de Control de Asistencia del Estudiante</h5>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <table class="table table-bordered table-sm mb-0" style="font-size: 13px">
                        <thead class="table-light">
                            <tr>
                                <th colspan="2">Leyenda</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center" style="width: 50px">
                                    <span class="badge bg-info rounded-pill">P</span>
                                </td>
                                <td>Presente</td>
                            </tr>
                            <tr>
                                <td class="text-center">
                                    <span class="badge bg-danger rounded-pill">A</span>
                                </td>
                                <td>Ausente</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-8 col-lg-6">
                    <table class="table table-bordered table-sm mb-0" style="font-size: 13px">
                        <thead class="table-light">
                            <tr>
                                <th colspan="2">Definiciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold text-nowrap">Clases Efectivas</td>
                                <td>Son las clases dictadas</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-nowrap">Clases Lectivas</td>
                                <td>Es el total de clases programadas durante el semestre</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12">
                    <table class="table table-bordered table-sm mb-0" style="font-size: 12px">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">REPORTE DEL CONSOLIDADO DE ASISTENCIAS A CLASES</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>

            @foreach ($cursos as $curso)
                <div class="row mt-3">
                    <div class="col-12">
                        <h5 class="mb-2">{{ $curso->curso->Nombre }}</h5>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle" style="font-size: 11px">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center centrar" width="10%">Semanas</th>
                                        @foreach ($curso->sesiones->sortBy('numero_semana')->groupBy('numero_semana') as $semana => $sesiones)
                                            <th class="text-center" colspan="{{ $sesiones->count() }}">
                                                {{ $semana }}
                                            </th>
                                        @endforeach
                                        <th class="text-center centrar colorborde text-nowrap" colspan="4">
                                            Clases Efectivas
                                        </th>
                                        <th class="text-center centrar colorborde text-nowrap" colspan="4">
                                            Clases Lectivas
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="text-center centrar">Sesiones</th>
                                        @foreach ($curso->sesiones->sortBy('numero_semana')->groupBy('numero_semana') as $semana => $sesiones)
                                            @foreach ($sesiones->sortBy('clase_id') as $sesion)
                                                <th class="text-center">
                                                    {{ $sesion->numero_sesion }}
                                                </th>
                                            @endforeach
                                        @endforeach
                                        <th class="text-center centrar colorborde" width="4%">P</th>
                                        <th class="text-center centrar" width="4%">%</th>
                                        <th class="text-center centrar" width="4%">A</th>
                                        <th class="text-center centrar" width="4%">%</th>

                                        <th class="text-center centrar colorborde" width="4%">P</th>
                                        <th class="text-center centrar" width="4%">%</th>
                                        <th class="text-center centrar" width="4%">A</th>
                                        <th class="text-center centrar" width="4%">%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="font-size: 12px">Asistencias</td>
                                        @foreach ($curso->sesiones->sortBy('numero_semana')->groupBy('numero_semana') as $semana => $sesiones)
                                            @foreach ($sesiones->sortBy('clase_id') as $sesion)
                                                <td class="text-center">
                                                    @if ($curso->inasistencias->whereLoose('clase_id', $sesion->clase_id)->whereLoose('Rendimiento', $curso->Rendimiento)->first())
                                                        @if ($curso->inasistencias->whereLoose('clase_id', $sesion->clase_id)->whereLoose('Rendimiento', $curso->Rendimiento)->first()->estado == '-')
                                                            -
                                                        @else
                                                            @if ($curso->inasistencias->whereLoose('clase_id', $sesion->clase_id)->whereLoose('Rendimiento', $curso->Rendimiento)->first()->estado == 'P')
                                                                <span class="badge bg-info">P</span>
                                                            @else
                                                                <span class="badge bg-danger">A</span>
                                                            @endif
                                                        @endif
                                                    @endif
                                                </td>
                                            @endforeach
                                        @endforeach
                                        <td class="text-center colorborde">
                                            {{ $curso->efectivas_presentes }}
                                        </td>
                                        <td class="text-center">
                                            {{ $curso->efectivas_presentes_porcentaje }}%
                                        </td>
                                        <td class="text-center">
                                            {{ $curso->efectivas_ausentes }}
                                        </td>
                                        <td class="text-center">
                                            {{ $curso->efectivas_ausentes_porcentaje }}%
                                        </td>

                                        <td class="text-center colorborde">
                                            {{ $curso->lectivas_presentes }}
                                        </td>
                                        <td class="text-center">
                                            {{ $curso->lectivas_presentes_porcentaje }}%
                                        </td>
                                        <td class="text-center">
                                            {{ $curso->lectivas_ausentes }}
                                        </td>
                                        <td class="text-center">
                                            {{ $curso->lectivas_ausentes_porcentaje }}%
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection

@section('css')
    <style>
        td,
        th,
        thead,
        tr,
        tbody,
        table,
        tfoot {
            page-break-inside: avoid !important;
        }

        .centrar {
            vertical-align: middle !important;
            font-size: 13px !important;
        }

        .colorborde {
            border-left: 2px solid var(--bs-info) !important;
        }
    </style>
@endsection
