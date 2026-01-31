@extends('print.layout')

@section('title', 'Constancia de No Adeudo - Biblioteca - ' . $alumno->getId() . ' - ' . $semestre->Semestre)

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-12 text-center" style="margin-top: 40px; margin-bottom: 40px">
                <h2>CONSTANCIA DE NO ADEUDO</h2>
                <h3>Biblioteca</h3>
            </div>
        </div>
        <div class="row" style="margin-top: 60px">
            <div class="col-xs-12">
                <p style="text-align: justify; font-size: 14px; line-height: 1.8">
                    La <strong>Oficina General de Gestión Académica</strong> de la <strong>Universidad Nacional Santiago Antúnez de Mayolo</strong>, 
                    certifica que el (la) estudiante:
                </p>
            </div>
        </div>
        <div class="row" style="margin-top: 30px">
            <div class="col-xs-12">
                <div style="text-align: center; padding: 20px; border: 2px solid #333; margin: 20px 0">
                    <h3 style="margin: 0">{{$alumno->NombreCompleto}}</h3>
                    <p style="margin: 10px 0 0 0; font-size: 16px">
                        <strong>Código:</strong> {{$alumno->getId()}}<br>
                        <strong>Escuela Profesional:</strong> {{$alumno->escuela->nombre ?? 'N/A'}}<br>
                        <strong>Currícula:</strong> {{$alumno->Curricula}}
                    </p>
                </div>
            </div>
        </div>
        <div class="row" style="margin-top: 40px">
            <div class="col-xs-12">
                <p style="text-align: justify; font-size: 14px; line-height: 1.8">
                    No registra adeudos de ningún tipo con la <strong>Biblioteca Central</strong> de esta casa de estudios, 
                    encontrándose al día en la devolución de materiales bibliográficos y recursos de información.
                </p>
            </div>
        </div>
        <div class="row" style="margin-top: 40px">
            <div class="col-xs-12">
                <p style="text-align: justify; font-size: 14px; line-height: 1.8">
                    Esta constancia es válida para el trámite digital del certificado de estudios y se expide a solicitud 
                    del interesado en la ciudad de Huaraz, a los {{Carbon::now()->format('d')}} días del mes de 
                    {{Carbon::now()->format('F')}} del {{Carbon::now()->format('Y')}}.
                </p>
            </div>
        </div>
        @if ($constancia && $constancia->uuid)
            <div class="row" style="margin-top: 50px">
                <div class="col-xs-8" style="font-size: 10px; margin-top: 20px">
                    <p class="text-muted"><b> Puede verificar la validez de esta constancia en la siguiente url: </b>
                        <br>
                        <span class="text-muted">{{ config('app.url') . '/constancias/verificar/' . $constancia->uuid }}</span>
                    </p>
                    <p class="text-muted">
                        Este documento es válido para el trámite digital del certificado de estudios.
                        <br>
                        Generado el <b>{{ Carbon::now()->format('d/m/Y h:i A') }}</b> por <b>{{ user()->NombreCompleto ?? user()->getId() }}</b>.
                    </p>
                </div>
                <div class="col-xs-4 text-right" style="margin-top: 20px">
                    {!! QrCode::errorCorrection('M')->margin(0)->size(180)->generate(config('app.url') . '/constancias/verificar/' . $constancia->uuid) !!}
                </div>
            </div>
        @endif
    </div>
@endsection
