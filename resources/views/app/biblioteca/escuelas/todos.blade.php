@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Estudiantes que hacen uso de los servicios del centro de información</h1>
@endsection
@section('breadcrumb')
    <li class="active">Todas las escuelas</li>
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
                            <span class="pull-right text-bold">{{$alumnos->count()}}</span>
                            Total de alumnos usuarios
                        </a>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="panel panel-bordered-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Alumnos</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-condensed" id="tabla" style="font-size: 11px">
                                <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Apellidos y nombres</th>
                                    <!--th>DNI</th-->
                                    <th>Libro</th>
                                    <th>Autor</th>
                                    <th>Fecha préstamo</th>
                                    <th>Fecha devolución</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($alumnos as $alumno)
                                    <tr>
                                        <td>{{$alumno->codigo}}</td>
                                        <td>{{$alumno->apellidos}} {{$alumno->nombres}}</td>
                                    <!--td>{{$alumno->dni}}</td-->
                                        <td>{{$alumno->titulo}}</td>
                                        <td>{{$alumno->autor}}</td>
                                        <td>{{$alumno->fecha_prestamo}}</td>
                                        <td>{{$alumno->fecha_devolucion}}</td>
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