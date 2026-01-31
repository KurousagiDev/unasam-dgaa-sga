<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Código de Confirmación</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family: Arial, Helvetica, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f8; padding: 20px 0;">
    <tr>
        <td align="center">

            <!-- Contenedor -->
            <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background:#ffffff; border-radius:6px; overflow:hidden;">
                
                <!-- Logo -->
                <tr>
                    <td align="center" style="padding:20px;">
                        <img src="{{ $logo_url }}" alt="Logo"
                             style="max-height:80px; max-width:200px;">
                    </td>
                </tr>

                <!-- Título -->
                <tr>
                    <td style="padding:20px 30px;">
                        <h2 style="margin:0; color:#1E4B7A;">Código de Confirmación</h2>
                    </td>
                </tr>

                <!-- Mensaje -->
                <tr>
                    <td style="padding:0 30px 20px 30px; color:#333333; font-size:14px; line-height:1.6;">
                        <p>Hola <strong>{{ $nombre }}</strong>,</p>

                        <p>
                            Hemos recibido una solicitud para confirmar tu operación.
                            Usa el siguiente código:
                        </p>
                    </td>
                </tr>

                <!-- Código -->
                <tr>
                    <td align="center" style="padding:20px;">
                        <div style="
                            display:inline-block;
                            padding:15px 30px;
                            font-size:24px;
                            font-weight:bold;
                            letter-spacing:3px;
                            background:#f0f4f8;
                            color:#1E4B7A;
                            border-radius:6px;
                        ">
                            {{ $codigo }}
                        </div>
                    </td>
                </tr>

                <!-- Aviso -->
                <tr>
                    <td style="padding:20px 30px; color:#555555; font-size:13px;">
                        <p>
                            Este código es válido por <strong>{{ $minutos }} minutos</strong>.
                            Si no solicitaste esta acción, ignora este mensaje.
                        </p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="padding:15px 30px; background:#f7f9fb; color:#888888; font-size:12px; text-align:center;">
                        © {{ date('Y') }} SGA UNASAM. Todos los derechos reservados.
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
