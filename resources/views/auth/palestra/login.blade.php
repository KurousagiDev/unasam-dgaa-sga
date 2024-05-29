@extends('layouts.nifty3.app')
@section('pagetitle', 'Login Palestra')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item active" aria-current="page">Palestra</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Login Palestra</h1>
    <p class="lead">
        Tirant Online Perú
    </p>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row g-3">
        <div class="col-md-3 col-sm-3 col-lg-4"></div>
        <div class="col-12 col-md-6 col-sm-6 col-lg-4">
            <div class="card">
                <img src="/images/image_palestra.jpeg" style="width: 100%; padding: 10px" alt="">
                <hr>
                <div class="card-body">
                    <form role="form" class="form-layout" action="/auth/palestra/login" method="POST">
                        {{ csrf_field() }}
                        <div class="text-center m-a-0">
                            <h4 class="text-uppercase">Bienvenido al Sistema</h4>
                            <p>Haga click en Ingresar</p>
                        </div>
                        <div class="row g-3">
                            
                            <div class="col-12 text-center">
                                <button class="btn btn-lg btn-primary" type="submit">Ingresar</button>
                            </div>
                        </div>
                    </form>
                    @if (session()->has('error'))
                        <div class="alert alert-danger alert-dismissible fade show mt-5 mb-0" role="alert">
                            <strong>Error!</strong> {{ session()->get('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection
