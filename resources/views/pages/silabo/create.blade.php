@extends('layout.principal')
@section('pagetitle', 'Ficha socioeconómica')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Registrar nueva ficha</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')

@endsection
{{--Custom Imports--}}
@section('css')

@endsection
@section('js')

    <script src="{{elixir('js/ficha.js')}}"></script>
@endsection