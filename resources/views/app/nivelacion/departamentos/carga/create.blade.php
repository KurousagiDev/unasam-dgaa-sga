@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Propuesta de precarga docente
        <small>Para el semestre 2017-1</small>
    </h1>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-9">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Listado de cursos en su departamento académico</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <input type="hidden" value="{{$cursos}}" id="cursos">
                            <table class="table table-hover table-condensed" id="table_teoria"
                                   style="width: 100%; font-size: 11px">
                                <thead>
                                <tr class="bg-gray-dark">
                                    <th>Escuela</th>
                                    <th>Código</th>
                                    <th>Curr.</th>
                                    <th>Curso</th>
                                    <th>Ciclo</th>
                                    <th>H.T.</th>
                                    <th>H.P.</th>
                                    <th>Docentes que proponen</th>
                                    <th>Sel.</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($cursos as $curso)
                                    <tr>
                                        <td style="white-space: nowrap;">{{$curso->escuela->nombre}}</td>
                                        <td style="white-space: nowrap;">{{$curso->Curso}}</td>
                                        <td>{{$curso->Curricula}}</td>
                                        <td style="white-space: nowrap;"><b>{{utf8_encode($curso->Nombre)}}</b></td>
                                        <td>{{$curso->Ciclo}}</td>
                                        <td class="text-right">{{$curso->HorasTeoria}}</td>
                                        <td class="text-right">{{$curso->HorasPractica}}</td>
                                        <td @if($curso->docentes->count() > 1) class="bg-danger" @endif>
                                            <ul class="list-group mar-no">
                                                @foreach($curso->docentes as $docente)
                                                    <li class="list-group-item {{$curso->docentes->count() > 1?'list-group-item-danger':'list-group-item-mint'}}">
                                                        {{$docente->trabajador->NombreCompleto}}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td>
                                            @if($curso->docentes->count() > 1)
                                                <button class="btn btn-xs btn-mint btn-icon fa fa-check">
                                                </button>
                                                <button class="btn btn-xs btn-danger btn-icon fa fa-remove">
                                                </button>
                                            @endif
                                        </td>
                                    </tr>

                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Validación</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <p><b>Horas totales: @{{ sumarHorasPractica + sumarHorasTeoria }}</b></p>
                                <button @click.prevent="guardarPreCarga()"
                                        :disabled="sumarHorasPractica + sumarHorasTeoria == 0"
                                        class="btn btn-default btn-hover-primary btn-labeled fa fa-save">Proponer
                                    precarga
                                </button>
                                <p>Seleccione el botón <b>Proponer precarga</b> cuando esté conforme con su carga
                                    seleccionada.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Instrucciones de llenado</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row" style="font-size: 12px">
                            <p>
                                Para realizar su propuesta de carga académica, ubique el curso que desea proponer como
                                su carga y seleccione si desea dictar las horas de teoría, práctica o ambas
                                haciendo click sobre los botones T (Teoría) o P (Práctica).
                            </p>

                            <p><b>
                                    Cuando los botones T o P estén marcados de color,
                                    significa que usted propone dictar las horas seleccionadas de ese curso.
                                </b></p>

                            <p>Seleccione la opción "Proponer precarga" cuando este satisfecho con sus elecciones.</p>
                            <hr>
                            {{Carbon::setLocale('es')}}
                            <h4>
                                El ingreso de propuestas de precarga cerrará el día 12 de febrero, 12:00:00
                                <b>
                                    ({{Carbon::parse('2017-02-12 12:00:00')->diffForHumans()}})
                                </b>
                            </h4>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: []
            },
            ready: function () {
                var cursos = $("#cursos");
                this.cursos = JSON.parse(cursos.val());
                cursos.remove();
            },
            methods: {
                toggleTipoHora: function (curso, criterio, horas) {
                    if ((parseInt(curso[horas]) + this.sumarHorasTeoria + this.sumarHorasPractica > 20) && !curso[criterio]) {
                        this.notify('danger', 'Error', 'Horas completadas, no puede seleccionar más cursos');
                        return;
                    }

                    curso[criterio] = !curso[criterio];
                },
                guardarPreCarga: function () {
                    var self = this;
                    swal({
                                title: "Propuesta de precarga",
                                text: "¿Está seguro de que desea proponer la carga seleccionada para el semestre 2017-1?",
                                type: "warning",
                                showCancelButton: true,
                                closeOnConfirm: false,
                                cancelButtonText: 'Cancelar',
                                confirmButtonText: 'Proponer precarga',
                                showLoaderOnConfirm: true
                            }, function () {
                                self.$http.post('.', {
                                    cursos: self.cursos
                                }).then(function () {
                                    swal({
                                        title: "Completado",
                                        text: "Su propuesta de precarga 2017-1 ha sido guardada. Gracias.",
                                        type: "success"
                                    }, function () {
                                        window.location = "./2017-1";
                                    });
                                }).catch(function (response) {
                                    swal('Error', 'Revise los datos seleccionados e intente nuevamente', 'error');
                                });
                            }
                    );
                }
            },
            computed: {
                sumarHorasTeoria: function () {
                    return _.sumBy(this.cursos, function (curso) {
                        if (curso.teoria_activo) {
                            return parseInt(curso.horas_teoria);
                        }
                        return 0;
                    });
                },
                sumarHorasPractica: function () {
                    return _.sumBy(this.cursos, function (curso) {
                        if (curso.practica_activo) {
                            return parseInt(curso.horas_practica);
                        }
                        return 0;
                    });
                },
                horasCompletadas: function () {
                    return this.sumarHorasPractica + this.sumarHorasTeoria >= 20;
                }
            }
        });
    </script>
@endsection

