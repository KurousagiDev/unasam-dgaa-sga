@extends('auth.layout')
@section('form')
    <form role="form" class="form-layout" action="/login" method="POST">
        {{ csrf_field() }}
        <div class="text-center m-a-0">
            <img src="/images/logo_frase.png" style="width: 350px;" alt="">
            <h4 class="text-uppercase">Bienvenido al <br>Sistema de Gestión Académica <br><b>SGA UNASAM</b></h4>

            <p>Por favor ingrese a su cuenta</p>
        </div>
        <div class="form-inputs p-b">
            <label class="text-uppercase">Perfil</label>
            <select name="tipoUsuario" id="tipoUsuario" class="form-control input-lg" style="width: 100% !important">
                <option value="1" {{ old('tipoUsuario') == 1 ? 'selected' : '' }}>Alumno</option>
                <option value="2" {{ old('tipoUsuario') == 2 ? 'selected' : '' }}>Docente</option>
                <option value="3" {{ old('tipoUsuario') == 3 ? 'selected' : '' }}>Autoridad</option>
            </select>
            <hr>
            <label class="text-uppercase">Usuario</label>
            <input type="text" class="form-control input-lg" name="usuario" value="{{ old('usuario') }}"
                placeholder="Usuario" required>
            <label class="text-uppercase">Password</label>
            <input type="password" class="form-control input-lg" placeholder="Password" name="password" required>
            <!--a ui-sref="user.forgot">¿Olvidó su contraseña?</a-->
            @if (Session::has('message'))
            <div class="alert alert-danger">
                {{ Session::get('message') }}
            </div>
        @endif
                </div>
        <button class="btn btn-info btn-block btn-lg m-b bg-teal" type="submit">Entrar con mis credenciales</button>
        <a href="/auth/login" class="btn btn-primary btn-block btn-lg m-b" type="submit">
            <div class="row">
                <div class="col-xs-2">
                    <span><img src="/images/logo.png" alt="" height="40px"></span>
                </div>
                <div class="col-xs-10">
                    Ingresar con el <br> Sistema Integrado de Acceso</div>
            </div>
        </a>
        <div class="divider">
            <span>O quizá está buscando</span>
        </div>
        <!--div class="list-group">
            <a class="list-group-item list-item-sm" href="/reportes">Reportes de licenciamiento</a>
            <a class="list-group-item list-item-sm active" href="/normativa">Normatividad vigente</a>
            <a class="list-group-item list-item-sm active" href="/manuales">Manuales de uso</a>
            <a class="list-group-item list-item-sm" href="/indicadores/encuestas_academicas">Supervisión académica
                permanente</a>
            <a class="list-group-item list-item-sm active" href="http://campus.unasam.edu.pe">Sistema virtual de
                aprendizaje</a>
            <a class="list-group-item list-item-sm" href="https://linktr.ee/ogeunasam"> Contacto OGE </a>
        </!--div-->
        <p class="text-center">
            <small><em><a href="#">Oficina General de Estudios - Vicerrectorado Académico</a></em></small>
        </p>
    </form>
@endsection
@section('js')
    @if (count($errors) > 0)
        <script>
            @foreach ($errors->all() as $error)
                swal('Error', '{{ $error }}', 'error');
            @endforeach
        </script>
    @endif
@endsection
