@extends('layout.principal')
@section('pagetitle', 'Formulas')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Registrar nueva fórmula</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                Fórmulas
            </h3>
        </div>
        <div class="panel-body">
            <h4>
                La edición de fórmulas será habilitada el 17/05/2016
                <br>
                {{Carbon::setLocale('es')}} ({{ Carbon::parse('2016-05-17 18:00:00')->diffForHumans()}})
            </h4>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
@endsection
@section('js')
@endsection