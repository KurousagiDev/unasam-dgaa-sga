@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Resoluciones</h1>
@endsection
@section('breadcrumb')
    <li>{{ $resolucion->semestre }}</li>
    <li class="active">{{ $resolucion->numero_resolucion }}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-thin">Motivo de la resolución</h5>
                            <p>{{ $resolucion->motivo == 'reincorporacion' ? 'Reincorporación' : ucfirst($resolucion->motivo) }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-thin">Fecha de la resolución</h5>
                            <p>{{ $resolucion->fecha_resolucion }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-thin">Fecha de registro</h5>
                            <p>{{-- $resolucion->created_at --}}</p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-thin">Número de la resolución</h5>
                            <p>{{ $resolucion->numero_resolucion }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8">
                            <h5 class="text-thin">Alumnos afectados</h5>

                            <ul>
                                @foreach ($resolucion->alumnos as $alumno)
                                    <li>
                                        <b>{{ $alumno->codigo }}</b>:
                                        {{ $alumno->NombreCompleto }}

                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {},
            created: function() {

            },
            methods: {}
        });
    </script>
@endsection
