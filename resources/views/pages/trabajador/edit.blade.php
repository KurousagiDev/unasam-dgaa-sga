@extends('layout.principal')
@section('pagetitle', 'Perfil - ' . $trabajador->NombreCompleto)

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Datos del docente</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="col-md-6">
        <div class="panel panel-primary panel-colorful-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">{{$trabajador->NombreCompleto}}</h3>
            </div>
            <div class="panel-body">
                <form action="{{route('trabajador.update', $trabajador)}}" method="POST" v-ajax complete="Completado">
                    {{method_field('PATCH')}}
                    <div class="form-group has-feedback"
                         :class="{'has-success': validPassword }">
                        <label for="password" class="control-label">Nuevo password</label>
                        <input type="password" class="form-control" id="password" v-model="password"
                               placeholder="Password">
                        <span class="fa fa-lg form-control-feedback" :class="validPassword?'fa-check':'fa-lock'"></span>
                        <small class="help-block" v-if="password.length < 4">El password es muy corto</small>
                    </div>
                    <div class="form-group has-feedback"
                         :class="{'has-success': validPassword }">
                        <label for="password_confirmation" class="control-label">Confirmar password:</label>
                        <input type="password" class="form-control" id="password_confirmation"
                               v-model="password_confirmation" placeholder="Confirmacion de password">
                        <span class="fa  fa-lg form-control-feedback"
                              :class="validPassword?'fa-check':'fa-archive'"></span>
                        <small class="help-block" v-if="!validPassword">Los password no concuerdan</small>
                    </div>
                    <hr>
                    <div class="form-group" :class="{'has-error': !currentPassword}">
                        <label for="currentPassword" class="control-label">Password actual</label>
                        <input type="password" class="form-control" id="currentPassword" v-model="currentPassword"
                               placeholder="Password actual">
                    </div>
                    <div class="form-group" v-if="valid">
                        <button type="submit" class="btn btn-hover-primary btn-default btn-labeled fa fa-save">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">
@endsection
@section('js')
    <script src="{{asset('js//plugins/bootstrap-datepicker.js')}}"></script>
    <script src="{{elixir('js/trabajador.js')}}">

    </script>
@endsection