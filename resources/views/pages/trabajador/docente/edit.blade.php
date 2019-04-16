@extends('layout.principal')
@section('pagetitle', 'Ficha docente')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Ficha del docente</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="edit">
        <div class="panel-heading">
            <h3 class="panel-title">
                Ficha del docente
            </h3>
        </div>
        <div class="panel-body">
            <input type="hidden" id="ruta_store" value="{{route('trabajador.docente.store', [$docente->Trabajador])}}">
            <form action="{{route('docente.update', $docente)}}" method="POST" @submit.prevent="guardarFicha()">
                {{csrf_field()}}
                {{method_field('PUT')}}
                <input type="hidden" id="docente" value="{{$docente}}">
                <input type="hidden" id="grados" value="{{$docente->grados}}">
                <input type="hidden" id="idiomas" value="{{$docente->idiomas}}">
                @include('pages.trabajador.docente.datos_personales')
                @include('pages.trabajador.docente.informacion_unasam')
                @include('pages.trabajador.docente.grados_titulos')
                @include('pages.trabajador.docente.idiomas')
                <button type="submit" class="btn btn-primary btn-labeled fa fa-save">Guardar</button>
            </form>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">
@endsection
@section('js')
    <script src="{{asset('js//plugins/bootstrap-datepicker.js')}}"></script>
    <script src="{{elixir('js/docente.js')}}"></script>
@endsection