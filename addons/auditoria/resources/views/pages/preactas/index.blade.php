@extends('auditoria::layouts.app')

@section('pagetitle', 'Auditoría - Preactas de notas')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Preactas</a></li>
            <li class="breadcrumb-item active" aria-current="page">Inicio</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Preactas</h1>
    <p class="lead">
        Auditoría de notas ingresadas en preactas
    </p>
@endsection