<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de pago Págalo.pe</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f4f6f9;
            color: #222;
        }

        .recibo {
            max-width: 720px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #dcdfe3;
            border-radius: 8px;
            padding: 24px;
        }

        .cabecera {
            border-bottom: 1px dashed #c7cbd1;
            margin-bottom: 16px;
            padding-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .cabecera-texto {
            flex: 1;
        }

        .logo-pagalo {
            width: 140px;
            max-width: 35%;
            height: auto;
            border-radius: 6px;
            background: #fff;
            padding: 4px;
            border: 1px solid #eef0f3;
        }

        .titulo {
            font-size: 22px;
            margin: 0;
            color: #0a4d8c;
        }

        .subtitulo {
            margin: 4px 0 0;
            color: #666;
            font-size: 13px;
        }

        .grid {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .grid td {
            padding: 8px 10px;
            border-bottom: 1px solid #eef0f3;
            vertical-align: top;
        }

        .etiqueta {
            width: 210px;
            color: #666;
            font-size: 13px;
        }

        .valor {
            font-weight: bold;
            word-break: break-word;
        }

        .total {
            margin-top: 18px;
            padding: 14px;
            background: #f7fbff;
            border: 1px solid #dcecff;
            border-radius: 6px;
            text-align: right;
            font-size: 22px;
            color: #0a4d8c;
            font-weight: bold;
        }

        .pie {
            margin-top: 18px;
            font-size: 12px;
            color: #777;
            line-height: 1.45;
        }

        .tag {
            display: inline-block;
            background: #0a4d8c;
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.03em;
            line-height: 1.35;
            padding: 2px 8px;
            border-radius: 4px;
            margin-right: 6px;
            vertical-align: middle;
            white-space: nowrap;
        }
    </style>
</head>

<body>
    <div class="recibo">
        <div class="cabecera">
            <div class="cabecera-texto">
                <h1 class="titulo">Comprobante de pago</h1>
                <p class="subtitulo">Fuente: Págalo.pe - Tesorería UNASAM</p>
            </div>
            <img src="{{ asset('images/pagalope.png') }}" alt="Págalo.pe" class="logo-pagalo">
        </div>

        <table class="grid">
            <tr>
                <td class="etiqueta">Código de recibo</td>
                <td class="valor">{{ $pagalo->codigo_recibo }}</td>
            </tr>
            <tr>
                <td class="etiqueta">Código de operación</td>
                <td class="valor">{{ $pagalo->codigo_oper ?: '—' }}</td>
            </tr>
            <tr>
                <td class="etiqueta">Alumno</td>
                <td class="valor">{{ trim($pagalo->persona_nombre_completo) ?: $alumno->NombreCompleto }}</td>
            </tr>
            <tr>
                <td class="etiqueta">Documento</td>
                <td class="valor">{{ $pagalo->persona_numero_documento ?: $alumno->Dni }}</td>
            </tr>
            <tr>
                <td class="etiqueta">Concepto</td>
                <td class="valor">{!! $pagalo->concepto_name !!}</td>
            </tr>
            <tr>
                <td class="etiqueta">Estado</td>
                <td class="valor">{{ $pagalo->estado ?: '—' }}</td>
            </tr>
            <tr>
                <td class="etiqueta">Fecha y hora de pago</td>
                <td class="valor">
                    @if ($pagalo->fecha_hora)
                        {{ Carbon::parse($pagalo->fecha_hora)->format('d/m/Y H:i:s') }}
                    @elseif ($pagalo->fecha && strlen((string) $pagalo->fecha) === 8)
                        {{ Carbon::createFromFormat('Ymd', (string) $pagalo->fecha)->format('d/m/Y') }}
                    @else
                        —
                    @endif
                </td>
            </tr>
        </table>

        <div class="total">
            Importe: S/{{ number_format($pagalo->importe_soles, 2) }}
        </div>

        <div class="pie">
            Este comprobante es una representación referencial generada por el sistema SGA para visualizar pagos
            provenientes
            de Págalo.pe. No reemplaza el comprobante oficial emitido por la entidad recaudadora. No está asociado a
            pagalo.pe, ni tiene validez legal.
        </div>
    </div>
</body>

</html>
