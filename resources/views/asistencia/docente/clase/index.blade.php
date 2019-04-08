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
            <div class="row table-responsive">
                <div class="col-md-8">
                    <table class="table table-bordered table-condensed" style="font-size: 11px">
                        <thead>
                        <tr>
                            <th class="text-center" width="15%">Semana</th>
                            @foreach($clases->first() as $numero_sesion=>$clase)
                                @if($clase->curso_programado->Grupo==null)
                                    <th class="text-center">Sesión {{$clase->sesion}}
                                        | Teoría <a href="#"
                                                    class="add-tooltip fa fa-info-circle fa-lg unselectable"
                                                    data-html="true"
                                                    data-title="<h4>Hora de clase</h4><p style='width:150px'> {{Carbon::parse($clase->fecha_inicio)->format('l')}}
                                                    {{Carbon::parse($clase->fecha_inicio)->format('H:i')}}-{{Carbon::parse($clase->fecha_fin)->format('H:i')}} </p>"
                                                    data-original-title="" title=""></a></th>
                                @else
                                    <th class="text-center">Sesión {{$clase->sesion}}|Practica|Grupo {{$clase->curso_programado->Grupo}}
                                        <a href="#" class="add-tooltip fa fa-info-circle fa-lg unselectable"
                                           data-html="true"
                                           data-title="<h4>Hora de clase</h4><p style='width:150px'> <?php setLocale(LC_TIME, 'es_PE'); Carbon::setLocale('es'); echo Carbon::parse($clase->fecha_inicio)->format('l');?>
                                           {{Carbon::parse($clase->fecha_inicio)->format('H:i')}}-{{Carbon::parse($clase->fecha_fin)->format('H:i')}} </p>"
                                           data-original-title="" title=""></a></th>

                                @endif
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
                                        @if($clase->estado=='pendiente')
                                            @if($clase->reprogramacion)
                                                <a href="{{route('asistencia.curso.reprogramacion.mostrarReprogramacion', [$curso_programado, $clase->id])}}"
                                                   class="btn {{$clase->reprogramacion->estado=='PENDIENTE'?'btn-info':($clase->reprogramacion->estado=='REPROGRAMADO'?'btn-success':'btn-danger')}} btn-xs" target="_blank">
                                                    <i class="{{$clase->reprogramacion->estado=='PENDIENTE'?'fa fa-spinner':($clase->reprogramacion->estado=='REPROGRAMADO'?'fa fa-check-square':'fa fa-times-rectangle')}}"></i> {{$clase->reprogramacion->estado}}
                                                </a>
                                                @else
                                                <a href="{{route('asistencia.curso.reprogramacion.edit', [$curso_programado, $clase->id])}}"
                                                   class="btn btn-primary btn-xs" target="_blank">
                                                    <i class="psi-pen-2"></i> Reprogramar
                                                </a>
                                                @endif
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