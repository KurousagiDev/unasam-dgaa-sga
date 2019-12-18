@extends('layouts.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>{{$plan->escuela->abreviatura}}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default">
                <div class="panel-body" id="panel_carga" data-target="#panel_carga">
                    @include('plan_estudios.planes.edit.1_datos_generales')
                    <hr>
                    @include('plan_estudios.planes.edit.2_diagnostico_competencias')
                    <hr>
                    @include('plan_estudios.planes.edit.3_areas_formacion')
                    <hr>
                    @include('plan_estudios.planes.edit.4_organizacion')
                    <hr>
                    @include('plan_estudios.planes.edit.5_sumillas')
                    <hr>
                    @include('plan_estudios.planes.edit.6_perfil_docente')
                    <hr>
                    @include('plan_estudios.planes.edit.7_graduacion')
                    <hr>
                    @include('plan_estudios.planes.edit.8_recursos')
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app"
        });
    </script>
@endsection