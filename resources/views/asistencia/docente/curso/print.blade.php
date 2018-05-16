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
                                <button class="btn btn-lg btn-default btn-hover-warning" ng-click="lista_clases('{{$user}}',c.CursoProgramado?'T':'P',c.CursoProgramado?c.CursoProgramado:c.CursoProgramadoGrupo)">Consolidado</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div ng-show="list">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                <h3 class="panel-title">Consolidado de Asistencias <button class="btn btn-rounded btn-primary" ng-click="cambiar()">Cursos</button></h3>
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" style="font-size: 10px">
                                        <thead ng-repeat="d in datos">
                                        <tr>
                                            <th colspan="2" rowspan="3">
                                                <img src="img/formatos03.png" >
                                            </th>
                                            <th class="text-center" colspan="29">FORMATO CONSOLIDADO DE CONTROL DE ASISTENCIA A CLASES</th>
                                        </tr>
                                        <tr>
                                            <th style="text-align: right;" colspan="14">FACULTAD: </th>
                                            <th colspan="15">@{{d.Facultad}}</th>
                                        </tr>
                                        <tr>
                                            <th style="text-align: right;" colspan="14">DEPARTAMENTO ACADÉMICO: </th>
                                            <th colspan="15">@{{d.Depacad}}</th>
                                        </tr>
                                        <tr>
                                            <th class="bg-gray-dark" colspan="2">SEMESTRE @{{d.Semestre}}</th>
                                            <th colspan="29"></th>
                                        </tr>
                                        <tr>
                                            <th colspan="2">DOCENTE:</th>
                                            <td>@{{d.Docente}}</td>
                                            <th rowspan="2"></th>
                                            <th colspan="4">ASIGNATURA</th>
                                            <td colspan="9">@{{d.curso}}</td>
                                            <th colspan="2">ESCUELA</th>
                                            <td colspan="12">@{{d.Escuela}}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-gray-dark" colspan="2">DPTO. ACADEMICO</th>
                                            <td>@{{d.Depacad}}</td>
                                            <th colspan="4">CREDITOS</th>
                                            <td>@{{d.NumeroCreditos}}</td>
                                            <th colspan="3">TEORIA</th>
                                            <td><i ng-if="tipohora=='T'" class="fa fa-check"></i></td>
                                            <th colspan="3">PRACTICA</th>
                                            <td><i ng-if="tipohora=='P'" class="fa fa-check"></i></td>
                                            <th colspan="4">MATRICULADOS</th>
                                            <td>@{{matriculados}}</td>
                                            <th colspan="8">SESIONES PROGRAMADAS</th>
                                            <td>@{{cantsesion-2}}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-center" rowspan="2">N°</th>
                                            <th class="text-center" rowspan="2">Código</th>
                                            <th class="text-center" rowspan="2">Apellidos y Nombres</th>
                                            <?php for ($n=1; $n <= 16; $n++){ ?>
                                            <td class="text-center" colspan="@{{sesiones}}"><?php echo $n; ?></td>
                                            <?php } ?>
                                            <td class="text-center" colspan="2">17</td>
                                            <td class="text-center" colspan="4">TOTAL</td>
                                        </tr>
                                        <tr>
                                            <th ng-repeat="i in counter(cantsesion) track by $index">@{{$index+1}}</th>
                                            <th>P</th>
                                            <th>%</th>
                                            <th>A</th>
                                            <th>%</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="a in alumnos">
                                            <td class="text-center">@{{a.Numero}}</td>
                                            <td class="text-left">@{{a.cod}}</td>
                                            <td class="text-left" style="white-space: nowrap">@{{a.est}}</td>
                                            <td ng-repeat="as in counter(cantsesion) track by $index">
                                                <label ng-if="asistencia[$index].estado=='1'">P</label><label ng-if="asistencia[$index].estado=='0'">A</label>
                                                @{{ asistencia[$index]}} - @{{ asistencia[$index].alumno }}
                                            </td>
                                            <td ng-repeat="st in subtotales" ng-if="st.alumno==a.cod"><label>@{{st.P}}</label></td>
                                            <td ng-repeat="st in subtotales" ng-if="st.alumno==a.cod"><label>@{{st.P/(cantsesion-2)*100}}</label></td>
                                            <td ng-repeat="st in subtotales" ng-if="st.alumno==a.cod"><label>@{{st.A}}</label></td>
                                            <td ng-repeat="st in subtotales" ng-if="st.alumno==a.cod"><label>@{{st.A/(cantsesion-2)*100}}</label></td>
                                        </tr>
                                        </tbody>
                                        <tfoot>
                                        <tr>
                                            <td rowspan="4" colspan="2"></td>
                                        </tr>
                                        <tr>
                                            <td>ESTUDIANTES PRESENTES = P</td>
                                            <td ng-repeat="t in totales" ng-if="t.estado=='1'">@{{t.total?t.total:0}}</td>
                                        </tr>
                                        <tr>
                                            <td>ESTUDIANTES AUSENTES = A</td>
                                            <td ng-repeat="t in totales" ng-if="t.estado=='0'">@{{t.total?t.total:0}}</td>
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
@endsection
@section('js')
    <script src="{{asset('js/asistencia/angular.min.js')}}"></script>
    <script src="{{asset('js/asistencia/controladores/consolidadocontroller.js')}}"></script>
@endsection