@extends('plan_estudios::layouts.app')
@section('header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">{{ $plan->escuela->nombre }}</a></li>
        </ol>
    </nav>
    <div class="row mb-1 mt-3">
        <div class="col-md-8">
            <h1 class="page-title mb-0 display-6 fw-bold">Plan de estudios</h1>
            <p class="lead">Edición de plan de estudios</p>
        </div>
        <div class="col-md-4 text-right">
            <div class="checkbox">
                <input id="detallado" class="magic-checkbox" type="checkbox" v-model="detallado">
                <label for="detallado">Detallado</label>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body" id="panel_carga" data-target="#panel_carga">
                    @include('plan_estudios::app.planes.edit.widgets.0_datos_generales')
                    <hr>
                    @include('plan_estudios::app.planes.edit.widgets.1_descripcion_carrera')
                    <hr>
                    @include('plan_estudios::app.planes.edit.widgets.2_estudio_demanda')
                    <hr>
                    @include('plan_estudios::app.planes.edit.widgets.3_modelo_educativo')
                    <hr>
                    @include('plan_estudios::app.planes.edit.widgets.4_perfil_egreso')
                    <hr>
                    @include('plan_estudios::app.planes.edit.widgets.4_5_cursos')
                    <hr>
                    @include('plan_estudios::app.planes.edit.widgets.5_area_general')
                    <hr>
                    @include('plan_estudios::app.planes.edit.widgets.7_plan_estudios')
                    <hr>
                    @include('plan_estudios::app.planes.edit.widgets.8_perfil_docente')
                    <hr>
                    @include('plan_estudios::app.planes.edit.widgets.10_implementacion_curriculo')
                    <hr>
                    @include('plan_estudios::app.planes.edit.widgets.11_graduacion')
                    <hr>
                    @include('plan_estudios::app.planes.edit.widgets.12_recursos')
                    <hr>
                    @include('plan_estudios::app.planes.edit.widgets.13_coherencia')
                    <hr>
                    @include('plan_estudios::app.planes.edit.widgets.13_3_valoracion')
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
