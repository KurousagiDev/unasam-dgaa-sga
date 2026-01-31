@extends('layouts.nifty3.auth')
@section('content')
    <form role="form" class="mt-4" action="{{ route('trabajador.confirmar.correo.post', $trabajador) }}" method="POST" id="app">
        {{ csrf_field() }}
        {{ method_field('PATCH') }}
        <div class="text-left m-a-0">
            <strong>Para continuar con el ingreso al sistema, debe ingresar un correo válido</strong>
            <br>
            Asegúrese de que sea un correo válido, le llegará un correo de confirmación <br> al correo ingresado que debe confirmar para continuar con el
            ingreso al
            sistema.
        </div>
        <div class="mb-3">

            <br>
            <div class="alert alert-info d-flex align-items-center">
                <i class="psi-information fs-2 me-2"></i>
                <div>
                    Ingrese su correo institucional si cuenta con uno <br> Si no cuenta con uno, puede ingresar su correo personal.</div>
            </div>
        </div>
        <div class="my-3">
            <label for="Email" class="text-uppercase">Correo Electrónico</label>
            <input type="email" class="form-control input-lg" placeholder="correo@ejemplo.com" name="email" v-model="email"
                   required>
        </div>
        <div class="mb-3">
            <label for="email_confirmation" class="text-uppercase">Confirmar correo: </label>
            <input type="email" class="form-control input-lg" id="email_confirmation" v-model="email_confirmation"
                   name="email_confirmation" placeholder="Confirmar correo" >
        </div>
        <div class="d-grid">
            <button class="btn btn-primary btn-block btn-md"
            :disabled="email_confirmation == '' || !email_valido || !emails_concuerdan"
                     type="submit">Confirmar correo
            </button>
        </div>

        <div class="d-grid mt-3">

            <button class="btn btn-danger btn-block btn-md m-b" v-if="!emails_concuerdan && email_confirmation != ''" type="submit" disabled>Los
                correos
                ingresados no concuerdan
            </button>
            <button class="btn btn-danger btn-block btn-md m-b" v-if="!email_valido && email_confirmation != ''" type="submit" disabled>Ingrese un
                correo válido
            </button>
        </div>
    </form>
    @if (Session::has('message'))
        <div class="d-flex justify-content-between mt-3">
            <div class="alert alert-danger w-100">
                {{ Session::get('message') }}
            </div>
        </div>
    @endif
    @if (!$errors->isEmpty())
        <div class="d-flex justify-content-between">
            <div class="alert alert-danger w-100">
                <ul class="list-group ps-3">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
            </div>
        </div>
    @endif
    @if (Session::has('success'))
        <div class="d-flex justify-content-between mt-3">
            <div class="alert alert-success w-100">
                {{ Session::get('success') }}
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
                email_confirmation: '',
                email: '{{ old('Email', $trabajador->Email ?? '') }}'
            },
            computed: {
                emails_concuerdan: function() {
                    return this.email_confirmation == this.email;
                },
                email_valido: function() {
                    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    return emailRegex.test(this.email) && this.email != '';
                }
            }
        });
    </script>
@endsection
