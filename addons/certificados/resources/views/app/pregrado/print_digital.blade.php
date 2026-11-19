@extends('print.layout')

@section('title', 'Certificado digital de estudios - ' . $alumno->alumno)

@section('content')
    @php
        $firmantes = \App\CertificadoFirmante::mapa();
        $imagesPath = public_path() . '/images/';
        $verificacionUrl = config('app.url') . '/certificaciones/verificar/' . $certificado->uuid;
        $totalCreditos = $cursos_all->sum('numerocreditos');
        $promedioPonderado = sprintf(
            '%.2f',
            $cursos_all->sum('valor_con_peso') / ($totalCreditos > 0 ? $totalCreditos : 1)
        );

        // Escudo usado como marca de agua de fondo. La opacidad se ajusta según la
        // versión elegida: la mono (negro sólido) necesita menos opacidad que la a color
        // para no oscurecer el contenido.
        $watermarkImage = 'escudo-unasam-color.png';
        $watermarkOpacity = [
            'escudo-unasam-color.png' => 0.045,
            'escudo-unasam-mono-black.png' => 0.07,
        ][$watermarkImage] ?? 0.05;

        // Foto del alumno. Se resuelve a una ruta de archivo absoluta (requerido por
        // wkhtmltopdf) y, si no existe la foto subida, se usa un avatar por defecto
        // según el sexo, igual que en el resto del sistema.
        $fotoAlumno = public_path('res/fotos/' . $alumno->alumno . '.jpg');
        if (!is_file($fotoAlumno)) {
            $fotoAlumno = $imagesPath . ($alumno->Varon ? 'av1.png' : 'av6.png');
        }
    @endphp

    <div class="container certificado-digital">
        <div class="page-watermark-wrap">
            <img src="{{ $imagesPath }}{{ $watermarkImage }}" alt=""
                 class="page-watermark-img" style="opacity: {{ $watermarkOpacity }}">

        <div class="row doc-header">
            <div class="col-xs-7 doc-header-brand">
                <img src="{{ $imagesPath }}escudo-unasam-color.png" alt="Escudo UNASAM" class="brand-escudo">
                <div class="brand-text">
                    <div class="brand-org">Universidad Nacional Santiago Antúnez de Mayolo</div>
                    <div class="brand-unit">Dirección General de Asuntos Académicos</div>
                </div>
            </div>
            <div class="col-xs-5 text-right doc-header-meta">
                <div class="meta-badge">Documento digital</div>
                <div class="meta-numero">N° C{{$certificado->anio}}-{{ sprintf('%04d', $numero) }}</div>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12 title-block text-center">
                <div class="title-eyebrow">C{{$certificado->anio}}-{{ sprintf('%04d', $numero) }}</div>
                <h1 class="title-main">Certificado de Estudios</h1>
            </div>
        </div>

        <div class="row student-card">
            <div class="col-xs-10">
                <div class="row">
                    <div class="col-xs-7">
                        <p class="certifica-text">
                            La Dirección General de Asuntos Académicos <strong>certifica</strong> que:
                        </p>
                        <div class="student-name">{{ $alumno->NombreCompleto }}@if($con_dni ?? false) <small>DNI: {{ $alumno->Dni }}</small>@endif</div>
                    </div>
                    <div class="col-xs-5">
                        {{-- Código y plan de estudios: siempre 1 línea, se muestran aparte entre el
                 bloque del nombre y la foto --}}
                        <div class="student-meta-col text-right">
                            <div class="meta-item">
                                <span class="label">Código: <span class="value">{{ $alumno->alumno }}</span></span>
                                
                            </div>
                            <div class="meta-item">
                                <span class="label">Plan de estudios: <span class="value">{{ $alumno->Curricula }}</span></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12">
                         {{-- Facultad y escuela: nombres de longitud variable, van solos en esta
                     fila para no arrastrar su inconsistencia de alto a otros datos --}}
                        <div class="student-details">
                            <div class="row detail-row">
                                <div class="col-xs-6 detail-item text-center">
                                    <span class="label">Facultad</span>
                                    <span class="value">{{ $alumno->escuela->facultad->nombre }}</span>
                                </div>
                                <div class="col-xs-6 detail-item text-center">
                                    <span class="label">Escuela profesional</span>
                                    <span class="value">{{ $alumno->escuela->nombre }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xs-2 student-photo-col">
                <img src="{{ $fotoAlumno }}" alt="Foto del alumno" class="student-photo">
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12">
                <p class="intro-text">
                    Ha cursado las asignaturas siguientes habiendo obtenido como promedio las notas finales que a continuación se indican:
                </p>
            </div>
        </div>

        <div class="row" style="page-break-after: always">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed courses-table">
                    <colgroup>
                        <col class="col-codigo">
                        <col class="col-nombre">
                        <col class="col-cic">
                        <col class="col-cre">
                        <col class="col-nota">
                        <col class="col-sem">
                    </colgroup>
                    <thead>
                    <tr>
                        <th class="text-center col-codigo">Código</th>
                        <th class="col-nombre">Nombre</th>
                        <th class="text-center col-cic">CIC</th>
                        <th class="text-center col-cre">Créd.</th>
                        <th class="col-nota">Nota</th>
                        <th class="text-center col-sem">Sem.</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($cursos['primera_mitad'] as $index => $curso)
                        <tr class="{{ $index % 2 === 1 ? 'even-row' : '' }}">
                            <td class="text-center">{{ $curso->curso }}</td>
                            <td class="col-nombre">
                                {{ $curso->nombre }}
                                @if(!empty($curso->descripcion))
                                    <span class="course-desc">{{ $curso->descripcion }}</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $curso->ciclo }}</td>
                            <td class="text-center">{{ $curso->numerocreditos }}</td>
                            <td>{{ $curso->promedio }} ({{ $curso->valor }})</td>
                            <td class="text-center">{{ $curso->semestre }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        </div>
        {{-- Segunda hoja del certificado --}}
        <div class="page-watermark-wrap">
            <img src="{{ $imagesPath }}{{ $watermarkImage }}" alt=""
                 class="page-watermark-img page-watermark-img--page2" style="opacity: {{ $watermarkOpacity }}">

        <div class="row" style="height: 850px !important; overflow: hidden">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed courses-table" style="width: 100%">
                    <colgroup>
                        <col class="col-codigo">
                        <col class="col-nombre">
                        <col class="col-cic">
                        <col class="col-cre">
                        <col class="col-nota">
                        <col class="col-sem">
                    </colgroup>
                    <thead>
                    <tr>
                        <th class="text-center col-codigo">Código</th>
                        <th class="col-nombre">Nombre</th>
                        <th class="text-center col-cic">CIC</th>
                        <th class="text-center col-cre">Créd.</th>
                        <th class="col-nota">Nota</th>
                        <th class="text-center col-sem">Sem.</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($cursos['segunda_mitad'] as $index => $curso)
                        <tr class="{{ $index % 2 === 1 ? 'even-row' : '' }}">
                            <td class="text-center">{{ $curso->curso }}</td>
                            <td class="col-nombre">
                                {{ $curso->nombre }}
                                @if(!empty($curso->descripcion))
                                    <span class="course-desc">{{ $curso->descripcion }}</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $curso->ciclo }}</td>
                            <td class="text-center">{{ $curso->numerocreditos }}</td>
                            <td>{{ $curso->promedio }} ({{ $curso->valor }})</td>
                            <td class="text-center">{{ $curso->semestre }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12 text-center end-marker">— Fin del certificado —</div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <p class="legal-note">
                    Así consta en las actas de notas finales, resoluciones de convalidación o planes de estudios equivalentes.
                </p>
            </div>
        </div>

        <div class="row summary-row">
            <div class="col-xs-4">
                <div class="summary-item">
                    <span class="summary-label">Total de créditos aprobados</span>
                    <span class="summary-value">{{ $totalCreditos }}</span>
                </div>
            </div>
            <div class="col-xs-4">
                <div class="summary-item">
                    <span class="summary-label">Promedio ponderado</span>
                    <span class="summary-value">{{ $promedioPonderado }}</span>
                </div>
            </div>
            <div class="col-xs-4">
                <div class="summary-item">
                    <span class="summary-label">Fecha de emisión</span>
                    <span class="summary-value">Huaraz, {{ config('certificados.firmas.fecha_emision_dinamica') ? Carbon::now()->format('d/m/Y') : config('certificados.firmas.fecha_emision_estatica') }}</span>
                </div>
            </div>
        </div>

        <div class="row signatures-row">
            <div class="col-xs-5 text-center signature-box">
                <div class="signature-space"></div>
                <div class="signature-name">{{ $firmantes['dgaa']->nombre }}</div>
                <div class="signature-role">{{ $firmantes['dgaa']->cargo }}</div>
            </div>
            <div class="col-xs-2 text-center signature-vb">
                <span class="vb-mark">V°B°</span>
            </div>
            <div class="col-xs-5 text-center signature-box">
                <div class="signature-space"></div>
                <div class="signature-name">{{ $firmantes['drca']->nombre }}</div>
                <div class="signature-role">{{ $firmantes['drca']->cargo }}</div>
            </div>
        </div>

        <div class="row signatures-row">
            <div class="col-xs-8 text-center signature-box">
                <div class="signature-space"></div>
                <div class="signature-name">{{ $firmantes['sg']->nombre }}</div>
                <div class="signature-role">{{ $firmantes['sg']->cargo }}</div>
            </div>
            <div class="col-xs-4 text-right verification-box">
                <div class="qr-wrap">
                    {!! QrCode::errorCorrection('M')->color(29, 97, 181)->margin(0)->size(120)->generate($verificacionUrl) !!}
                </div>
            </div>
        </div>

        <div class="row footer-band">
            <div class="col-xs-12 footer-text">
                <span class="footer-title">Verificación digital.</span>
                Puede comprobar la validez de este certificado en:
                <span class="footer-url">{{ $verificacionUrl }}</span>
            </div>
        </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        :root {
            --c-principal: rgb(29, 97, 181);
            --c-azul: rgb(35, 133, 247);
            --c-dorado: rgb(242, 198, 104);
            --c-gris: rgb(108, 104, 119);
        }

        body {
            color: #23303f;
            font-family: 'DejaVu Sans', sans-serif !important;
            background: #ffffff;
        }

        .certificado-digital.container {
            padding-right: 14px !important;
            padding-left: 14px !important;
            margin-right: auto !important;
            margin-left: auto !important;
        }

        /* ---------- Marca de agua ----------
           Se genera con wkhtmltopdf (Laravel Snappy), que renderiza todo el documento
           como un lienzo continuo y luego lo corta en hojas: position:fixed no se repite
           por página. Por eso se inserta una instancia por hoja, centrada con
           position:absolute dentro del contenedor de esa hoja (alto conocido).
           Se pinta por encima del contenido (z-index positivo) porque varios bloques de
           la hoja tienen fondo opaco (tarjeta del alumno, tabla) y la ocultarían por
           completo si quedara detrás; la opacidad baja evita que estorbe la lectura. */
        .page-watermark-wrap {
            position: relative;
        }

        .page-watermark-img {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 400px;
            height: auto;
            margin-top: -120px;
            margin-left: -200px;
            z-index: 5;
        }

        .page-watermark-img--page2 {
            margin-top: -310px;
        }

        /* ---------- Header ---------- */
        .doc-header {
            display: table;
            width: 100%;
            table-layout: fixed;
            padding: 6px 0 14px;
            margin: 0 0 4px;
        }

        .doc-header > [class*="col-"] {
            display: table-cell;
            vertical-align: middle;
            float: none !important;
        }

        .doc-header-brand {
            white-space: nowrap;
        }

        .brand-escudo {
            width: 48px;
            height: auto;
            display: inline-block;
            vertical-align: middle;
        }

        .brand-text {
            display: inline-block;
            vertical-align: middle;
            padding-left: 10px;
            white-space: normal;
        }

        .brand-org {
            font-size: 10px;
            font-weight: bold;
            color: rgb(29, 97, 181);
            line-height: 1.3;
        }

        .brand-unit {
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgb(108, 104, 119);
            line-height: 1.3;
        }

        .doc-header-meta {
            white-space: nowrap;
        }

        .meta-badge {
            display: inline-block;
            border: 1px solid rgb(29, 97, 181);
            color: rgb(29, 97, 181);
            border-radius: 20px;
            font-size: 8px;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 3px 12px;
            font-weight: bold;
        }

        .meta-numero {
            font-size: 11px;
            font-weight: bold;
            color: rgb(108, 104, 119);
            letter-spacing: 0.5px;
            margin-top: 5px;
        }

        /* ---------- Title ---------- */
        .title-block {
            padding: 20px 0 16px;
            margin-bottom: 18px;
        }

        .title-eyebrow {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: rgb(108, 104, 119);
            margin-bottom: 4px;
        }

        .title-main {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgb(29, 97, 181);
        }

        .title-main:after {
            content: "";
            display: block;
            width: 54px;
            height: 2px;
            background: rgb(242, 198, 104);
            margin: 8px auto 0;
        }

        /* ---------- Student ---------- */
        .student-card {
            margin-bottom: 18px;
            padding: 14px 16px;
            background: #fafbfd;
            border-left: 3px solid rgb(29, 97, 181);
        }

        .certifica-text {
            margin: 0 0 6px;
            font-size: 11px;
            color: rgb(108, 104, 119);
        }

        .student-name {
            font-size: 17px;
            font-weight: bold;
            color: rgb(29, 97, 181);
            margin-bottom: 14px;
        }

        .student-name small {
            font-weight: normal;
            color: rgb(108, 104, 119);
        }

        .student-details {
            padding-top: 6px;
        }

        .detail-item {
            border-left: 1px solid rgb(210, 210, 210);
            padding-top: 2px;
            padding-bottom: 2px;
        }

        .detail-row > .detail-item:first-child {
            border-left: none;
        }

        .student-details .label {
            display: block;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: rgb(108, 104, 119);
            margin-bottom: 3px;
        }

        .student-details .value {
            display: block;
            font-size: 10.5px;
            font-weight: bold;
            color: #23303f;
            line-height: 1.35;
        }

        /* ---------- Código / plan de estudios (columna entre el nombre y la foto) ---------- */
        .student-meta-col {
            padding-left: 14px;
            padding-right: 10px;
        }


        .meta-item .label {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: rgb(108, 104, 119);
        }

        .meta-item .value {
            font-size: 10.5px;
            font-weight: bold;
            color: #23303f;
        }

        /* ---------- Foto del alumno (retrato) ---------- */
        .student-photo-col {
            text-align: right;
        }

        .student-photo {
            display: inline-block;
            width: 105px;
            height: 125px;
            margin-top: -13px;
            margin-bottom: -14px;
            margin-right: -25px;
            object-fit: cover;
            border-left: 1px dashed rgb(153, 175, 213);
        }

        /* ---------- Intro ---------- */
        .intro-text {
            font-size: 12px;
            line-height: 1.55;
            margin: 0 0 12px;
            color: #23303f;
        }

        /* ---------- Table (híbrido: bordes formales + acentos de color) ---------- */
        .courses-table {
            font-size: 10px;
            margin-bottom: 6px;
            width: 100%;
            table-layout: fixed;
            background: #ffffff;
        }

        .courses-table,
        .courses-table th,
        .courses-table td {
            border-color: rgba(108, 104, 119, 0.55) !important;
        }

        .courses-table thead tr {
            background: #ffffff;
            color: rgb(29, 97, 181);
            border-bottom: 2px solid rgb(29, 97, 181);
        }

        .courses-table th {
            padding: 7px 6px !important;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid rgb(29, 97, 181) !important;
            white-space: nowrap !important;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .courses-table td {
            padding: 5px 6px !important;
            vertical-align: top;
            white-space: nowrap !important;
            overflow: hidden;
            text-overflow: ellipsis;
            color: #23303f;
        }

        .courses-table tbody tr.even-row td {
            background: #f6f8fc;
        }

        .col-codigo { width: 9%; }
        .col-cic { width: 6%; }
        .col-cre { width: 7%; }
        .col-sem { width: 7%; }
        .col-nota { width: 13%; }
        .col-nombre { width: 58%; }

        .col-nombre {
            line-height: 1.4;
        }

        .course-desc {
            display: block;
            font-size: 7px;
            color: rgb(108, 104, 119);
            margin-top: 2px;
            white-space: nowrap !important;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ---------- Closing ---------- */
        .end-marker {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: rgb(108, 104, 119);
            margin: 8px 0 10px;
        }

        .legal-note {
            font-size: 9px;
            font-style: italic;
            color: rgb(108, 104, 119);
            margin: 0 0 20px;
        }

        /* ---------- Summary ---------- */
        .summary-row {
            margin-bottom: 26px;
        }

        .summary-item {
            border-top: 2px solid rgb(29, 97, 181);
            padding: 9px 12px 4px;
            min-height: 54px;
        }

        .summary-label {
            display: block;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgb(108, 104, 119);
            margin-bottom: 5px;
        }

        .summary-value {
            display: block;
            font-size: 15px;
            font-weight: bold;
            color: rgb(29, 97, 181);
        }

        /* ---------- Signatures ---------- */
        .signatures-row {
            margin-top: 48px;
        }

        .signature-space {
            height: 70px;
        }

        .signature-name {
            font-size: 10px;
            font-weight: bold;
            line-height: 1.35;
            color: #23303f;
        }

        .signature-role {
            font-size: 8px;
            color: rgb(108, 104, 119);
            line-height: 1.35;
            margin-top: 2px;
        }

        .signature-vb {
            vertical-align: middle;
        }

        .vb-mark {
            display: inline-block;
            margin-top: 64px;
            font-size: 13px;
            font-weight: bold;
            color: rgb(29, 97, 181);
        }

        /* ---------- Verification ---------- */
        .qr-wrap {
            display: inline-block;
            background: #ffffff;
        }

        .footer-band {
            padding: 10px 0 0;
            margin-top: 20px;
            border-top: 1px solid rgba(108, 104, 119, 0.35);
        }

        .footer-text {
            font-size: 9px;
            line-height: 1.5;
            color: rgb(108, 104, 119);
        }

        .footer-title {
            font-weight: bold;
            color: rgb(29, 97, 181);
        }

        .footer-url {
            color: rgb(35, 133, 247);
            word-break: break-all;
        }

        /* ---------- Print flow ---------- */
        .courses-table tr {
            page-break-inside: auto !important;
        }

        .courses-table thead {
            display: table-header-group;
        }
    </style>
@endsection
