@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Recomendaciones realizadas por el docente: {{$cursoprogramado->trabajador->NombreCompleto}}</h1>
    <h5 class="text-overflow"> Curso:{{$cursoprogramado->datoscurso->Nombre}}</h5>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-6">
            <div class="panel panel-bordered">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-10">
                            <div class="list-group">
                                <p><b>Problemas detectados por el docente:</b></p>
                                <p>{{$recomendacion?utf8_encode($recomendacion->problema):''}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-bordered">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-10">
                            <div class="list-group">
                                <p><b>Posibles soluciones brindadas por el docente:</b></p>
                                <p>{{$recomendacion?utf8_encode($recomendacion->solucion):''}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

