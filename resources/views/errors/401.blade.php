@extends('layout.principal')
@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-danger panel-bordered-danger">
                <div class="panel-heading">
                    <h3 class="panel-title">No puede acceder a esta página</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <h3>{{utf8_encode($alumno->NombreCompleto)}}</h3>
                    </div>
                    <hr>
                    <div class="alert">
                        <h4><i class="fa fa-warning fa-2x"></i> {!! utf8_encode($razon) !!}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection