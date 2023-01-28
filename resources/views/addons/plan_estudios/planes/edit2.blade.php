@extends('layouts.addons.plan_estudios.app')
@section('title')
    <div class="row">
        <div class="col-md-8">
            <h1 class="page-header text-overflow">Plan de estudios</h1>

        </div>
        <div class="col-md-4 text-right">
            <div class="checkbox">
                <input id="detallado" class="magic-checkbox" type="checkbox" v-model="detallado">
                <label for="detallado">Detallado</label>
            </div>
        </div>
    </div>
@endsection
@section('breadcrumb')
    <li>{{$plan->escuela->abreviatura}}</li>
@endsection

@section('containerclass','aside-in aside-bright')
@section('aside')
    <div class="pad-all text-center">
        <ui-button style="width: 100%; height: 4rem; font-size: 1.2rem; color: white" size="large" color="primary" type="primary"
                   href="/plan_estudios/plan/{{$plan->id}}" target="_blank">Ver plan
        </ui-button>
    </div>
    <hr>
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{$escuelas->count()}}</span>Escuelas
    </p>
    <!--Family-->
    <div class="list-group">
        @foreach($escuelas as $esc)
            <a href="{{$esc->plan_id!=0?route('plan_estudios.plan.edit', $esc->plan_id):'#'}}" class="list-group-item list-item-sm {{$esc->id === $plan->escuela_id?'active':''}}">
                <span class="badge {{$esc->id === $plan->escuela_id?'badge-default':'badge-info'}}">{{round($esc->porcentaje,2)}}%</span>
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
                    @include('addons.plan_estudios.planes.edit.widgets.0_datos_generales')
                    <hr>
                    @include('addons.plan_estudios.planes.edit.widgets.1_descripcion_carrera')
                    <hr>
                    @include('addons.plan_estudios.planes.edit.widgets.2_estudio_demanda')
                    <hr>
                    @include('addons.plan_estudios.planes.edit.widgets.3_modelo_educativo')
                    <hr>
                    @include('addons.plan_estudios.planes.edit.widgets.4_perfil_egreso')
                    <hr>
                    @include('addons.plan_estudios.planes.edit.widgets.4_5_cursos')
                    <hr>
                    @include('addons.plan_estudios.planes.edit.widgets.5_area_general')
                    <hr>
                    @include('addons.plan_estudios.planes.edit.widgets.7_plan_estudios')
                    <hr>
                    @include('addons.plan_estudios.planes.edit.widgets.8_perfil_docente')
                    <hr>
                    @include('addons.plan_estudios.planes.edit.widgets.10_implementacion_curriculo')
                    <hr>
                    @include('addons.plan_estudios.planes.edit.widgets.11_graduacion')
                    <hr>
                    @include('addons.plan_estudios.planes.edit.widgets.12_recursos')
                    <hr>
                    @include('addons.plan_estudios.planes.edit.widgets.13_coherencia')
                    <hr>
                    @include('addons.plan_estudios.planes.edit.widgets.13_3_valoracion')
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#main_app",
            data: {
                detallado: true
            }
        });
    </script>
@endsection