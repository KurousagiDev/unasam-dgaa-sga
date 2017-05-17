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
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                Ficha del docente
            </h3>
        </div>
        <div class="panel-body">
            <form action="{{route('trabajador.docente.store', $docente)}}" method="POST" complete="Completado" @submit.prevent="guardarFicha()">
                {{csrf_field()}}
                <input type="hidden" v-model="docente.departamento_academico" value="{{$docente->DepartamentoAcademico}}">
                <input type="hidden" v-model="docente.trabajador" value="{{$docente->Trabajador}}">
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
    <script src="{{asset('js/plugins/bootstrap-datepicker.js')}}"></script>
    <script src="{{elixir('js/docente.js')}}"></script>
@endsection