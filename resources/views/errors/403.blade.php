@extends('auth.main')
@section('form')
    <div class="cls-content">
        <h1 class="error-code text-danger">403</h1>

        <p class="h4 text-thin pad-btm mar-btm">
            <i class="fa fa-exclamation-circle fa-fw"></i>
            Error. No tiene Autorización para visualizar esta página.
        </p>

        <div class="row mar-btm">
            <div class="alert alert-danger">
                {{ $exception->getMessage() }}
            </div>
        </div>
        <br>

        <div class="pad-top"><a class="btn-link" href="{{url('/')}}">Ir a la Página Principal</a></div>
    </div>
@endsection