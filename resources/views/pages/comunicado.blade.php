<!DOCTYPE html>
<html lang="es" data-bs-theme="light" data-scheme="navy">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Comunicado - SGA UNASAM</title>

    <meta property="og:title" content="Comunicado: suspensión temporal del SGA y SVA">
    <meta property="og:description" content="Servicios fuera de línea desde el 22/10/2026 4:00 p. m. hasta el 23/10/2026 7:00 a. m.">
    <meta property="og:image" content="{{ asset('images/bg/comunicado_mantenimiento_2026-2.jpg') }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/vendor/nifty4/css/bootstrap.css">
    <link rel="stylesheet" href="/vendor/nifty4/css/nifty.min.css">
    <link rel="stylesheet" href="/vendor/nifty4/premium/icon-sets/solid-icons/premium-solid-icons.min.css">

    <style>
        body {
            background: #0f2a4a url('/images/bg/bg-img-8.jpg?asd=1') center / cover fixed no-repeat;
        }

        .comunicado-wrap {
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .comunicado-img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: .5rem;
        }

        .comunicado-link {
            display: block;
            cursor: zoom-in;
        }

        .login-panel {
            max-width: 420px;
        }
    </style>
</head>

<body>
    <div class="comunicado-wrap d-flex align-items-center justify-content-center">
        <div class="container-xl">
            <div class="row g-4 align-items-center justify-content-center">

                {{-- Comunicado (destacado) --}}
                <div class="col-12 col-lg-7 col-xl-7">
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-2 p-md-3">
                            <a class="comunicado-link" href="{{ asset('images/bg/comunicado_mantenimiento_2026-2.jpg') }}"
                               target="_blank" rel="noopener" title="Ver imagen completa">
                                <img class="comunicado-img"
                                     src="{{ asset('images/bg/comunicado_mantenimiento_2026-2.jpg') }}"
                                     alt="Comunicado: suspensión temporal de los servicios del SGA y SVA. Inicio: viernes 23 de octubre de 2026, 4:00 p. m. Restablecimiento previsto: sábado 24 de octubre de 2026, 7:00 a. m.">
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Acceso al sistema --}}
                <div class="col-12 col-lg-5 col-xl-4 d-flex justify-content-center">
                    <div class="card shadow-lg border-0 w-100 login-panel">
                        <div class="card-body p-4">
                            <div class="text-center mb-3">
                                <img src="/images/logo_frase.png" style="width: 100%; max-width: 280px;" alt="UNASAM">
                                <h5 class="mt-2 mb-1">Sistema de Gestión Académica <b>SGA UNASAM</b></h5>
                                <p class="text-muted small mb-0">Ingrese sus credenciales cuando el servicio sea restablecido.</p>
                            </div>

                            @if (Session::has('message'))
                                <div class="alert alert-danger py-2">{{ Session::get('message') }}</div>
                            @endif

                            <form role="form" action="/login" method="POST">
                                {{ csrf_field() }}
                                <div class="mb-2">
                                    <label class="text-uppercase small">Perfil</label>
                                    <select name="tipoUsuario" class="form-select form-select-sm">
                                        <option value="1" {{ Session::get('tipoUsuario') == 1 ? 'selected' : '' }}>Alumno</option>
                                        <option value="2" {{ Session::get('tipoUsuario') == 2 ? 'selected' : '' }}>Docente</option>
                                        <option value="3" {{ Session::get('tipoUsuario') == 3 ? 'selected' : '' }}>Autoridad</option>
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label class="text-uppercase small">Usuario</label>
                                    <input type="text" class="form-control form-control-sm" name="usuario"
                                           value="{{ Session::get('usuario') }}" placeholder="Usuario"
                                           autocomplete="username" required>
                                </div>
                                <div class="mb-3">
                                    <label class="text-uppercase small">Password</label>
                                    <input type="password" class="form-control form-control-sm" name="password"
                                           placeholder="Password" autocomplete="current-password" required>
                                </div>
                                <div class="d-grid">
                                    <button class="btn btn-primary" type="submit">Ingresar</button>
                                </div>
                            </form>

                            <div class="d-flex align-items-center my-3">
                                <hr class="flex-grow-1 m-0">
                                <span class="px-3 text-muted small">o</span>
                                <hr class="flex-grow-1 m-0">
                            </div>

                            <div class="d-grid">
                                <a href="/login" class="btn btn-outline-primary btn-sm">Ir a la página de inicio de sesión</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="/vendor/nifty4/vendors/popperjs/popper.min.js"></script>
    <script src="/vendor/nifty4/vendors/bootstrap/bootstrap.min.js"></script>
    <script src="/vendor/nifty4/js/nifty.min.js"></script>
</body>

</html>
