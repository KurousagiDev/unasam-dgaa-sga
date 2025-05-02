@extends('plan_estudios::layouts.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>Observaciones</li>
    <li class="active">{{$plan->escuela->abreviatura}}</li>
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
    @if($plan->porcentaje > 75)
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default">
                <table class="table table-condensed table-bordered-2">
                    <thead>
                    <tr>
                        <th class="text-center" width="30%" rowspan="2">Sección</th>
                        <th class="text-center" width="10%" rowspan="2">Sistema</th>
                        <th class="text-center" colspan="2">Tiene</th>
                        <th class="text-center" rowspan="2">Observaciones</th>
                    </tr>
                    <tr>
                        <th class="text-center">Sí</th>
                        <th class="text-center">No</th>
                    </tr>
                    </thead>
                    <tbody>
                    @include('plan_estudios::app.planes.show.0_datos_generales')
                    @include('plan_estudios::app.planes.show.1_descripcion_carrera')
                    @include('plan_estudios::app.planes.show.2_estudio_demanda')
                    @include('plan_estudios::app.planes.show.3_modelo_educativo')
                    @include('plan_estudios::app.planes.show.4_perfil_egreso')
                    @include('plan_estudios::app.planes.show.5_areas_formacion_general')
                    @include('plan_estudios::app.planes.show.6_area_formacion_especifica')
                    @include('plan_estudios::app.planes.show.7_plan_estudios')
                    @include('plan_estudios::app.planes.show.8_perfil_docente')
                    @include('plan_estudios::app.planes.show.9_silabo')
                    @include('plan_estudios::app.planes.show.10_implementacion_curriculo')
                    @include('plan_estudios::app.planes.show.11_graduacion_titulacion')
                    @include('plan_estudios::app.planes.show.12_recursos')
                    @include('plan_estudios::app.planes.show.13_evaluacion_curriculo')
                    @include('plan_estudios::app.planes.show.14_totales')
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-info">
                    Se requiren más datos para poder realizar observaciones en este plan curricular.
                </div>
            </div>
        </div>
    @endif
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app"
        });
    </script>
@endsection
@section('css')
    <link rel="stylesheet" href="{{asset('css/plan_estudios/extras.css')}}">
    <style>
        td{
            vertical-align: middle !important;
        }
    </style>
@endsection