@extends('layouts.nifty3.app')
@section('pagetitle', 'Autenticación en dos pasos (2FA) - SGA UNASAM')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page">Seguridad · 2FA</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Autenticación en dos pasos (2FA)</h1>
    <p class="lead mb-0">
        Proteja su cuenta con un segundo factor además de su contraseña.
    </p>
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-12 col-xl-7">
            @if (session('status'))
                <div class="alert alert-success mb-3">{{ session('status') }}</div>
            @endif

            {{-- Estado --}}
            <div class="card mb-2">
                <div class="card-body">
                    <h2 class="h5 card-title mb-3">
                        <i class="pli-shield text-primary me-2"></i> Estado en su cuenta
                    </h2>
                    @if ($twoFactorEnabled)
                        <p class="mb-2">
                            <span class="badge bg-success">2FA activado</span>
                        </p>
                        <p class="small mb-0">
                            Su cuenta está protegida. En cada inicio de sesión se pedirá un código de un solo uso
                            generado en su app autenticadora, salvo que use un <strong>dispositivo de confianza</strong>
                            (abajo).
                        </p>
                    @else
                        <p class="mb-2">
                            <span class="badge bg-warning text-dark">2FA no activado</span>
                        </p>
                        <p class="small mb-0">
                            Aún puede iniciar sesión solo con contraseña. Complete la <strong>vinculación</strong> con
                            una app para activar el segundo factor.
                        </p>
                    @endif
                </div>
            </div>
            @if (!$enabled)
                <div class="card border-primary mb-2">
                    <div class="card-header">
                        <h2 class="h5 mb-0">Vincular app autenticadora</h2>
                    </div>
                    <div class="card-body">
                        <p class="small mb-3">
                            Siga los pasos. El código QR y la clave secreta son solo para configurar su app; no los
                            comparta con nadie.
                        </p>

                        <div class="text-center mb-3 p-3 bg-light rounded">
                            {!! QrCode::size(220)->generate($qrUrl) !!}
                        </div>

                        <p class="small mb-3">
                            <strong>Entrada manual:</strong> si no puede escanear, en la app elija “ingresar clave” y use:
                            <code class="user-select-all">{{ $secret }}</code>
                        </p>

                        <form method="POST" action="{{ route('2fa.register-device.enable') }}" class="needs-validation" novalidate>
                            {!! csrf_field() !!}
                            <div class="mb-3">
                                <label for="code_enable" class="text-uppercase small">Código de verificación (6 dígitos)</label>
                                <input type="text"
                                       name="code"
                                       id="code_enable"
                                       maxlength="6"
                                       autocomplete="one-time-code"
                                       autofocus
                                       class="form-control"
                                       placeholder="000000"
                                       inputmode="numeric"
                                       pattern="[0-9]*"
                                       required>
                                @if ($errors->has('code'))
                                    <div class="text-danger small mt-1">{{ $errors->first('code') }}</div>
                                @endif
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="pli-check me-1"></i> Confirmar y activar 2FA
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="card mb-2">
                    <div class="card-body">
                        <h2 class="h5 card-title mb-3">Gestionar 2FA</h2>
                        <p class="small mb-3">
                            Si desactiva 2FA, su cuenta volverá a depender solo de la contraseña. Solo hágalo si está
                            seguro de que su equipo es de confianza.
                        </p>
                        <form method="POST" action="{{ route('2fa.register-device.disable') }}" onsubmit="return confirm('¿Desactivar la autenticación en dos pasos?');">
                            {!! csrf_field() !!}
                            <button type="submit" class="btn btn-outline-danger btn-sm">Desactivar 2FA</button>
                        </form>
                    </div>
                </div>
            @endif

            @if ($twoFactorEnabled)
                <div class="card">
                    <div class="card-body">
                        <h2 class="h5 card-title mb-3">
                            <i class="pli-computer-tablet text-primary me-2"></i> Dispositivo de confianza
                        </h2>
                        <p class="small mb-3">
                            Puede marcar <strong>este navegador</strong> como confiable durante <strong>{{ $trustedDeviceDays }} días</strong>:
                            no se le pedirá el código 2FA en cada visita desde aquí (sigue protegido por su sesión).
                            Útil en equipos personales. No active en computadoras compartidas o públicas.
                        </p>

                        <form method="POST" action="{{ route('2fa.register-device.store') }}" class="needs-validation" novalidate>
                            {!! csrf_field() !!}
                            <div class="mb-3">
                                <label for="code_trust" class="text-uppercase small">Código actual de la app (6 dígitos)</label>
                                <input type="text"
                                       name="code_trust"
                                       id="code_trust"
                                       maxlength="6"
                                       autocomplete="one-time-code"
                                       class="form-control"
                                       placeholder="000000"
                                       inputmode="numeric"
                                       pattern="[0-9]*"
                                       required>
                                @if ($errors->has('code_trust'))
                                    <div class="text-danger small mt-1">{{ $errors->first('code_trust') }}</div>
                                @endif
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="pli-check me-1"></i> Registrar este navegador como confiable
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @if ($twoFactorEnabled)
                <div class="card mt-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h2 class="h5 mb-0">
                            <i class="pli-computer-tablet text-primary me-2"></i> Dispositivos de confianza
                        </h2>
                        @if ($devices->count() > 0)
                            <form method="POST" action="{{ route('2fa.devices.revoke-all') }}"
                                  onsubmit="return confirm('¿Revocar todos los dispositivos de confianza? Deberá volver a autenticarse con 2FA.');">
                                {!! csrf_field() !!}
                                {!! method_field('DELETE') !!}
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="pli-trash me-1"></i> Revocar todos
                                </button>
                            </form>
                        @endif
                    </div>

                    @if ($devices->isEmpty())
                        <div class="card-body text-center py-4">
                            <i class="pli-computer-tablet fs-1 text-muted d-block mb-2"></i>
                            <p class="text-muted small mb-0">
                                No hay dispositivos de confianza registrados.<br>
                                Use el formulario de arriba para agregar este navegador.
                            </p>
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($devices as $device)
                                <li class="list-group-item d-flex align-items-center justify-content-between py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3 text-{{ $device->is_current ? 'primary' : 'muted' }}" style="font-size:1.5rem">
                                            @if (str_contains(strtolower($device->user_agent ?? ''), 'mobile') || str_contains(strtolower($device->user_agent ?? ''), 'android') || str_contains(strtolower($device->user_agent ?? ''), 'iphone'))
                                                <i class="pli-smartphone"></i>
                                            @else
                                                <i class="pli-computer"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="small fw-semibold">
                                                {{ $device->device_label }}
                                                @if ($device->is_current)
                                                    <span class="badge bg-primary ms-1" style="font-size:.65rem">Este dispositivo</span>
                                                @endif
                                            </div>
                                            <div class="text-muted" style="font-size:.75rem">
                                                IP: {{ $device->ip }}
                                                &nbsp;·&nbsp;
                                                Registrado: {{ \Carbon\Carbon::parse($device->created_at)->format('d/m/Y H:i') }}
                                                &nbsp;·&nbsp;
                                                Expira: {{ \Carbon\Carbon::parse($device->expires_at)->format('d/m/Y') }}
                                            </div>
                                        </div>
                                    </div>
                                    <form method="POST" action="{{ route('2fa.devices.revoke', $device->id) }}"
                                          onsubmit="return confirm('¿Revocar este dispositivo?');"
                                          class="ms-2 flex-shrink-0">
                                        {!! csrf_field() !!}
                                        {!! method_field('DELETE') !!}
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                title="{{ $device->is_current ? 'Revocar (cerrará sesión 2FA)' : 'Revocar' }}">
                                            <i class="pli-trash"></i>
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                        <div class="card-footer text-muted" style="font-size:.78rem">
                            {{ $devices->count() }} dispositivo(s) activo(s) &nbsp;·&nbsp;
                            Los dispositivos expirados se eliminan automáticamente.
                        </div>
                    @endif
                </div>
            @endif

            <div class="card mt-4">
                <div class="card-body">
                    <h2 class="h5 card-title mb-3">¿Qué es 2FA?</h2>
                    <p class="small mb-3">
                        La autenticación en dos pasos (2FA) añade una capa de seguridad: además de su contraseña, debe
                        ingresar un código de 6 dígitos que cambia cada pocos segundos en su teléfono. Así, aunque alguien
                        obtenga su contraseña, no podrá entrar sin el dispositivo vinculado.
                    </p>
                    <h3 class="h6 text-uppercase small mb-2">Cómo funciona</h3>
                    <ol class="small ps-3 mb-0">
                        <li class="mb-2">Instale una app autenticadora (Google Authenticator, Microsoft Authenticator, Authy, etc.).</li>
                        <li class="mb-2">Escanee el código QR o ingrese la clave secreta manualmente en la app.</li>
                        <li class="mb-2">Ingrese el código de 6 dígitos que muestra la app para confirmar la vinculación.</li>
                        <li>En siguientes accesos, use los códigos que genere la app cuando el sistema lo solicite.</li>
                    </ol>
                </div>
            </div>

        </div>

        <div class="col-12 col-xl-5">
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="h6 text-uppercase mb-0">
                        <i class="pli-smartphone text-primary me-2"></i> Apps recomendadas
                    </h2>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex align-items-center">
                            <span class="fs-4 me-3">🔐</span>
                            <div>
                                <div class="fw-semibold small">Google Authenticator</div>
                                <div class="text-muted" style="font-size:.78rem">Android · iOS · Gratuita</div>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-center">
                            <span class="fs-4 me-3">🛡️</span>
                            <div>
                                <div class="fw-semibold small">Microsoft Authenticator</div>
                                <div class="text-muted" style="font-size:.78rem">Android · iOS · Gratuita</div>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-center">
                            <span class="fs-4 me-3">🔑</span>
                            <div>
                                <div class="fw-semibold small">Authy</div>
                                <div class="text-muted" style="font-size:.78rem">Android · iOS · Desktop · Respaldo en nube</div>
                            </div>
                        </li>
                    </ul>
                    <p class="small px-3 pt-2 pb-3 mb-0">
                        Cualquier app compatible con <abbr title="Time-based One-Time Password">TOTP</abbr> estándar (RFC 6238) funciona.
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="h6 text-uppercase mb-0">
                        <i class="pli-information text-primary me-2"></i> Preguntas frecuentes
                    </h2>
                </div>
                <div class="card-body p-0">
                    <div class="accordion" id="faq2fa">

                        <div class="border-bottom">
                            <button class="btn btn-link btn-sm w-100 text-start text-dark py-3 px-3 d-flex justify-content-between align-items-center"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false">
                                <span class="small fw-semibold">¿El código no es aceptado?</span>
                                <i class="pli-arrow-down small text-muted"></i>
                            </button>
                            <div id="faq1" class="collapse" data-bs-parent="#faq2fa">
                                <p class="small px-3 pb-3 mb-0">
                                    Los códigos dependen de la hora del dispositivo. Verifique que la fecha y hora
                                    de su teléfono estén correctas y sincronizadas automáticamente.
                                </p>
                            </div>
                        </div>

                        <div class="border-bottom">
                            <button class="btn btn-link btn-sm w-100 text-start text-dark py-3 px-3 d-flex justify-content-between align-items-center"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false">
                                <span class="small fw-semibold">¿Cambié de teléfono y perdí el acceso?</span>
                                <i class="pli-arrow-down small text-muted"></i>
                            </button>
                            <div id="faq2" class="collapse" data-bs-parent="#faq2fa">
                                <p class="small px-3 pb-3 mb-0">
                                    Contacte al administrador del sistema para que desactive 2FA en su cuenta.
                                    Luego podrá vincular su nuevo dispositivo desde esta pantalla.
                                </p>
                            </div>
                        </div>

                        <div class="border-bottom">
                            <button class="btn btn-link btn-sm w-100 text-start text-dark py-3 px-3 d-flex justify-content-between align-items-center"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false">
                                <span class="small fw-semibold">¿Puedo usar la misma app en varios equipos?</span>
                                <i class="pli-arrow-down small text-muted"></i>
                            </button>
                            <div id="faq3" class="collapse" data-bs-parent="#faq2fa">
                                <p class="small px-3 pb-3 mb-0">
                                    Sí. Durante la configuración, escanee el mismo código QR (o ingrese la misma
                                    clave secreta) en cada app. Todas generarán códigos válidos.
                                </p>
                            </div>
                        </div>

                        <div>
                            <button class="btn btn-link btn-sm w-100 text-start text-dark py-3 px-3 d-flex justify-content-between align-items-center"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false">
                                <span class="small fw-semibold">¿Es seguro compartir el código QR?</span>
                                <i class="pli-arrow-down small text-muted"></i>
                            </button>
                            <div id="faq4" class="collapse" data-bs-parent="#faq2fa">
                                <p class="small px-3 pb-3 mb-0">
                                    <strong>No.</strong> El QR y la clave secreta son equivalentes a su contraseña
                                    2FA. Nunca los envíe por correo ni los comparta en capturas de pantalla.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
