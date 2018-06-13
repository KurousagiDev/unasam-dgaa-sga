@extends('layout.principal')
@section('content')
    <div class="panel panel-bordered-primary">
        <div class="panel-heading">
            <div class="panel-control">
                <div class="input-group-wrap">
                    <div class="input-group text-right">
                        <span class="input-group-btn">
                            <a target="_blank"
                               href="{{route('asistencia.curso.s01.index', [$curso_programado, 'tipo' => $tipo, 'pdf' => true])}}"
                               class="btn btn-primary" type="button"><i class="fa fa-print"> </i> Imprimir</a>
                        </span>
                    </div>
                </div>
            </div>
            <h3 class="panel-title">Formato de supervisión S01</h3>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table class="table table-bordered table-condensed" style="font-size: 11px">
                    <thead>
                    <tr>
                        <th colspan="1" rowspan="3" class="text-center" width="15%">
                            <img src="/images/unasam-logo-bw.png" style="height: 90px">
                        </th>
                        <th class="text-center" colspan="6">FORMATO DE CONTROL DE AVANCE ACADÉMICO</th>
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
                        <td colspan="6">{{utf8_encode($trabajador->NombreCompleto)}}</td>
                    </tr>
                    <tr>
                        <th>Asignatura</th>
                        <td colspan="4" width="60%">{{utf8_encode($curso->datoscurso->Nombre)}}</td>
                        <th>Créditos</th>
                        <td>{{utf8_encode($curso->datoscurso->NumeroCreditos)}}</td>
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
                    <tr>
                        <th class="bg-gray-dark text-center" rowspan="2">Programación de asignatura</th>
                        <th class="bg-gray-dark text-center" rowspan="2" colspan="2">Horas</th>
                        <th class="bg-gray-dark text-center" rowspan="2" colspan="2">Ambiente académico</th>
                        <th class="bg-gray-dark text-center" colspan="2">Horario</th>
                    </tr>
                    <tr>
                        <th class="bg-gray-dark text-center">Día</th>
                        <th class="bg-gray-dark text-center">Hora</th>
                    </tr>
                    @foreach($cronogramas as $cronograma)
                        <tr>
                            <td>{{$cronograma->carga_type=='App\CursoProgramado'?'Teoría':'Práctica'}}</td>
                            <td colspan="2" width="25%">{{$cronograma->numero_horas}}</td>
                            <td colspan="2" width="25%">{{$cronograma->carga?$cronograma->carga->Ambiente:'E401'}}</td>
                            <td>{{$cronograma->horario_inicio->Dia}}</td>
                            <td>{{\Carbon\Carbon::parse($cronograma->horario_inicio->HoraIni)->format('h:i A')}}</td>
                        </tr>
                    @endforeach
                    </thead>
                </table>
                <table class="table table-bordered table-condensed" style="font-size: 11px">
                    <thead>
                    <tr>
                        <th class="text-center" width="7%">Semana</th>
                        <th class="text-center" width="7%">Sesión</th>
                        <th class="text-center" width="7%">Horas</th>
                        <th class="text-center" width="40%">Tema a desarrollar</th>
                        <th class="text-center">Fecha</th>
                        <th class="text-center">Firma</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($clases as $clase)
                        <tr>
                            <td class="text-center">{{$clase->numero_semana}}</td>
                            <td class="text-center">{{$clase->sesion}}</td>
                            <td class="text-center">{{$clase->horas}}</td>
                            <td>{{$clase->tema}}</td>
                            <td class="text-center" width="10%">{{Carbon::parse($clase->fechaini)->format('d/m/Y')}}{{$clase->estado=='REPROGRAMADO'?' (R)':''}}</td>
                            <td></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection