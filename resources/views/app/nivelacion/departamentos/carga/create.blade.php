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
                                    <th>Docentes que proponen dictar el curso</th>
                                    <th>Sel.</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="curso in cursos">
                                    <td style="white-space: nowrap;">@{{ curso.escuela.abreviatura}}</td>
                                    <td style="white-space: nowrap;">@{{ curso.Curso}}</td>
                                    <td>@{{ curso.Curricula}}</td>
                                    <td width="40%"><b>@{{ curso.Nombre}}</b></td>
                                    <td>@{{ curso.Ciclo}}</td>
                                    <td class="text-right">@{{ curso.HorasTeoria}}</td>
                                    <td class="text-right">@{{ curso.HorasPractica}}</td>
                                    <td style="white-space: nowrap;">
                                        <table class="table mar-no pad-no table-condensed">
                                            <tbody>
                                            <tr v-for="docente in curso.docentes" style="border-color: #000000"
                                                :class="{ 'bg-primary' : (docente.teoria_confirmada || docente.practica_confirmada),
                                                 'bg-danger' : curso.docentes.length > 1 && !(docente.teoria_confirmada || docente.practica_confirmada)}">
                                                <td>@{{docente.nombre}}</td>
                                                <td>
                                                    <button class="btn btn-xs btn-default mar-no"
                                                            :class="{'btn-mint' : docente.teoria_confirmada}"
                                                            @click.prevent="toggleConfirmado(docente, 'teoria_confirmada', curso.docentes)">
                                                        T
                                                    </button>
                                                    <button class="btn btn-xs btn-default mar-no"
                                                            :class="{'btn-danger' : docente.practica_confirmada}"
                                                            @click.prevent="toggleConfirmado(docente, 'practica_confirmada', curso.docentes)">
                                                        P
                                                    </button>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                    <td>
                                    </td>
                                </tr>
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
                                <button @click.prevent="guardarPreCarga()"
                                        :disabled="sumarHorasPractica + sumarHorasTeoria == 0"
                                        class="btn btn-default btn-hover-primary btn-labeled fa fa-save">Guardar
                                    precarga
                                </button>
                                <p>Seleccione el botón <b>Guardar precarga</b> cuando esté conforme con la carga
                                    distribuida.</p>
                                <hr>
                                <a href="."
                                        class="btn btn-default btn-hover-primary btn-labeled fa fa-edit">Ver precarga
                                    académica del departamento
                                </a>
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
                $.niftyNav('collapse');
            },
            methods: {
                toggleConfirmado: function (docente, criterio, docentes) {
                    for (var i in docentes) {
                        if (docentes[i] == docente) {
                            docente[criterio] = !docente[criterio];
                        }
                        else {
                            docentes[i][criterio] = false;
                        }
                    }
                },
                guardarPreCarga: function () {
                    var self = this;
                    swal({
                                title: "Confirmación de precarga",
                                text: "¿Está seguro de que desea guardar la precarga seleccionada para el semestre 2017-1?",
                                type: "warning",
                                showCancelButton: true,
                                closeOnConfirm: false,
                                cancelButtonText: 'Cancelar',
                                confirmButtonText: 'Guardar precarga',
                                showLoaderOnConfirm: true
                            }, function () {
                                self.$http.post('.', {
                                    cursos: self.cursos
                                }).then(function () {
                                    swal({
                                        title: "Completado",
                                        text: "La precarga 2017-1 ha sido guardada. Gracias.",
                                        type: "success"
                                    }, function () {
                                        window.location = ".";
                                    });
                                }).catch(function (response) {
                                    swal('Error', 'Revise los datos seleccionados e intente nuevamente', 'error');
                                });
                            }
                    );
                }

            },
            computed: {}
        });
    </script>
@endsection

