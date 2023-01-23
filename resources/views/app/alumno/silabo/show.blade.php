@extends('layouts.nifty3.app')
@section('pagetitle', 'Sílabo - ' . $silabo->curso_programado->datoscurso->Curso)

{{-- Cabecera --}}
@section('title')
    <div class="d-md-flex mb-2 ">
        <div class="me-auto">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Alumno</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('alumno.silabo.index', $alumno) }}">Sílabos</a></li>
                </ol>
            </nav>
            <!-- END : Breadcrumb -->
            <h1 class="page-title mb-0 mt-2">Sílabos</h1>
            <p class="lead">
                {{ $silabo->curso_programado->datoscurso->Nombre }}
            </p>
        </div>
        <form class="align-self-center" action="" method="GET">

            <input type="hidden" name="pdf" value="1">
            <button type="submit" class="btn btn-primary hstack gap-2">
                <i class="pli-printer icon-2x fs-4"></i> 
                <span class="vr"></span>
                Imprimir
            </button>
        </form>
    </div>

@endsection
@section('content')
    <div class="row" id="app" data-target="#app">
        <div class="col-12 col-md-8 offset-md-2">
            @include('app.alumno.silabo.show._panel_ver_silabo')
        </div>
    </div>
@endsection
@section('js')
    <script type="text/x-mathjax-config">
        MathJax.Hub.Config({
            tex2jax: {inlineMath: [["$","$"],["\\(","\\)"]]}
        });

    </script>
    <script src="/MathJax.js?config=TeX-AMS-MML_HTMLorMML"></script>
@endsection
