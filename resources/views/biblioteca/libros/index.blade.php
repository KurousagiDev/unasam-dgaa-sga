@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Materiales bibliográficos por escuela</h1>
@endsection
@section('breadcrumb')
    <li class="active">Materiales</li>
    @if(!!$escuela)
        <li class="active">{{$escuela->nombre}}</li>
    @endif
@endsection
@section('content')
    <div class="row">
        <div class="col-md-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-bordered-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Filtros</h3>
                        </div>
                        <div class="panel-body">
                            <form action="">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="escuelas" class="control-label">Escuelas</label>
                                            <select class="form-control" id="escuela" name="escuela_id">
                                                @foreach($escuelas as $e)
                                                    <option value="{{$e->id}}">{{$e->nombre}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <button class="btn btn-primary">Seleccionar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @if(!!$escuela)
                <div class="row">
                    <div class="col-md-12">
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
                                    <a class="list-group-item">
                                        <i class="pli-books icon-lg icon-fw"></i>
                                        <span class="pull-right text-bold">{{$total}}</span>
                                        Total de alumnos en la escuela
                                    </a>
                                    <a class="list-group-item">
                                        <i class="ti-stats-up icon-lg icon-fw"></i>
                                        <span class="pull-right text-bold">
                                 {{sprintf('%0.2f',$alumnos->count()/$total*100)}}
                                            %
                                            <div class="progress progress-sm">
                                                <div style="width:{{$alumnos->count()/$total*100}}%"
                                                     class="progress-bar {{$alumnos->count()/$total*100<=25?'progress-bar-danger':
                                                ($alumnos->count()/$total*100<=50?'progress-bar-warning':'progress-bar-success') }}">
                                                    {{sprintf('%0.2f',$alumnos->count()/$total*100)}}%
                                                </div>
                                            </div>
                                </span>
                                        % que usa
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        @if(!!$escuela)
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
        @endif
    </div>
@endsection
@section('js')
    <script>
        $(document).ready(function () {
            $("#tabla").DataTable();
        });
    </script>
@endsection