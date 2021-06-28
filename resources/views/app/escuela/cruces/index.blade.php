@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Matriculas eliminadas - ' . $escuela->nombre)

@section('title')
    <h1 class="page-header text-overflow">Matriculas eliminadas -  {{ $escuela->nombre}} </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-primary panel-bordered-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Matriculas eliminadas
                        <small>{{$escuela->nombre}}</small>
                    </h3>
                </div>
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <table id="tabla_cruces" class="table table-condensed table-bordered">
                            <thead>
                            <tr>
                                <th>N°</th>
                                <th>Código</th>
                                <th>Alumno</th>
                                <th>Curso</th>
                                <th>Nombre del curso</th>
                                <th>Seccion</th>
                                <th>Grupo</th>
                                <th>Usuario <br> que registra</th>
                                <th>Fecha <br> de registro</th>
                                <th>Usuario <br> que elimina</th>
                                <th>Fecha <br> de eliminación</th>
                                <th>Motivo</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($escuela->rendimientos_eliminados()->where('semestre', config('settings.semestre'))->orderBy('Alumno')->get() as $key=>$alumno)
                            <tr>
                                <td>
                                    {{$key+1}}
                                </td>
                                <td>{{$alumno->Alumno}}</td>
                                <td>{{$alumno->datos_alumno->NombreCompleto}}</td>
                                <td>{{$alumno->curso->Curso}}</td>
                                <td>{{$alumno->curso->Nombre}}</td>
                                <td>{{$alumno->Seccion}}</td>
                                <td>{{$alumno->Grupo}}</td>
                                <td>{{$alumno->UsuarioRegistro}}</td>
                                <td>{{$alumno->FechaRegistro}}</td>
                                <td>{{$alumno->usuario}}</td>
                                <td>{{$alumno->fecha_eliminacion}}</td>
                                <td>{{$alumno->razon_eliminacion}}</td>
                                <td>
                                    <a target="_blank" href="{{route('alumno.matricula.create', [$alumno->datos_alumno])}}"
                                       class="btn btn-xs btn-success">Matrícula</a>
                                    <a target="_blank" href="{{route('alumno.reportes', [$alumno->datos_alumno])}}"
                                       class="btn btn-xs btn-mint">Reportes</a>
                                  {{--}}  <a target="_blank" href="{{route('escuela.cruces.show', [$escuela, $alumno->datos_alumno->getId()])}}"
                                       class="btn btn-xs btn-danger">Ver cruces</a>--}}
                                </td>
                            </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('containerclass','aside-bright')
@section('aside')
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{$escuelas->count()}}</span>Escuelas
    </p>
    <!--Family-->
    <div class="list-group bg-trans">
        @foreach($escuelas->sortBy('nombre') as $escuela)
            <a href="{{route('escuela.cruces.index', $escuela)}}" class="list-group-item">
                <div class="media-left pos-rel">
                    <img class="img-circle img-xs" src="{{asset('images/square.png')}}" alt="{{$escuela->nombre}}">
                </div>
                <div class="media-body">
                    <p class="mar-no">{{$escuela->nombre}}</p>
                    <small class="text-muted">{{$escuela->facultad->nombre}}</small>
                </div>
            </a>
        @endforeach
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
@endsection
@section('js')
    <script>
        $(document).ready(function () {
            $("#tabla_cruces").DataTable();
        })
    </script>
@endsection