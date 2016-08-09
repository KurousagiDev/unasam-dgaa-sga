@extends('layout.principal')
@section('pagetitle', 'Actas')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Aperturar aprobación de actas</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                Actas
            </h3>
        </div>
        <div class="panel-body">
            <form method="POST" action="{{route('acta.store')}}">
                {{csrf_field()}}
                <button class="btn btn-info btn-lg" type="submit">Aperturar aprobación de actas para docentes</button>
            </form>
        </div>
    </div>
@endsection