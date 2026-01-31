@extends('layouts.nifty3.auth')
@section('content')
    <form role="form" class="mt-4" action="/password/reset" method="POST" id="app">
        {{ csrf_field() }}
        <div class="text-center m-a-0">
            <img src="/images/logo_frase.png" alt="">
            <h4 class="text-uppercase">Sistema de Gestión Académica <br>UNASAM</h4>
            <hr>
            <div class="alert alert-info"><strong>Para continuar con el ingreso al sistema, debe cambiar su
                    contraseña</strong></div>
        </div>
        <div class="mb-3">
            <label class="text-uppercase">Nuevo Password</label>
            <input type="password" class="form-control input-lg" placeholder="Password" name="password" v-model="password"
                required>
        </div>
        <div class="mb-3">
            <label for="password_confirmation" class="text-uppercase">Confirmar password: </label>
            <input type="password" class="form-control input-lg" id="password_confirmation" v-model="password_confirmation"
                name="password_confirmation" placeholder="Confirmar password" required>
            <!--a ui-sref="user.forgot">¿Olvidó su contraseña?</a-->
        </div>
        <div class="d-grid">
            <button class="btn btn-primary btn-block btn-md" v-if="passwords_concuerdan && !passwords_muy_cortos"
                :disabled="password_confirmation == ''" type="submit">Cambiar mi
                contraseña
            </button>
            <button class="btn btn-danger btn-block btn-md m-b" v-if="passwords_muy_cortos && passwords_concuerdan" disabled type="submit">
                Contraseña demasiado corta
            </button>
            <button class="btn btn-danger btn-block btn-md m-b" v-if="!passwords_concuerdan" type="submit" disabled>Las
                contraseñas
                ingresadas no concuerdan
            </button>
        </div>
        <p class="text-center">
            <small><em><a href="#">Oficina General de Estudios - Vicerrectorado Académico</a></em></small>
        </p>
    </form>
    @if (Session::has('message'))
        <div class="d-flex justify-content-between mt-3">
            <div class="alert alert-danger w-100">
                {{ Session::get('message') }}
            </div>
        </div>
    @endif

@endsection
@section('js')
    <script src="{{ asset('js/vue.min.js') }}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                password_confirmation: '',
                password: ''
            },
            computed: {
                passwords_concuerdan: function() {
                    return this.password_confirmation == this.password;
                },
                passwords_muy_cortos: function() {
                    return (this.password.length < 12 || this.password_confirmation.length < 12) && 
                        this.password_confirmation != '' && this.password != '';
                }
            }
        });
    </script>
@endsection