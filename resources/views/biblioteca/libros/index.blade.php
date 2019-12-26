@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Materiales bibliográficos con más demanda</h1>
@endsection
@section('breadcrumb')
    <li class="active">Todos los materiales</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-3">
            <div class="panel panel-bordered-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Resumen</h3>
                </div>
                <div class="panel-body">
                    <div class="list-group bg-trans pad-btm">
                        <a class="list-group-item">
                            <i class="pli-students icon-lg icon-fw"></i>
                            <span class="pull-right text-bold">{{$libros->count()}}</span>
                            Total de materiales
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="panel panel-bordered-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Materiales bibliográficos</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-condensed" id="tabla" style="font-size: 11px">
                                <thead>
                                <tr>
                                    <th>Libro</th>
                                    <th>Autor</th>
                                    <th>Préstamos</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($libros as $libro)
                                    <tr>
                                        <td>{{$libro->titulo}}</td>
                                        <td>{{$libro->autor}}</td>
                                        <td>{{$libro->veces}}</td>
                                    </tr>
                                @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $(document).ready(function () {
            $("#tabla").DataTable();
        });
    </script>
@endsection