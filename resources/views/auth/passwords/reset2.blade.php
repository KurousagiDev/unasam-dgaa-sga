@extends('auth.layout')
@section('form')
    <form role="form" class="form-layout" action="/password/{{$user->getId()}}/reset" method="POST" id="app">
        {{csrf_field()}}
        <div class="text-center m-a-0">
            <img src="/images/logo_frase.png" alt="">
            <h4 class="text-uppercase">Sistema de Gestión Académica <br>UNASAM</h4>
            <hr>
            <div class="alert alert-info"><strong>Cambio de contraseña</strong></div>
            <h5>
                {{$user->username}}
            </h5>
        </div>
        <div class="form-inputs p-b">
            <label class="text-uppercase">Nuevo Password</label>
            <input type="password" class="form-control input-lg" placeholder="Password" name="password"
                   v-model="password" required>
            <label for="password_confirmation" class="text-uppercase">Confirmar password: </label>
            <input type="password" class="form-control input-lg" id="password_confirmation"
                   v-model="password_confirmation" name="password_confirmation"
                   placeholder="Confirmar password" required>
            <!--a ui-sref="user.forgot">¿Olvidó su contraseña?</a-->
        </div>
        <button class="btn btn-info btn-block btn-lg m-b bg-teal" v-if="passwords_concuerdan && !passwords_muy_cortos"
                type="submit">Cambiar mi
            contraseña
        </button>
        <button class="btn btn-danger btn-block btn-lg m-b" v-if="passwords_muy_cortos" disabled type="submit">
            Contraseña demasiado corta
        </button>
        <button class="btn btn-danger btn-block btn-lg m-b" v-if="!passwords_concuerdan" type="submit" disabled>Las contraseñas
            ingresadas no concuerdan
        </button>
        <p class="text-center">
            <small><em><a href="#">Oficina General de Estudios - Vicerrectorado Académico</a></em></small>
        </p>
    </form>

@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                password_confirmation: '',
                password: ''
            },
            computed: {
                passwords_concuerdan: function () {
                    return this.password_confirmation == this.password;
                }, passwords_muy_cortos: function () {
                    return this.password.length < 6 || this.password_confirmation.length < 6;
                }
            }
        });
    </script>
    @if(Session::has('message'))
        <script>
            swal('Error', '{{Session::get('message')}}', 'error');
        </script>
    @endif
@endsection