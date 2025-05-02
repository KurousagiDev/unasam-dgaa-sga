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
        <div class="col-md-4 text-end">
            <div class="form-check">
                <input id="detallado" class="form-check-input" type="checkbox" v-model="detallado">
                <label for="detallado" class="form-check-label">Detallado</label>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body" id="panel_carga" data-target="#panel_carga">
                    @include('plan_estudios::app.planes.edit_old.1_datos_generales')
                    <hr>
                    @include('plan_estudios::app.planes.edit_old.2_diagnostico_competencias')
                    <hr>
                    @include('plan_estudios::app.planes.edit_old.3_areas_formacion')
                    <hr>
                    @include('plan_estudios::app.planes.edit_old.4_organizacion')
                    <hr>
                    @include('plan_estudios::app.planes.edit_old.5_sumillas')
                    <hr>
                    @include('plan_estudios::app.planes.edit_old.6_perfil_docente')
                    <hr>
                    @include('plan_estudios::app.planes.edit_old.7_graduacion')
                    <hr>
                    @include('plan_estudios::app.planes.edit_old.8_recursos')
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                detallado: true
            }
        });
    </script>
@endsection