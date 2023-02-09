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
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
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
                <a href="{{ route('alumno.horario.show', [$alumno, 'semestre' => $semestre->Semestre, 'pdf' => 1]) }}" class="btn btn-light hstack gap-2">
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
                                        <th colspan="6"
                                            width="95%">{{ utf8_encode($titulo->first() ? $titulo->first()->nombre_curso : '??') }}</th>
                                    </tr>
                                    <tr>
                                        <th style="background-color: {{ $titulo->first()->color }}"></th>
                                        <th width="10%">Teoría</th>
                                        <th width="5%">{{ $titulo->where('TipoHora', 'T')->first() ? $titulo->where('TipoHora', 'T')->first()->Seccion : '??' }}</th>
                                        <td>{{ utf8_encode($titulo->where('TipoHora', 'T')->first() ? $titulo->where('TipoHora', 'T')->first()->docente : '??') }}</td>
                                        <th width="10%">Práctica</th>
                                        <th width="5%">{{ $titulo->where('TipoHora', 'P')->first() ? $titulo->where('TipoHora', 'P')->first()->Grupo : '??' }}</th>
                                        <td>{{ utf8_encode($titulo->where('TipoHora', 'P')->first() ? $titulo->where('TipoHora', 'P')->first()->docente : '??') }}</td>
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
                                    @for ($i = 0; $i < 15; $i++)
                                        <tr>
                                            <td style="white-space: nowrap" class="text-center p-0">
                                                {{ $i + 7 }}:00 - {{ $i + 8 }}:00
                                            </td>
                                            @for ($j = 0; $j < 6; $j++)
                                                {{-- */; $x = $horario->get(($i+1) + ($j*15)); /* --}}
                                                <td class="text-center p-1">
                                                    <div class="d-flex vstack">
                                                        @if (is_array($x) || is_object($x))
                                                            @foreach ($x as $curso)
                                                                <!--div style="background-color: {{ $curso->color }}; color: #000;
                                                                height: {{ 100 / (count($x) ?: 1) }}%; vertical-align: middle" class="p-2">
                                                                [{{ sprintf('%02d', $curso->Numero) }}] [{{ $curso->Ambiente }}
                                                                - {{ $curso->TipoHora }}]
                                                            </div-->
                                                                <div style="background-color: {{ $curso->color }}; color: #000;"
                                                                     class="p-2">
                                                                    [{{ sprintf('%02d', $curso->Numero) }}] [{{ $curso->Ambiente }}
                                                                    - {{ $curso->TipoHora }}]
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </td>
                                            @endfor
                                        </tr>
                                    @endfor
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

@endsection
@section('js')

@endsection
