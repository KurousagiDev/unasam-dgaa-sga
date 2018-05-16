@extends('layout.principal')
@section('content')
        <div id="page-content" ng-app="course" ng-controller="CourseCtrl">
            <div ng-show="start">
                <div class="row" data-ng-init="cursos('{{$user}}')">
                    <div class="col-md-6">
                        <div class="panel media middle" ng-repeat='c in cursos'>
                            <div class="media-body pad-all">
                                <p class="text-1x mar-no text-semibold" style="color: #000000;">@{{c.Nombre}}</p>
                                <p class="text-1x mar-no"><b>@{{c.Escuela}}</b></p>
                                <p class="text-1x mar-no"><b>SECCION: @{{c.Seccion}}</b></p>
                                <p class="text-1x mar-no" ng-if="c.CursoProgramado!=''"><b>Teoría</b></p>
                                <p class="text-1x mar-no" ng-if="!c.CursoProgramado"><b>Práctica</b></p>
                            </div>
                            <div class="media-left bg-default pad-all">
                                <button class="btn btn-lg btn-default btn-hover-warning" ng-click="lista_clases('{{$user}}',c.CursoProgramado?'T':'P',c.CursoProgramado?c.CursoProgramado:c.CursoProgramadoGrupo)">Ver Asistencias</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div ng-show="list">
                <div class="row">
                    <div class="col-md-8">
                        <div class="panel">
                            <div class="panel-heading">
                                <h3 class="panel-title">Lista de Asistencias <button class="btn btn-rounded btn-primary" ng-click="cambiar()">Cursos</button></h3>
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                        <tr>
                                            <th class="text-center">N° Semana</th>
                                            <th class="text-center">N° Sesión</th>
                                            <th class="text-center">Tipo Hora</th>
                                            <th class="text-center">Acción</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="c in clases">
                                            <td class="text-center">@{{c.numero_semana}}</td>
                                            <td class="text-center">@{{c.numero_sesion}}</td>
                                            <td class="text-center" ng-if="c.TipoHora=='T'">Teoría</td>
                                            <td class="text-center" ng-if="c.TipoHora=='P'">Práctica</td>
                                            <td class="text-center"><button class="btn btn-primary btn-labeled btn-rounded icon-lg fa fa-file" ng-click="datos_asistencia(c.claseid,c.TipoHora)">Ver</button></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div ng-show="inlist">
                        <div class="col-md-8">
                            <div class="panel">
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" style="font-size: 10px">
                                            <thead ng-repeat="d in datos">
                                            <tr>
                                                <th colspan="2" rowspan="3">
                                                    <img src="img/formatos02.png" >
                                                </th>
                                                <th class="text-center" colspan="6">FORMATO DE CONTROL DE ASISTENCIA A CLASES</th>
                                            </tr>
                                            <tr>
                                                <th style="text-align: right;" colspan="3">FACULTAD: </th>
                                                <th colspan="3">@{{d.Facultad}}</th>
                                            </tr>
                                            <tr>
                                                <th style="text-align: right;" colspan="3">DEPARTAMENTO ACADÉMICO: </th>
                                                <th colspan="3">@{{d.Depacad}}</th>
                                            </tr>
                                            <tr>
                                                <th style="background: rgba(0,0,0,0.25); color: #ffffff;">SEMESTRE</th>
                                                <td style="background: rgba(0,0,0,0.25); color: #ffffff;">@{{d.Semestre}}</td>
                                                <th></th>
                                                <th>SEMANA LECTIVA N°</th>
                                                <td colspan="2">@{{d.numero_semana}}</td>
                                                <th>SESION DE CLASE N°</th>
                                                <td>@{{d.numero_sesion}}</td>
                                            </tr>
                                            <tr>
                                                <th>FECHA</th>
                                                <td>@{{d.fecha}}</td>
                                                <th>DOCENTE</th>
                                                <td colspan="5">@{{d.Docente}}</td>
                                            </tr>
                                            <tr>
                                                <th>HORA</th>
                                                <td>@{{d.hora}}</td>
                                                <th>ASIGNATURA</th>
                                                <td colspan="5">@{{d.curso}}</td>
                                            </tr>
                                            <tr>
                                                <th>AULA</th>
                                                <td>@{{d.Ambiente}}</td>
                                                <th>ESCUELA</th>
                                                <td colspan="5">@{{d.Escuela}}</td>
                                            </tr>
                                            <tr>
                                                <th>ASISTENTES</th>
                                                <td>@{{asistentes}}</td>
                                                <th>TEMA</th>
                                                <td colspan="5">@{{d.tema}}</td>
                                            </tr>
                                            <tr style="background: rgba(0,0,0,0.25); color: #ffffff;">
                                                <th class="text-center">N°</th>
                                                <th colspan="5" class="text-center">Apellidos y Nombres</th>
                                                <th class="text-center">Código</th>
                                                <th class="text-center">Firma</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="a in alumnos">
                                                <td class="text-center">@{{a.Numero}}</td>
                                                <td colspan="5" class="text-center" style="white-space: nowrap">@{{a.est}}</td>
                                                <td class="text-center">@{{a.cod}}</td>
                                                <td class="text-center" ng-if="a.status=='1'">PRESENTE</td>
                                            </tr>
                                            </tbody>
                                            <tfoot ng-repeat="d in datos">
                                            <tr><td colspan="8"></td></tr>
                                            <tr>
                                                <td rowspan="2">CLASE REGULAR</td>
                                                <td colspan="2" class="text-center">HORA INICIO</td>
                                                <td colspan="3" class="text-center">@{{d.hora}}</td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" class="text-center">HORA CULMINACION</td>
                                                <td colspan="3" class="text-center">@{{d.horafin}}</td>
                                                <td class="text-center">FIRMA DELEGADO</td>
                                                <td class="text-center">FIRMA DOCENTE</td>
                                            </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
@section('js')
    <script src="{{asset('js/asistencia/angular.min.js')}}"></script>
    <script src="{{asset('js/asistencia/controladores/reportescontroller.js')}}"></script>
@endsection