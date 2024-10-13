@extends('auth.main')
@section('form')
    <div class="cls-content">
        <h1 class="error-code text-warning">404</h1>

        <p class="h4 text-thin pad-btm mar-btm">
            <i class="fa fa-exclamation-circle fa-fw"></i>
           
            {{ $exception->getMessage()? $exception->getMessage() : 'Página no encontrada' }}
        </p>

        <div class="row mar-btm">
            <form class="col-xs-12 col-sm-10 col-sm-offset-1" method="post" action="pages-search-results.html">
                <input type="text" placeholder="Search.." class="form-control input-lg error-search">
            </form>
        </div>
        <br>

        <div class="pad-top"><a class="btn-link" href="{{url('/')}}">Ir a la Página Principal</a></div>
    </div>
@endsection