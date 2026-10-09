@extends('layouts.nifty3.app')
@section('pagetitle', 'Ficha docente - ' . $docente->nombre_completo())

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('trabajador.docente.index', $trabajador) }}">Fichas</a></li>
            <li class="breadcrumb-item active" aria-current="page">Vista previa</li>
        </ol>
    </nav>
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mt-2">
        <div>
            <h1 class="page-title mb-0">Vista previa de ficha</h1>
            <p class="lead mb-0">
                Legajo docente — semestre {{ $docente->semestre }}
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('trabajador.docente.show', [$trabajador, $docente, 'op' => 'pdf']) }}"
               class="btn btn-outline-primary"
               target="_blank">
                <i class="pli-file me-1"></i> Ver PDF
            </a>
            <a href="{{ route('trabajador.docente.show', [$trabajador, $docente, 'op' => 'download']) }}"
               class="btn btn-primary">
                <i class="pli-download me-1"></i> Descargar PDF
            </a>
            @if ($docente->semestre == config('settings')->semestre)
                <a href="{{ route('trabajador.docente.edit', [$trabajador, $docente]) }}"
                   class="btn btn-warning">
                    <i class="pli-pencil me-1"></i> Editar
                </a>
            @endif
            <a href="{{ route('trabajador.docente.index', $trabajador) }}"
               class="btn btn-outline-secondary">
                Volver
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="card ficha-preview-paper shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <div class="row align-items-center g-2 mb-3">
                        <div class="col-3">
                            <img src="{{ asset('images/logo_frase.png') }}" alt="UNASAM" class="img-fluid" style="max-height: 65px;">
                        </div>
                        <div class="col-6 text-center">
                            <h5 class="mb-1">Universidad Nacional Santiago Antúnez de Mayolo</h5>
                            <div class="small text-muted">
                                Vicerrectorado Académico<br>
                                Oficina General de Estudios
                            </div>
                        </div>
                        <div class="col-3 text-end">
                            <img src="{{ asset('images/logo_ogevl_md.png') }}" alt="OGE" class="img-fluid" style="max-height: 60px;">
                        </div>
                    </div>
                    <hr>

                    <div class="row mb-2">
                        <div class="col-8">
                            <h4 class="mb-0">LEGAJO DEL DOCENTE UNIVERSITARIO</h4>
                        </div>
                        <div class="col-4 text-end small">
                            {{ Carbon::now()->format('d/m/Y') }}
                            <br>
                            Semestre: {{ $docente->semestre }}
                        </div>
                    </div>
                    <p class="text-center small text-muted mb-3">
                        Esta información será utilizada para acciones de Licenciamiento Institucional de la UNASAM
                    </p>
                    <hr>

                    @include('pages.trabajador.docente._ficha_cuerpo')
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
<style>
    .ficha-preview-paper {
        background: #fff;
    }
    .ficha-doc-table {
        font-size: 0.8rem;
        margin-bottom: 1rem;
        width: 100%;
    }
    .ficha-doc-table--sm {
        font-size: 0.75rem;
    }
    .ficha-doc-table .text-bold,
    .ficha-doc-table .text-bold {
        font-weight: 600;
    }
    .ficha-doc-table .bg-gray,
    .ficha-doc-table tr.bg-gray > td,
    .ficha-doc-table th.bg-gray {
        background-color: #f0f0f0 !important;
    }
    .ficha-doc-table > tbody > tr > td,
    .ficha-doc-table > tr > td,
    .ficha-doc-table > tr > th {
        padding: 0.35rem 0.5rem;
        vertical-align: middle;
    }
    .ficha-doc-firma {
        margin-top: 2.5rem;
        min-height: 180px;
    }
    .ficha-doc-firma__linea {
        margin-top: 6rem;
        border-top: 1px solid #000;
        padding-top: 0.35rem;
        display: inline-block;
        min-width: 220px;
    }
</style>
@endsection
