@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Inicio</h1>
@endsection
@section('breadcrumb')

@endsection
@section('content')
    <div class="row">
        <div class="col-md-6 col-lg-6">

            <div class="panel media pad-all">
                <div class="media-left">
                    <a href="{{route('alumno.ficha.create', user())}}">
									<span class="icon-wrap icon-wrap-sm icon-bar bg-success">
									<i class="fa fa-plus fa-2x"></i>
									</span>
                    </a>
                </div>
                <div class="media-body">
                    <p class="text-2x mar-no text-thin">Registrar nueva ficha socioeconómica</p>

                </div>
            </div>

        </div>
        <div class="col-md-6 col-lg-6">

            <div class="panel media pad-all">
                <div class="media-left">
                    <a href="{{route('alumno.ficha.index', user())}}">
									<span class="icon-wrap icon-wrap-sm icon-bar bg-danger">
									<i class="fa fa-search fa-2x"></i>
									</span>
                    </a>
                </div>
                <div class="media-body">
                    <p class="text-2x mar-no text-thin">Ver mis fichas registradas</p>

                </div>
            </div>

        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#Home').addClass('active');


    </script>
@endsection