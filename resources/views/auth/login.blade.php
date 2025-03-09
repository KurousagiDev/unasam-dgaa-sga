@extends('layouts.nifty3.auth')
@section('content')
    <form role="form" class="mt-4" action="/login" method="POST">
        {{ csrf_field() }}
        <div class="mb-3">

            <label class="text-uppercase">Perfil</label>
            <select name="tipoUsuario" id="tipoUsuario" class="form-select input-lg" style="width: 100% !important">
                <option value="1" {{ Session::get('tipoUsuario') == 1 ? 'selected' : '' }}>Alumno</option>
                <option value="2" {{ Session::get('tipoUsuario') == 2 ? 'selected' : '' }}>Docente</option>
                <option value="3" {{ Session::get('tipoUsuario') == 3 ? 'selected' : '' }}>Autoridad</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="text-uppercase">Usuario</label>
            <input type="text" class="form-control input-lg" name="usuario" value="{{ Session::get('usuario') }}"
                   placeholder="Usuario" autofocus autocomplete="username" required>
        </div>
        <div class="mb-3">
            <label class="text-uppercase">Password</label>
            <input type="password" class="form-control input-lg" placeholder="Password" name="password" autocomplete="current-password" required>
        </div>

        <div class="d-grid">
            <button class="btn btn-primary btn-md" type="submit">Ingresar</button>
        </div>
    </form>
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

    <div class="d-flex align-items-center justify-content-between border-top pt-3 mt-3">
        <h5 class="m-0">Ingresar con</h5>

        <!-- Social media buttons -->
        <div  data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="En proceso de migración" class="ms-3">
            <button disabled href="/auth/login"  class="btn btn-outline-secondary" type="button" >
                <img src="/images/logo.png" alt="" class="me-2" height="20px">
                <span>Sistema Integrado de Acceso</span>
            </button>
        </div>
        <!-- END : Social media buttons -->

    </div>
@endsection
@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new bootstrap.Tooltip(document.querySelector('[data-bs-toggle="tooltip"]'));
        });
    </script>
@endsection
