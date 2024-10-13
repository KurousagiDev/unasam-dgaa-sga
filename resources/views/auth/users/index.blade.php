@extends('layout.principal')
@section('pagetitle', 'Índice de usuarios')
{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Índice general de usuarios</h1>
@endsection

{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-body">
                    <table class="table table-condensed" id="tabla_usuarios">
                        <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Roles</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($usuarios as $usuario)
                            <tr>
                                <td>{{$usuario->username}}</td>
                                <td>
                                    <ul class="list-group mar-no pad-no">
                                        @foreach($usuario->roles as $rol)
                                            <li class="list-group-item list-group-item-sm mar-no pad-no">{{$rol->descripcion}}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>
                                    <a href="{{route('user.edit', $usuario)}}"
                                       class="btn btn-xs btn-icon fa fa-edit btn-default btn-hover-mint"></a>
                                    <a href="{{route('auth.password.reset_user', $usuario)}}" title="Cambiar contraseña"
                                       class="btn btn-xs btn-icon fa fa-lock btn-default btn-hover-mint"></a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-title">
                    <h3 class="panel-heading">Operaciones</h3>
                </div>
                <div class="panel-body">
                    <a href="{{route('user.create')}}" class="btn btn-primary btn-labeled fa fa-plus">Nuevo usuario</a>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/select2.min.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/select2.min.js')}}"></script>
    <script>
        $('#tabla_usuarios').DataTable();
    </script>
@endsection