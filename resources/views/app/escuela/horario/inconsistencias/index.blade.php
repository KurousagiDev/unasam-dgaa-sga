@extends('layout.principal')
@section('title')
    <div class="text-center">
        <h1 class="page-header text-center">Inconsistencias de horarios</h1>
        <p1 class="text-light text-center">{{$escuela->nombre}}</p1>
    </div>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="panel">
                <div class="panel-body text-center">
                    <div class="pad-ver mar-top text-main"><i class="pli-tablet icon-4x"></i></div>
                    <p class="text-lg text-semibold mar-no text-main">Consistencias de horas programadas</p>
                    <p class="text-muted"></p>
                    <p class="text-sm">Consultar el número de horas requeridas por curso aperturado y el número de horas programadas.</p>
                    <hr>
                    <a href="{{route('escuela.horario.inconsistencias.consistencia_horas', $escuela)}}"
                       class="btn btn-primary">Ver ahora</a>
                </div>
            </div>
        </div>
    </div>
@endsection