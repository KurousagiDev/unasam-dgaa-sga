@extends('print.layout')

{{-- Contenido --}}
@section('content')
    <div class="container">
        <div class="row mar-top">
            <div class="col-xs-12">
                <div class="row mar-top">
                    <div class="col-xs-6">
                        <img src="{{ public_path() . '/images/logo_frase_md.png' }}"
                             style="float: left;"
                             width="350px" height="90px" alt="Unasam">
                    </div>
                    <div class="col-xs-6">
                        <img src="{{ public_path() . '/images/logo_ogevl_md.png' }}"
                             style="float: right;"
                             width="280px" height="90px">
                    </div>
                </div>
                <br>
                <h1 class="text-center text-bold main-title" style="font-size: 22px; text-decoration: underline; color: #000;">
                    CONSTANCIA DE ESTUDIOS <br> BECA PERMANENCIA 2025 - PRONABEC - N° K{{ str_pad($numero + 1, 7, '0', STR_PAD_LEFT) }}
                </h1>
            </div>
        </div>
        <div class="row" style="margin-top: 20px; !important">
            <div class="col-xs-12">
                <p class="text-left" style="font-size: 14px; color: #000; line-height: 1.3;">
                    EL QUE SUSCRIBE, DIRECTOR DE LA OFICINA GENERAL DE ESTUDIOS DE LA UNIVERSIDAD NACIONAL SANTIAGO ANTÚNEZ DE MAYOLO, HACE CONSTAR QUE:
                </p>
            </div>
        </div>

        <hr>

        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right data-label" style="font-size: 12px; color: #000;">Código de Estudiante:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left data-value" style="font-size: 14px; color: #000; font-weight: bold;">{{ $resultado->codigo }}</h3>
            </div>
        </div>

        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right data-label" style="font-size: 12px; color: #000;">Apellidos y Nombres:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left data-value" style="font-size: 14px; color: #000; font-weight: bold;">{{ $resultado->alumno }}</h3>
            </div>
        </div>

        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right data-label" style="font-size: 12px; color: #000;">DNI:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left data-value" style="font-size: 14px; color: #000; font-weight: bold;">{{ $resultado->dni }}</h3>
            </div>
        </div>

        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right data-label" style="font-size: 12px; color: #000;">Carrera Profesional:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left data-value" style="font-size: 14px; color: #000; font-weight: bold;">{{ $resultado->escuela }}</h3>
            </div>
        </div>

        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right data-label" style="font-size: 12px; color: #000;">Sede de Estudios:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left data-value" style="font-size: 14px; color: #000; font-weight: bold;">{{ $resultado->sede }}</h3>
            </div>
        </div>

        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right data-label" style="font-size: 12px; color: #000;">Régimen de Estudios:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left data-value" style="font-size: 14px; color: #000; font-weight: bold;">{{ $resultado->duracion }}</h3>
            </div>
        </div>

        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right data-label" style="font-size: 12px; color: #000;">Total de Ciclos Académicos de la Carrera:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left data-value" style="font-size: 14px; color: #000; font-weight: bold;">{{ $resultado->duracion_semestres }} ciclos</h3>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right data-label" style="font-size: 12px; color: #000;">Orden de Mérito en el Semestre 2025-1:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left data-value" style="font-size: 14px; color: #000; font-weight: bold;">{{ $resultado->orden_merito_20251 }}</h3>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right data-label" style="font-size: 12px; color: #000;">Rendimiento Académico en el Semestre 2025-1:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left data-value" style="font-size: 14px; color: #000; font-weight: bold;">{{ $resultado->ponderado_20251 }}</h3>
            </div>
        </div>

        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right data-label" style="font-size: 12px; color: #000;">Ciclo Académico Cumplido despues del Semestre 2025-1:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left data-value" style="font-size: 14px; color: #000; font-weight: bold;">{{ $resultado->ciclo_20251 }}° ciclo</h3>
            </div>
        </div>
        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right data-label" style="font-size: 12px; color: #000;">Ciclo Académico Matriculado en el Semestre 2025-2:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left data-value" style="font-size: 14px; color: #000; font-weight: bold;">{{ $resultado->ciclo_20252 }}° ciclo</h3>
            </div>
        </div>

        <div class="row mar-top">
            <div class="col-xs-6">
                <h3 class="text-bold text-right data-label" style="font-size: 12px; color: #000;">Modalidad de Estudios:</h3>
            </div>
            <div class="col-xs-6">
                <h3 class="text-left data-value" style="font-size: 14px; color: #000; font-weight: bold;">Presencial</h3>
            </div>
        </div>

        <div class="row mar-top qr-code">
            <div class="col-xs-12 text-center">
                {!! QrCode::errorCorrection('M')->margin(0)->size(130)->generate(config('app.url') . '/constancias/verificar/' . $uuid) !!}
            </div>
        </div>

        <hr>

        <div class="row mar-top">
            <div class="col-xs-12">
                <h2 class="text-bold text-left" style="font-size: 14px; color: #000; line-height: 1.3;">
                    Se expide la presente constancia, a solicitud de la parte interesada y para fines de postular a las becas PRONABEC.
                </h2>
            </div>
        </div>

        <div class="row mar-top">
            <div class="col-xs-12 text-right">
                <h3 style="font-size: 12px; color: #000;">
                    Huaraz, {{ Carbon\Carbon::now()->format('d/m/Y') }}.
                </h3>
            </div>
        </div>

        <div class="row mar-top">
            <div class="col-xs-12 text-center">
                <img src="{{ public_path() . '/images/firma_alberto_medina.png' }}" width="270px" height="125px">
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12 text-center">
                <h2 class="text-bold" style="font-size: 14px; color: #000;">FIRMA Y SELLO DE LA AUTORIDAD</h2>
            </div>
        </div>

        <div class="row mar-top">
            <div class="col-xs-12">
                <p style="font-size: 9px; color: #000;">
                    <b>Puede verificar la validez de esta constancia en la siguiente dirección: </b>
                    <span style="color: #000;">{{ config('app.url') . '/constancias/verificar/' . $uuid }}</span>
                </p>
            </div>
        </div>
    </div>
    </div>
@endsection

@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }

        .text-bold {
            font-weight: bold;
        }

        .mar-top {
            margin-top: 2px !important;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        /* Mejoras adicionales para mejor legibilidad */
        hr {
            border: 1px solid #000;
            margin: 10px 0;
        }

        /* Espaciado mejorado */
        .row {
            margin-bottom: 2px;
        }

        /* Estilo del código QR */
        .qr-code {
            margin: 10px 0;
            text-align: center;
        }

        /* Mejora para el título principal */
        .main-title {
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Estilo para datos importantes */
        .data-value {
            font-weight: bold;
            font-size: 14px;
        }

        .data-label {
            font-size: 12px;
            font-weight: bold;
        }
    </style>
@endsection
