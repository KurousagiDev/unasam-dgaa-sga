@extends('layout.principal')
@section('content')
    <div class="panel panel-bordered-primary">
        <div class="panel-heading">
            <div class="panel-control">
                <div class="input-group-wrap">
                    <div class="input-group text-right">
                        <span class="input-group-btn">
                            <a target="_blank"
                               href="{{route('asistencia.curso.s02.index', [$curso_programado, 'tipo' => $tipo, 'pdf' => true])}}"
                               class="btn btn-primary" type="button"><i class="fa fa-print"> </i> Imprimir</a>
                        </span>
                        <span class="input-group-btn">
                            <a target="_blank"
                               href="{{route('asistencia.curso.s02_all', [$curso_programado, 'tipo' => $tipo])}}"
                               class="btn btn-primary" type="button"><i class="fa fa-print"> </i> Imprimir todo</a>
                        </span>
                    </div>
                </div>
            </div>
            <h3 class="panel-title">Formato de supervisión S02</h3>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table class="table table-bordered table-condensed" style="font-size: 11px">
                    <thead>
                    <tr>
                        <th colspan="1" rowspan="3" class="text-center" width="15%">
                            <img src="/images/ESCUDO_OFICIAL_UNASAM.png" style="height: 90px">
                        </th>
                        <th class="text-center" colspan="6">FORMATO DE CONTROL DE ASISTENCIA A CLASES</th>
                    </tr>
                    <tr>
                        <th style="text-align: right;" colspan="3">FACULTAD:</th>
                        <th colspan="3">{{$curso->escuela->facultad->nombre}}</th>
                    </tr>
                    <tr>
                        <th style="text-align: right;" colspan="3" width="45%">DEPARTAMENTO ACADÉMICO:</th>
                        <th colspan="3">{{$curso->datoscurso->departamento->nombre}}</th>
                    </tr>
                    <tr>
                        <th class="bg-gray-dark">SEMESTRE</th>
                        <td class="bg-gray-dark" width="10%">{{$curso->Semestre}}</td>
                        <td colspan="5"></td>
                    </tr>
                    <tr>
                        <th>Docente</th>
                        <td colspan="6">{{encode($trabajador->NombreCompleto)}}</td>
                    </tr>
                    <tr>
                        <th>Asignatura</th>
                        <td colspan="4" width="60%">{{encode($curso->datoscurso->Nombre)}}</td>
                        <th>Créditos</th>
                        <td>{{encode($curso->datoscurso->NumeroCreditos)}}</td>
                    </tr>
                    <tr>
                        <th>Escuela</th>
                        <td colspan="4" width="60%">{{strtoupper($curso->escuela->nombre)}}</td>
                        <th>Grupo</th>
                        <td>{{$curso->Seccion}} {{$curso->Grupo}}</td>
                    </tr>
                    <tr>
                        <th>Facultad</th>
                        <td colspan="4" width="60%">{{$curso->escuela->facultad->nombre}}</td>
                        <th width="15%">Matriculados</th>
                        <td width="15%">{{$curso->Matriculado}}</td>
                    </tr>
                    </thead>
                </table>
                <div class="row">
                    <div class="col-md-12">
                        <h4>Programación de clases</h4>
                    </div>
                </div>
                @if($clases->count() > 0)
                <div class="row">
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
                                            @if($clase->inasistencias->count()>0 || $clase->validado || $clase->estado=='COMPLETADO')
                                                <a href="{{route('asistencia.curso.s02.show', [$curso_programado, $clase->id])}}"
                                                   class="btn btn-primary btn-xs" target="_blank">
                                                    <i class="psi-address-book-2"></i> Ver reporte
                                                </a>
                                            @else
                                                No registrado
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @else
                <div class="alert alert-danger">
                    Las clases no fueron programadas, es posible que esta carga se haya asignado fuera de fecha.
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Modal title</h4>
                </div>
                <div class="modal-body">
                    <p>One fine body&hellip;</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

@endsection
@section('js')
    <script>
    $('#myModal').on('shown.bs.modal', function () {
    $('#myInput').focus()
    })
    </script>
    @endsection