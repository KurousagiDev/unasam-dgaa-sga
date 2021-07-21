@extends('layouts.addons.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>{{$plan->escuela->abreviatura}}</li>
@endsection

@section('containerclass','aside-bright')
@section('aside')
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{$escuelas->count()}}</span>Escuelas
    </p>
    <!--Family-->
    <div class="list-group">
        @foreach($escuelas as $esc)
            <a class="list-group-item list-item-sm {{$esc->id === $plan->escuela_id?'active':''}}">
                <span class="badge {{$esc->id === $plan->escuela_id?'badge-default':'badge-info'}}">{{$esc->porcentaje}}%</span>
                <p class="list-group-item-text">{{$esc->abreviatura}}</p>
                <small class="text-muted">{{$esc->facultad->abreviatura}}</small>
            </a>
        @endforeach
    </div>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default">
                <div class="panel-body" id="panel_carga" data-target="#panel_carga">
                    @include('addons.plan_estudios.planes.edit_old.1_datos_generales')
                    <hr>
                    @include('addons.plan_estudios.planes.edit_old.2_diagnostico_competencias')
                    <hr>
                    @include('addons.plan_estudios.planes.edit_old.3_areas_formacion')
                    <hr>
                    @include('addons.plan_estudios.planes.edit_old.4_organizacion')
                    <hr>
                    @include('addons.plan_estudios.planes.edit_old.5_sumillas')
                    <hr>
                    @include('addons.plan_estudios.planes.edit_old.6_perfil_docente')
                    <hr>
                    @include('addons.plan_estudios.planes.edit_old.7_graduacion')
                    <hr>
                    @include('addons.plan_estudios.planes.edit_old.8_recursos')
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