@extends('layout.principal')
@section('content')
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Escuelas</h3>
                </div>
                <div class="panel-body">
                    <table class="table table-bordered table-condensed">
                        <thead>
                        <tr>
                            <th>Abreviatura</th>
                            <th>Escuela</th>
                            <th>Facultad</th>
                            <th>Matriculados</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($usuario->escuelas as $escuela)
                            <tr>
                                <td>{{$escuela->abreviatura}}</td>
                                <td>{{$escuela->nombre}}</td>
                                <td>{{$escuela->facultad->nombre}}</td>
                                <td>{{$escuela->numero_alumnos($semestre)}}</td>
                                <td>

                                    <a class="add-tooltip btn btn-success btn-xs btn-labeled fa fa-send"
                                       data-toggle="tooltip" data-original-title="Ver escuela"
                                       href="{{route('escuela.show', $escuela)}}"> Seleccionar</a>
                                    /
                                    <div class="btn-group">
                                        <a class="add-tooltip btn btn-primary btn-xs "
                                           data-toggle="tooltip" data-original-title="Modificar" disabled
                                           href="{{route('escuela.edit', $escuela)}}"><i class="fa fa-edit icon-2x"></i></a>
                                        @if(user()->administrador())
                                            <a class="add-tooltip btn btn-danger btn-xs btn-icon fa fa-remove"
                                               data-toggle="tooltip" data-original-title="Desactivar"
                                               href="{{route('escuela.edit', $escuela)}}"></a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection