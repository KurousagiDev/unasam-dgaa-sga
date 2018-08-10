@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Resultados de las encuestas
        <small>Semestre: {{$semestre}}</small>
    </h1>
@endsection
@section('pagetitle','Resultados de las encuestas - ' . $semestre . ' - ' . $departamento->nombre)
{{--Contenido--}}
@section('content')
    {{--}}<div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="panel">
                <div class="panel-body">
                    Porcentaje de encuestas realizadas:
                    <div class="progress progress-xl progress-striped active">
                        <div style="width: 58%"
                             class="progress-bar progress-bar-info active">
                            58%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>--}}
    <div class="row">

        <div class="col-md-3 col-xs-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Tipo de reporte</h3>
                </div>
                <div class="panel-body">
                    <form>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="semestre" class="control-label">Semestre</label>
                                <select class="form-control" id="semestre" name="semestre">
                                    @foreach($semestres as $sem)
                                        <option value="{{$sem->Semestre}}" {{$sem->Semestre == $semestre?'selected':''}}>{{$sem->Semestre}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <hr>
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
            <div class="col-md-9 col-xs-12">
                <div class="panel">
                    <div class="panel-body">
                        <table class="table table-compact table-bordered" id="tabla_encuesta" style="font-size: 11px">
                            <thead>
                            <tr>
                                <th rowspan="2">N°</th>
                                <th rowspan="2">Código</th>
                                <th class="nowrap" rowspan="2">Apellidos y nombres</th>
                                @foreach($criterios as $key=>$criterio)
                                    <th class="text-center" colspan="3">Encuesta {{$key+1}}</th>
                                @endforeach
                                <th rowspan="2">Prom</th>
                                <th rowspan="2">Calificación</th>
                            </tr>
                            <tr>
                                @foreach($criterios as $criterio)
                                    <th>Enc</th>
                                    <th>Pun</th>
                                    <th>Val</th>
                                @endforeach
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($docentes as $key=>$docente)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>{{$docente['datos']['codigo']}}</td>
                                    <td>
                                        @if(!user()->esConsultas())
                                            <a href="/trabajador/{{$docente['datos']['codigo']}}/encuesta/{{$semestre}}">
                                                {{$docente['datos']['nombre']}}
                                            </a>
                                        @else
                                            {{$docente['datos']['nombre']}}
                                        @endif
                                    </td>
                                    @foreach($criterios as $criterio)
                                        <td>{{$docente[$criterio]['alumnos']}}</td>
                                        <td>{{$docente[$criterio]['suma']}}</td>
                                        <td>{{number_format(round($docente[$criterio]['promedio'],2),2)}}</td>
                                    @endforeach
                                    <td>{{number_format(round($docente['datos']['promedio'],2),2)}}</td>
                                    <td>
                                         <span class="label label-{{$docente['datos']['label']}}">
                                               {{$docente['datos']['calificacion']}}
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
        @if($docentes->count() > 0)
                    $(document).ready(function () {
            $("#tabla_encuesta").DataTable();
        });

        @endif
    </script>
@endsection
