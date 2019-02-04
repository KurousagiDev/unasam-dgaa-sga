@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Formato de supervisión de docentes</h1>
    <p class="text-light">Cumplimiento de asistencia a clases</p>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-7">
            <div class="panel panel-bordered-primary" data-match-height="paneles">
                <div class="panel-heading">
                    <h3 class="panel-title">Datos de la supervisión</h3>
                </div>
                <form action="{{route('supervision.asistencia.store')}}" method="POST">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-9">
                                <div class="form-group">
                                    <label for="tema" class="control-label">Tema</label>
                                    <input type="text" class="form-control" id="tema" name="tema" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <div class="form-group">
                                    <label for="delegado" class="control-label">Delegado</label>
                                    <select class="form-control select2" id="delegado" name="alumno_id" required>
                                        <option value="0">Sin delegado</option>
                                        @foreach($alumnos as $alumno)
                                            <option value="{{$alumno->codigo}}">{{$alumno->nombre_completo}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="asistentes" class="control-label">Asistentes</label>
                                    <input type="number" step="1" class="form-control" id="asistentes" name="asistentes"
                                           required value="0">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <div class="form-group">
                                    <label for="observaciones" class="control-label">Observaciones</label>
                                    <textarea class="form-control" id="observaciones" name="observaciones"
                                              cols="30" rows="5"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 text-center">
                                <button data-toggle="button"
                                        class="btn btn-default btn-active-info" type="button" aria-pressed="false">
                                    Docente conforme
                                </button>
                            </div>
                            <div class="col-md-6 text-center">
                                <button data-toggle="button"
                                        class="btn btn-default btn-active-info" type="button" aria-pressed="false">
                                    Delegado conforme
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <input type="hidden" name="carga_lectiva_id" value="{{$clase->id}}">
                                {{csrf_field()}}
                                <button type="submit" class="btn btn-default btn-labeled">
                                    <i class="btn-label pli-save"></i> Guardar supervisión
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-5">
            <div class="panel panel-bordered-primary" data-match-height="paneles">
                <div class="panel-heading">
                    <h3 class="panel-title">{{$clase->escuela->nombre}}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h4>{{$clase->curso->nombre}} <br>
                                <small>{{$clase->curso->codigo}}</small>
                            </h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h5>{{$clase->docente->nombre_completo}}</h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h5>Hora de clase: </h5>
                            <div class="label label-info">
                                {{$clase->hora->hora_inicio}} - {{$clase->hora->hora_fin}}
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h5>Ambiente: </h5>
                            <div class="label label-success">
                                {{$clase->ambiente}}
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h5>Sección: {{$clase->seccion}}, Grupo: {{$clase->grupo}}</h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="label label-danger">
                                {{$clase->tipo_hora=='T'?'Teoría':'Práctica'}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link href="{{asset('css/plugins/select2.css')}}" rel="stylesheet">

    <style>
        .breadcrumb {
            padding: 0;
            margin: 0;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/match-height.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script>
        $(document).ready(function () {
            $(".select2").select2();
        })
    </script>
@endsection
