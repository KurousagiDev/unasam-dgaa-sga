@extends('layout.principal')
@section('pagetitle', 'Índice de usuarios')
{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">ïndice general de usuarios</h1>
@endsection

{{--Content--}}
@section('content')
    <div class="col-md-8">
        <div class="panel panel-bordered-primary" id="app">
            <div class="panel-body">
                <table class="table table-condensed">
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
                                <a href="{{route('user.edit', $usuario)}}" class="btn btn-xs btn-icon fa fa-edit btn-default btn-hover-mint"></a>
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
            <div class="panel-body">
                <a href="{{route('user.create')}}" class="link">Nuevo usuario</a>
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
        $('#escuela').select2();
        $("#escuelas").click(function () {
            if ($("#escuelas").is(':checked')) {
                $("#escuela > option").prop("selected", "selected");
                $("#escuela").trigger("change");
            } else {
                $("#escuela > option").removeAttr("selected");
                $("#escuela").trigger("change");
            }
        });
        $('#departamento').select2();
        $("#departamentos").click(function () {
            if ($("#departamentos").is(':checked')) {
                $("#departamento > option").prop("selected", "selected");
                $("#departamento").trigger("change");
            } else {
                $("#departamento > option").removeAttr("selected");
                $("#departamento").trigger("change");
            }
        });

        $('#role').select2();

    </script>
@endsection