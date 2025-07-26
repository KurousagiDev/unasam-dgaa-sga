@extends('layouts.nifty3.auth')
@section('content')
    <!-- Botón principal de Sistema Integrado de Acceso -->
    <div class="text-center mb-4">
        <h4 class="mb-3">Método de acceso recomendado</h4>
        <a href="/auth/login" class="btn btn-primary btn-lg d-block py-3" type="button">
            <img src="/images/logo.png" alt="" class="me-2" height="24px">
            <span class="fs-5">Sistema Integrado de Acceso</span>
        </a>
    </div>

    <!-- Separador -->
    <div class="d-flex align-items-center my-4">
        <hr class="flex-grow-1">
        <span class="px-3 text-muted small">O ingresa manualmente</span>
        <hr class="flex-grow-1">
    </div>

    <!-- Formulario manual (más pequeño y discreto) -->
    <div class="card border-0 bg-light">
        <div class="card-body p-3">
            <h6 class="card-title text-muted mb-3">Acceso manual</h6>
            <form role="form" action="/login" method="POST">
                {{ csrf_field() }}
                <div class="mb-2">
                    <label class="text-uppercase small">Perfil</label>
                    <select name="tipoUsuario" id="tipoUsuario" class="form-select form-select-sm" style="width: 100% !important">
                        <option value="1" {{ Session::get('tipoUsuario') == 1 ? 'selected' : '' }}>Alumno</option>
                        <option value="2" {{ Session::get('tipoUsuario') == 2 ? 'selected' : '' }}>Docente</option>
                        <option value="3" {{ Session::get('tipoUsuario') == 3 ? 'selected' : '' }}>Autoridad</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="text-uppercase small">Usuario</label>
                    <input type="text" class="form-control form-control-sm" name="usuario" value="{{ Session::get('usuario') }}"
                           placeholder="Usuario" autofocus autocomplete="username" required>
                </div>
                <div class="mb-3">
                    <label class="text-uppercase small">Password</label>
                    <input type="password" class="form-control form-control-sm" placeholder="Password" name="password" autocomplete="current-password" required>
                </div>

                <div class="d-grid">
                    <button class="btn btn-outline-primary btn-sm" type="submit">Ingresar</button>
                </div>
            </form>
        </div>
    </div>

    @if (Session::has('message'))
        <div class="d-flex justify-content-between mt-3">
            <div class="alert alert-danger w-100">
                {{ Session::get('message') }}
            </div>
        </div>
    @endif

    <!--div class="d-flex justify-content-between gap-md-5 mt-4">
                                <a href="./password-reminder/" class="btn-link text-decoration-none">Forgot password ?</a>
                            </!--div-->

@endsection
@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new bootstrap.Tooltip(document.querySelector('[data-bs-toggle="tooltip"]'));
        });
    </script>
@endsection
