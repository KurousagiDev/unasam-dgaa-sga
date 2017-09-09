@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Asignación de Carga Docente
        <small>Para el semestre {{config('settings.semestre')}}</small>
    </h1>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-colorful">
                <div class="alert alert-info">
                    <h4><i class="fa fa-warning fa-2x"></i> {!! $mensaje !!}</h4>
                </div>
            </div>
        </div>

    </div>
@endsection
