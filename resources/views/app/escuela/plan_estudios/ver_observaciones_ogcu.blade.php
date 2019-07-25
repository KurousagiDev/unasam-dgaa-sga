@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Observacion(es) de la OGCU</h1>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-6">
            <div class="panel panel-bordered">
                <div class="panel-heading">
                    <h3 class="panel-title">{{$escuela->nombre}}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="list-group">
                                @foreach($observaciones as $observacion)
                                    <label for="">{{$observacion->observacion}}</label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

