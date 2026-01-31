<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualización de notas</title>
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
                        <h2 style="margin:0; color:#1E4B7A;">Actualización de notas registrada</h2>
                    </td>
                </tr>

                <!-- Mensaje -->
                <tr>
                    <td style="padding:0 30px 10px 30px; color:#333333; font-size:14px; line-height:1.6;">
                        <p style="margin-top:0;">
                            Se registró una modificación de notas en el Sistema de Gestión Académica.
                        </p>
                        <p style="margin-bottom:0;">
                            Estos son los datos del evento:
                        </p>
                    </td>
                </tr>

                <!-- Detalle -->
                <tr>
                    <td style="padding:0 30px 20px 30px; color:#333333; font-size:14px; line-height:1.6;">
                        <ul style="padding-left:18px; margin:0;">
                            <li><strong>Curso:</strong> {{ $curso->Nombre ?? '-' }}</li>
                            <li><strong>Sección:</strong> {{ $curso_programado->Seccion ?? '-' }}</li>
                            <li><strong>Escuela:</strong> {{ $curso->escuela->nombre ?? '-' }}</li>
                            <li><strong>Curricula:</strong> {{ $curso->Curricula }}</li>
                            <li><strong>Usuario:</strong> {{ $data['usuario_id'] ?? '-' }} ({{ $data['usuario_type'] ?? 'Desconocido' }})</li>
                            <li><strong>Fecha y hora:</strong> {{ $data['fecha'] ?? '-' }}</li>
                        </ul>
                    </td>
                </tr>

                <!-- Botón -->
                <tr>
                    <td align="center" style="padding:10px 30px 25px 30px;">
                        <a href="{{ route('trabajador.nota.show',[ $trabajador->Trabajador, $curso_programado->CursoProgramado]) }}" style="
                            display:inline-block;
                            padding:12px 24px;
                            background:#1E4B7A;
                            color:#ffffff;
                            text-decoration:none;
                            border-radius:4px;
                            font-weight:bold;
                            font-size:14px;
                        ">
                            Revisar en SGA
                        </a>
                    </td>
                </tr>

                <!-- Aviso -->
                <tr>
                    <td style="padding:0 30px 20px 30px; color:#555555; font-size:13px;">
                        <p style="margin:0;">
                            Si no reconoces esta acción, contacta con la Oficina General de Estudios.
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
