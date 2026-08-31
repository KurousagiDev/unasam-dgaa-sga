@extends('layouts.nifty3.app')
@section('pagetitle', 'Horarios - ' . $alumno->NombreCompleto)

{{-- Cabecera --}}
@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Alumno</a></li>
                    <li class="breadcrumb-item"><a
                            href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Horarios</li>
                </ol>
            </nav>
            <!-- END : Breadcrumb -->
            <h1 class="page-title mb-0 mt-2">Horarios</h1>
            <p class="lead">
                Vea su horario personalizado del semestre {{ $semestre->Semestre }}.
            </p>
        </div>
        <div class="align-self-center">
            <div class="d-inline-flex justify-content-end pt-xl-5 gap-2 ms-auto">
                <a href="{{ route('alumno.horario.show', [$alumno, 'semestre' => $semestre->Semestre, 'pdf' => 1]) }}"
                    class="btn btn-light hstack gap-2">
                    <i class="pli-printer icon-2x fs-4"></i>
                    <span class="vr"></span>
                    Imprimir
                </a>
            </div>
        </div>
    </div>
@endsection
{{-- Content --}}
@section('content')

    <div class="row g-3">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <h5 class="card-title">Cursos y docentes</h5>
                        <table class="table table-sm table-bordered">
                            <tbody>
                                @foreach ($titulos as $key => $titulo)
                                    <tr>
                                        <th style="background-color: {{ $titulo->first()->color }}" width="5%">
                                            [{{ sprintf('%02d', $key) }}]
                                        </th>
                                        <th colspan="6" width="95%">
                                            {{ encode($titulo->first() ? $titulo->first()->nombre_curso : '??') }}</th>
                                    </tr>
                                    <tr>
                                        <th style="background-color: {{ $titulo->first()->color }}"></th>
                                        <th width="10%">Teoría</th>
                                        <th width="5%">
                                            {{ $titulo->where('TipoHora', 'T')->first() ? $titulo->where('TipoHora', 'T')->first()->Seccion : '??' }}
                                        </th>
                                        <td>{{ encode($titulo->where('TipoHora', 'T')->first() ? $titulo->where('TipoHora', 'T')->first()->docente : '??') }}
                                        </td>
                                        <th width="10%">Práctica</th>
                                        <th width="5%">
                                            {{ $titulo->where('TipoHora', 'P')->first() ? $titulo->where('TipoHora', 'P')->first()->Grupo : '??' }}
                                        </th>
                                        <td>{{ encode($titulo->where('TipoHora', 'P')->first() ? $titulo->where('TipoHora', 'P')->first()->docente : '??') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <h5 class="card-title">Horario personalizado</h5>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr class="bold">
                                    <th width="10%">HORA</th>
                                    <th width="15%">LUNES</th>
                                    <th width="15%">MARTES</th>
                                    <th width="15%">MIERCOLES</th>
                                    <th width="15%">JUEVES</th>
                                    <th width="15%">VIERNES</th>
                                    <th width="15%">SABADO</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $hora = 7;
                                $index = 1;
                                ?>
                                @if (count($horario) > 0)
                                    @foreach ($horas as $hora)
                                        <tr>
                                            <td style="white-space: nowrap" class="text-center p-0">
                                                {{ $hora->hora_inicio }} - {{ $hora->hora_fin }}
                                            </td>
                                            @for ($j = 0; $j < 6; $j++)
                                                {{-- */; $x = $horario->get($hora->id + ($j*13)); /* --}}
                                                <td class="text-center p-0">
                                                    <div class="d-flex vstack">
                                                        @if (is_array($x) || is_object($x))
                                                            @foreach ($x as $curso)
                                                                <!--div style="background-color: {{ $curso->color }}; color: #000;
                                                                height: {{ 100 / (count($x) ?: 1) }}%; vertical-align: middle" class="p-2">
                                                                    [{{ sprintf('%02d', $curso->Numero) }}] [{{ $curso->Ambiente }}
                                                                    - {{ $curso->TipoHora }}]
                                                                </div-->
                                                                <div style="background-color: {{ $curso->color }}; color: #000; margin: 0;"
                                                                    class="p-2 mar-none">
                                                                    [{{ sprintf('%02d', $curso->Numero) }}]
                                                                    [{{ $curso->Ambiente }}
                                                                    - {{ $curso->TipoHora }}]
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </td>
                                            @endfor
                                        </tr>
                                        @if ($hora->id == 113)
                                            <tr style="background-color: #c8c8c8; color: #000000;" class="text-center">
                                                <td colspan="7">
                                                    <h5
                                                        style="font-weight: bold; margin: 0; font-family: 'Actor';">
                                                        Descanso</h5>
                                                </td>
                                            </tr>
                                        @endif
                                        @if ($hora->id == 6)
                                            <tr style="background-color: #8e8d96; color: #fff;" class="text-center">
                                                <td colspan="7">
                                                    <h5
                                                        style="font-weight: bold; margin: 0; font-family: 'Actor';">
                                                        REFRIGERIO</h5>
                                                </td>
                                            </tr>
                                        @endif
                                        @if ($hora->id == 119)
                                            <tr style="background-color: #c8c8c8; color: #000000;" class="text-center">
                                                <td colspan="7">
                                                    <h5
                                                        style="font-weight: bold; margin: 0; font-family: 'Actor';">
                                                        Descanso</h5>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=actor:400" rel="stylesheet" />
@endsection
@section('js')

@endsection
