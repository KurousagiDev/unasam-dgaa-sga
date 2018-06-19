@extends('layout.principal')
@section('content')
    <div class="panel panel-bordered-primary">
        <div class="panel-heading">
            <h3 class="panel-title">Reprogramación de clases no dictadas</h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-6">
                    <p><b>Escuela: </b>{{$curso->escuela->nombre}}</p>
                </div>
                <div class="col-md-6">
                    <p><b>Facultad: </b>{{$curso->escuela->facultad->nombre}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p><b>Departamento académico: </b>{{$curso->datoscurso->departamento->nombre}}</p>
                </div>
                <div class="col-md-6">
                    <p><b>Semestre: </b>{{$curso->Semestre}}</p>
                </div>
            </div>
            <div class="row">

                <div class="col-md-4">
                    <p><b>Docente: </b>{{utf8_encode($trabajador->NombreCompleto)}}</p>
                </div>
                <div class="col-md-4">
                    <p><b>Asignatura: </b>{{utf8_encode($curso->datoscurso->Nombre)}}</p>
                </div>
                <div class="col-md-4">
                    <p><b>Créditos: </b>{{utf8_encode($curso->datoscurso->NumeroCreditos)}}</p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-12">
                    <h3>Lista de clases programadas</h3>
                </div>
            </div>
            <div class="row table-responsive">
                <div class="col-md-8">
                    <table class="table table-bordered table-condensed" style="font-size: 11px">
                        <thead>
                        <tr>
                            <th class="text-center" width="15%">Semana</th>
                            @foreach($clases->first() as $numero_sesion=>$clase)
                                <th class="text-center">Sesión {{$clase->sesion}}</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($clases as $numero_semana=>$semanas)
                            <tr>
                                <td class="text-center">
                                    {{$numero_semana}}
                                </td>
                                @foreach($semanas as $clase)
                                    <td class="text-center">
                                        @if($clase->asistencias->count()==0 && $clase->reprogramable)
                                            <a href="{{route('asistencia.curso.reprogramacion.edit', [$curso_programado, $clase->id])}}"
                                               class="btn btn-primary btn-xs" target="_blank">
                                                <i class="psi-pen-2"></i> Reprogramar
                                            </a>
                                        @elseif(!$clase->reprogramable)
                                            No reprogramable
                                        @else
                                            Asistencia registrada
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection