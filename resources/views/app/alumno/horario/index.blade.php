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
                Vea todos los horarios programados en su escuela y sus horarios personalizados por cada semestre.
            </p>
        </div>

    </div>

@endsection

{{-- Content --}}
@section('content')
    <div class="row">
        <div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2">
            <div class="row g-3">
                <div class="col-12 col-md-8">
                    <div class="card" id="app">
                        <div class="card-body">
                            <div class="row">
                                <h5>En semestres pasados</h5>

                                <div class="col-12 table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Semestre</th>
                                                <th class="text-center">Cursos</th>
                                                <th class="text-center">Créditos</th>
                                                <th class="text-center">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($alumno->semestres_estudiados as $semestre)
                                                <tr>
                                                    <td class="text-center">{{ $semestre->nombre }}</td>
                                                    <td class="text-center">{{ $semestre->cursos }}</td>
                                                    <td class="text-center">{{ $semestre->creditos }}</td>
                                                    {{-- <td class="text-center">{{number_format($semestre->promedio / $semestre->creditos, 2)}}</td> --}}
                                                    <td class="text-center">
                                                        <div class="btn-group">
                                                            <a class="text-nowrap btn btn-{{ config('settings.semestre') === $semestre->nombre ? '' : 'outline-' }}primary"
                                                                href="{{ route('alumno.horario.show', [$alumno, 'semestre' => $semestre->nombre]) }}">
                                                                 <i class="pli-calendar-2 me-2"></i>
                                                                 Personalizado
                                                             </a>
                                                             <a class="text-nowrap btn btn-{{ config('settings.semestre') === $semestre->nombre ? '' : 'outline-' }}secondary"
                                                                href="{{ route('escuela.horario.show', [$alumno->escuela, $semestre->nombre, 'ciclo' => 'All']) }}">
                                                                 <i class="pli-calendar-4 me-2"></i>
                                                                 De la escuela
                                                             </a>
                                                        </div>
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
                <div class="col-12 col-md-4">
                    <div class="card" id="app">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <h5>En este semestre</h5>
                                    <div class="list-group list-group-borderless">
                                        @foreach ($ciclos as $ciclo)
                                            <a href="{{ route('escuela.horario.show', [$alumno->escuela, config('settings.semestre'), 'ciclo' => trim($ciclo->Ciclo)]) }}"
                                               class="list-group-item list-group-item-action d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="img-sm ratio ratio-1x1 text-primary rounded-circle m-1 me-2 p-1">
                                                        <div class="d-flex align-items-center justify-content-center fs-2">
                                                            {{ $ciclo->Ciclo }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="lead">{{ $ciclo->Descripcion }}</div>
                                                </div>
                                            </a>
                                        @endforeach
        
                                    </div>
                                </div>
                            </div>
                        </div>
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
