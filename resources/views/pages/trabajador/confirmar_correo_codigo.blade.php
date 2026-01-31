@extends('layouts.nifty3.auth')
@section('content')
    <form role="form" class="mt-4" action="{{ route('trabajador.confirmar.correo.codigo.post', $trabajador) }}" method="POST">
        {{ csrf_field() }}

        <div class="text-left m-a-0">
            <strong>Ingrese el código de confirmación enviado a su correo</strong>
            <br>
            <span class="text-muted">Este código es válido por 20 minutos.</span>
        </div>

        <div class="my-3">
            <label for="codigo" class="text-uppercase">Código de confirmación</label>
            <input type="text" class="form-control input-lg" id="codigo" name="codigo"
                   placeholder="Ejemplo: A1B2C3" required autofocus>
        </div>

        <div class="d-grid">
            <button class="btn btn-primary btn-block btn-md" type="submit">
                Validar código
            </button>
        </div>
        <div class="d-grid mt-3">
            <a href="{{ route('trabajador.confirmar.correo', $trabajador) }}" class="text-decoration-none">
                Volver a ingresar un nuevo correo
            </a>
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
    @if (Session::has('error'))
        <div class="d-flex justify-content-between mt-3">
            <div class="alert alert-danger w-100">
                {{ Session::get('error') }}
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
