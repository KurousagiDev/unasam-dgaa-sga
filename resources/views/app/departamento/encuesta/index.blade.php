@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Resultados de las encuestas
        <small>Semestre: {{$semestre}}</small>
    </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="panel">
                <div class="panel-body">
                    Las encuestas están siendo procesadas en estos momentos....
                    <div class="progress progress-xl progress-striped active">
                        <div style="width: 65%"
                             class="progress-bar progress-bar-success active">
                            65%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if(user()->administrador())
        <div class="row">

            <div class="col-md-4 col-xs-12">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Tipo de reporte</h3>
                    </div>
                    <div class="panel-body">
                        <form>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="escuela" class="control-label">Escuela</label>
                                    <select class="form-control" id="escuela" name="escuela">
                                        @foreach($escuelas as $escuela)
                                            <option value="{{$escuela->escuela_id}}">{{$escuela->nombre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary pull-right">
                                    Buscar
                                </button>
                            </div>
                        </form>
                        <hr>
                        <form>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="departamento" class="control-label">Departamento</label>
                                    <select class="form-control" id="departamento" name="departamento">
                                        @foreach($departamentos as $departamento)
                                            <option value="{{$departamento->id}}">{{$departamento->nombre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary pull-right">
                                    Buscar
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
            @if($docentes->count() > 0)
                <div class="col-md-8 col-xs-12">
                    <div class="panel">
                        <div class="panel-body">
                            <table class="table table-compact">
                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Código</th>
                                    <th class="nowrap">Apellidos y nombres</th>
                                    <th>Pun</th>
                                    <th>Enc</th>
                                    <th>Prom</th>
                                    <th>Calificación</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($docentes as $key=>$docente)
                                    <tr>
                                        <td>{{$key+1}}</td>
                                        <td>{{$docente->docente}}</td>
                                        <td>{{utf8_encode($docente->nombredocente)}}</td>
                                        <td>{{$docente->puntaje}}</td>
                                        <td>{{$docente->alumnos}}</td>
                                        <td>{{number_format(round($docente->puntaje / $docente->alumnos, 2),2)}}</td>
                                        <td>
                                            <span class="label label-{{$docente->label}}">
                                                {{$docente->calificacion}}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        .breadcrumb {
            padding: 0;
            margin: 0;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/echarts/dist/echarts-all-english-v2.js')}}"></script>
    <script>
        $('#encuesta_academica_index').attr('class', 'active');
    </script>
@endsection
