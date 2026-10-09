@extends('print.layout')

@section('title', 'Ficha Docente - ' . $docente->nombre_completo())

@section('content')
<div class="container">
    @include('auth._header')
    <div class="row">
        <div class="col-xs-8">
            <h3>LEGAJO DEL DOCENTE UNIVERSITARIO</h3>
        </div>
        <div class="col-xs-4 pull-right">
            <div class="text-right">
                {{ Carbon::now()->format('d/m/Y') }}
                <br>
                Semestre: {{ $docente->semestre }}
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <p class="text-center">
                Esta información será utilizada para acciones de Licenciamiento Institucional de la UNASAM
            </p>
        </div>
    </div>
    <hr>

    @include('pages.trabajador.docente._ficha_cuerpo')
</div>
@endsection

@section('css')
<style>
    .text-bold { font-weight: bold; }
    .bg-gray { background-color: #f0f0f0 !important; }
    .ficha-doc-table { font-size: 9px; margin-bottom: 15px; width: 100%; }
    .ficha-doc-table--sm { font-size: 8px; }
    .ficha-doc-table > tbody > tr > td,
    .ficha-doc-table > tr > td,
    .ficha-doc-table > tr > th { padding: 3px; }
    .ficha-doc-firma { margin-top: 50px; height: 300px; page-break-inside: avoid !important; }
    .ficha-doc-firma__linea { margin-top: 150px; border-top: 1px solid #000; padding-top: 5px; }
    .col-6 { width: 50%; float: left; }
    .col-12 { width: 100%; }
</style>
@endsection
