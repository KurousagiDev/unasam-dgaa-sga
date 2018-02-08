@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Requerimientos de prematrícula - ' . $escuela->nombre)

@section('title')
    <h1 class="page-header text-overflow">Requerimientos de prematrícula - {{ $escuela->nombre}}
        <small>{{$semestre}}</small>
    </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Requerimientos de prematrícula
                        <small>{{$escuela->nombre}}</small>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table id="tabla_cruces" style="font-size: 11px; width: 100%"
                                   class="table table-condensed table-bordered">
                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Código</th>
                                    <th>Currícula</th>
                                    <th>Curso</th>
                                    <th>Ciclo</th>
                                    <th>Tipo</th>
                                    <th>Cred</th>
                                    <th>HT</th>
                                    <th>HP</th>
                                    <th>Departamento Académico</th>
                                    <th>Matriculados con pago</th>
                                    <th>Prematriculados</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($cursos as $key=>$curso)
                                    <tr>
                                        <td>
                                            {{$key+1}}
                                        </td>
                                        <td>{{$curso->codigo_curso}}</td>
                                        <td>{{$curso->curricula}}</td>
                                        <td>
                                            <a href="{{route('escuela.requerimientos.show', [
                                            $escuela->id, $semestre,
                                            'curso' =>$curso->codigo_curso,
                                            'curricula' => $curso->curricula])}}">
                                                {{$curso->nombre_curso}}
                                            </a>
                                        </td>
                                        <td>{{$curso->ciclo}}</td>
                                        <td>{{$curso->tipo_curso}}</td>
                                        <td>{{$curso->creditos}}</td>
                                        <td>{{$curso->ht}}</td>
                                        <td>{{$curso->hp}}</td>
                                        <td>{{$curso->departamento}}</td>
                                        <td>{{$curso->alumnos_con_pago}}</td>
                                        <td>{{$curso->alumnos}}</td>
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
@section('containerclass','aside-bright aside-in')
@section('aside')
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{$escuelas->count()}}</span>Escuelas
    </p>
    <!--Family-->
    <div class="list-group bg-trans">
        @foreach($escuelas->sortBy('nombre') as $escuela)
            <a href="{{route('escuela.requerimientos.index', [$escuela, 'semestre'=>'2018-0'])}}"
               class="list-group-item">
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