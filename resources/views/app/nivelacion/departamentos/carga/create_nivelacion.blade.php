@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Propuesta de precarga docente
        <small>Para el semestre 2017-1</small>
    </h1>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Listado de cursos en su departamento académico</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="escuela" class="control-label text-bold">Escuela</label>
                                <select v-model="escuela" id="escuela" class="form-control">
                                    <option value="" selected>Todas las escuelas</option>
                                    @foreach($escuelas as $escuela)
                                        <option value="{{$escuela->abreviatura}}">{{$escuela->nombre}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="control-label text-bold">Filtro de docentes:</label>

                            <div class="checkbox">
                                <input id="cursos_con_carga" class="magic-checkbox" type="checkbox"
                                       v-model="cursos_con_carga">
                                <label for="cursos_con_carga">Ver solo los cursos que tienen docentes</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h4>{{$departamento->nombre}} <br>
                                <small>Departamento Académico</small>
                            </h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-hover table-condensed table-bordered" id="table_teoria"
                                   style="width: 100%; font-size: 11px">
                                <thead>
                                <tr class="bg-gray-dark">
                                    <th>N°</th>
                                    <th>Escuela</th>
                                    <th>Código</th>
                                    <th>Curr.</th>
                                    <th>Curso</th>
                                    <th>Ciclo</th>
                                    <th>H.T.</th>
                                    <th>H.P.</th>
                                    <th>T</th>
                                    <th>Secciones (T)</th>
                                    <th>Grupos (P)</th>
                                    <th>P</th>
                                </tr>
                                </thead>
                                <tbody>
                                <template {{--}}v-if="(curso.secciones.length > 0 && cursos_con_carga) || !cursos_con_carga"--}}
                                        v-for="(index, curso) in cursos | filterBy escuela in 'escuela.abreviatura'">
                                    <template v-for="(index2, seccion) in curso.secciones"
                                              v-if="curso.secciones.length != 0">
                                        <tr v-for="(index3, grupo) in seccion.grupos">
                                            <td style="white-space: nowrap;" v-if="index2 == 0 && index3 == 0"
                                                :rowspan="obtenerLongitud(curso)">@{{ index + 1}} @{{ index2 }}</td>
                                            <td style="white-space: nowrap;" v-if="index2 == 0 && index3 == 0"
                                                :rowspan="obtenerLongitud(curso)">@{{ curso.escuela.abreviatura}}</td>
                                            <td style="white-space: nowrap;" v-if="index2 == 0 && index3 == 0"
                                                :rowspan="obtenerLongitud(curso)">@{{ curso.Curso}}</td>
                                            <td v-if="index2 == 0 && index3 == 0"
                                                :rowspan="obtenerLongitud(curso)">@{{ curso.Curricula}}</td>
                                            <td width="40%" v-if="index2 == 0 && index3 == 0"
                                                :rowspan="obtenerLongitud(curso)">
                                                <b>@{{ curso.Nombre}}</b></td>
                                            <td v-if="index2 == 0 && index3 == 0"
                                                :rowspan="obtenerLongitud(curso)">@{{ curso.Ciclo}}</td>
                                            <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)"
                                                class="text-right">@{{ curso.HorasTeoria}}</td>
                                            <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)"
                                                class="text-right">@{{ curso.HorasPractica}}</td>
                                            <td v-if="index2 == 0 && index3 == 0" :rowspan="obtenerLongitud(curso)">
                                                <button class="btn btn-xs btn-default btn-hover-primary btn-icon fa fa-plus mar-no"
                                                        @click.prevent="agregarSeccion(curso.secciones, curso)"
                                                        title="Agregar sección">
                                                </button>
                                            </td>
                                            <td v-if="index3 == 0"
                                                :rowspan="seccion.grupos?seccion.grupos.length:1">
                                                <a href="#"
                                                   @click.prevent="selectSeccion(seccion)">@{{ seccion.nombre_docente }} </a>
                                            </td>
                                            <td>@{{ grupo.Nombredocente }}</td>
                                            <td v-if="index3 == 0"
                                                :rowspan="seccion.grupos?seccion.grupos.length:1">
                                                <button class="btn btn-xs btn-default btn-hover-primary btn-icon fa fa-plus mar-no"
                                                        @click.prevent="agregarGrupo(seccion.grupos, curso)"
                                                        title="Agregar grupo">
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-if="curso.secciones.length == 0">
                                        <tr>
                                            <td style="white-space: nowrap;">@{{ index + 1}}</td>
                                            <td style="white-space: nowrap;">@{{ curso.escuela.abreviatura}}</td>
                                            <td style="white-space: nowrap;">@{{ curso.Curso}}</td>
                                            <td>@{{ curso.Curricula}}</td>
                                            <td width="40%">
                                                <b>@{{ curso.Nombre}}</b></td>
                                            <td>@{{ curso.Ciclo}}</td>
                                            <td class="text-right">@{{ curso.HorasTeoria}}</td>
                                            <td class="text-right">@{{ curso.HorasPractica}}</td>
                                            <td>
                                                <button class="btn btn-xs btn-default btn-hover-primary btn-icon fa fa-plus mar-no"
                                                        @click.prevent="agregarSeccion(curso.secciones, curso)"
                                                        title="Agregar sección">
                                                </button>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    </template>
                                </template>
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
                                        class="btn btn-primary btn-labeled fa fa-save">Guardar
                                    precarga
                                </button>
                                <p>Seleccione el botón <b>Guardar precarga</b> cuando esté conforme con la carga
                                    distribuida.</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <h4>Ver precarga académica del departamento</h4>

                            <div class="col-md-12">
                                <a href="." target="_blank"
                                   class="btn btn-default btn-hover-primary btn-labeled fa fa-edit mar-all">Ver precarga
                                </a>
                                <a href=".?pdf=true" target="_blank"
                                   class="btn btn-default btn-hover-success btn-labeled fa fa-print mar-all">Imprimir
                                    precarga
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
                        <div class="row">
                            <a href="/manual/precarga_departamento.pdf" target="_blank"
                               class="btn btn-labeled fa fa-external-link btn-danger">
                                MANUAL DE REGISTRO
                            </a>
                        </div>
                        <hr>
                        <div class="row" style="font-size: 12px">
                            <p>
                                En la tabla en el lado izquierdo, se muestran todos los cursos pertenecientes a su
                                departamento académico.
                                Cada uno de estos cursos tiene una relación de docentes que desean dictarlos.
                            </p>

                            <p>Para seleccionar un docente <b>debe hacer click sobre los botones T(Teoría) o
                                    P(Práctica)</b>,
                                cuando el botón correspondiente esté marcado de color, significa que ese docente dictará
                                la sección o grupo señalado.
                            </p>

                            <p>Seleccione la opción "Guardar precarga" cuando este satisfecho con sus elecciones.</p>
                            <hr>
                            {{Carbon::setLocale('es')}}
                            <h4>
                                El registro de precarga cerrará el día 15 de febrero, 23:59:59
                                <b>
                                    ({{Carbon::parse('2017-02-15 23:59:59')->diffForHumans()}})
                                </b>
                            </h4>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="sweet-overlay" tabindex="-1" style="opacity: 1; display: block; z-index: 1019"
             v-if="agregandoNuevo"></div>
        <div class="sweet-alert" v-if="agregandoNuevo"
             style="display: block; z-index: 1020">
            <h2>Agregar docente</h2>

            <p style="display: block;">Por favor seleccione un docente para firma de actas:</p>
            <fieldset>
                <select v-model="docente_actas" class="form-control" style="width: 100%; z-index: 1021"
                        v-selectjson="docente_actas">
                    <option :value="docente|json" v-for="docente in docentes">@{{ docente.NombreCompleto }}</option>
                </select>

                <div class="sa-input-error"></div>
            </fieldset>
            <p style="display: block;">Por favor seleccione un docente para la seccion de teoría:</p>
            <fieldset>
                <select v-model="docente" class="form-control" style="width: 100%; z-index: 1021"
                        v-selectjson="docente">
                    <option :value="docente|json" v-for="docente in docentes">@{{ docente.NombreCompleto }}</option>
                </select>

                <div class="sa-input-error"></div>
            </fieldset>
            <p style="display: block;">Capacidad:</p>
            <fieldset>
                <div class="form-group">
                    <label for="capacidad" class="control-label">Capacidad</label>
                    <input type="text" class="form-control" id="capacidad" name="capacidad" v-model="capacidad"
                           placeholder="Capacidad">
                </div>
                <div class="sa-input-error"></div>
            </fieldset>
            <div class="sa-button-container">
                <button class="cancel" style="display: inline-block; box-shadow: none;"
                        @click.prevent="agregandoNuevo = false">Cancelar
                </button>
                <div class="sa-confirm-button-container">
                    <button class="confirm"
                            @click.prevent="guardarDocente()"
                            style="display: inline-block; background-color: rgb(140, 212, 245); box-shadow: rgba(140, 212, 245, 0.8) 0px 0px 2px, rgba(0, 0, 0, 0.0470588) 0px 0px 0px 1px inset;">
                        Agregar
                    </button>
                    <div class="la-ball-fall">
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sweet-alert" v-if="agregandoGrupoNuevo"
             style="display: block; z-index: 1020">
            <h2>Agregar docente</h2>

            <p style="display: block;">Por favor seleccione un docente para el grupo:</p>
            <fieldset>
                <select v-model="docente" class="form-control" style="width: 100%; z-index: 1021"
                        v-selectjson="docente">
                    <option :value="docente|json" v-for="docente in docentes">@{{ docente.NombreCompleto }}</option>
                </select>

                <div class="sa-input-error"></div>
            </fieldset>
            <div class="sa-button-container">
                <button class="cancel" style="display: inline-block; box-shadow: none;"
                        @click.prevent="agregandoGrupoNuevo = false">Cancelar
                </button>
                <div class="sa-confirm-button-container">
                    <button class="confirm"
                            @click.prevent="guardarGrupo()"
                            style="display: inline-block; background-color: rgb(140, 212, 245); box-shadow: rgba(140, 212, 245, 0.8) 0px 0px 2px, rgba(0, 0, 0, 0.0470588) 0px 0px 0px 1px inset;">
                        Agregar
                    </button>
                    <div class="la-ball-fall">
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop" v-if="modalSeccion"></div>
        <div class="modal fade in" v-if="modalSeccion" id="demo-default-modal" role="dialog" tabindex="-1"
             aria-labelledby="demo-default-modal" aria-hidden="true" style="display: block; padding-right: 17px;">
            <div class="modal-dialog">
                <div class="modal-content">

                    <!--Modal header-->
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" @click.prevent="modalSeccion = false">
                            <i class="pci-cross pci-circle"></i></button>
                        <h4 class="modal-title">Modificar Sección</h4>
                    </div>

                    <!--Modal body-->
                    <div class="modal-body">
                        <p style="display: block;">Por favor seleccione un docente para firma de actas:</p>
                        <fieldset>
                            <select v-model="seccion.Trabajador" class="form-control" style="width: 100%; z-index: 1021"
                                    v-selectjson="seccion.Trabajador" id="seccion_docente_acta">
                                <option :value="docente|json"
                                        v-for="docente in docentes">@{{ docente.NombreCompleto }}</option>
                            </select>

                            <div class="sa-input-error"></div>
                        </fieldset>
                        <p style="display: block;">Por favor seleccione un docente para la seccion de teoría:</p>
                        <fieldset>
                            <select v-model="seccion.TrabajadorTeoria" class="form-control" style="width: 100%; z-index: 1021"
                                    v-selectjson="seccion.TrabajadorTeoria" id="seccion_docente">
                                <option :value="docente|json"
                                        v-for="docente in docentes">@{{ docente.NombreCompleto }}</option>
                            </select>

                            <div class="sa-input-error"></div>
                        </fieldset>
                        <p style="display: block;">Capacidad:</p>
                        <fieldset>
                            <div class="form-group">
                                <label for="capacidad" class="control-label">Capacidad</label>
                                <input type="text" class="form-control" id="capacidad" name="capacidad"
                                       v-model="seccion.Capacidad"
                                       placeholder="Capacidad">
                            </div>
                            <div class="sa-input-error"></div>
                        </fieldset>
                    </div>

                    <!--Modal footer-->
                    <div class="modal-footer">
                        <button data-dismiss="modal" class="btn btn-default" type="button"
                                @click.prevent="modalSeccion = false">Cerrar
                        </button>
                        <button class="btn btn-primary">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: [],
                docentes: [],
                docentes_agregar: [],
                docentes_agregar_grupo: [],
                agregandoNuevo: false,
                agregandoGrupoNuevo: false,
                docente: {},
                docente_actas: {},
                escuela: '',
                curso: {},
                cursos_con_carga: false,
                capacidad: 40,
                modalSeccion: false,
                seccion: {}
            },
            ready: function () {
                $.niftyNav('collapse');
                swal({
                    title: "Cargando",
                    text: "Por favor espere mientras los datos son cargados...",
                    showConfirmButton: false,
                    showCancelButton: false
                });
                this.fetchData('docentes');
                this.fetchData('cursos', function () {
                    swal.close();
                });

            },
            methods: {
                toggleConfirmado: function (docente, criterio, docentes) {
                    if (criterio == 'teoria_confirmada') {
                        docente[criterio] = !docente[criterio];
                        docente.seccion = _.sumBy(docentes, function (docente) {
                            if (docente.teoria_confirmada) {
                                return 1;
                            }
                            return 0;
                        });
                    }
                    if (criterio == 'practica_confirmada') {
                        docente[criterio] = !docente[criterio];
                        docente.grupo = docente[criterio] ? 1 : 0;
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
                },
                fetchData: function (data, func) {
                    this.$http.get('./create', {
                        ajax: data
                    }).then(function (response) {
                        this[data] = response.data[data];
                        if (func) {
                            func();
                        }
                    }).catch();
                },
                agregarSeccion: function (secciones, curso) {
                    this.docentes_agregar = secciones;
                    this.curso = curso;
                    this.agregandoNuevo = true;
                },
                agregarGrupo: function (grupos, curso) {
                    this.docentes_agregar_grupo = grupos;
                    this.curso = curso;
                    this.agregandoGrupoNuevo = true;
                },
                guardarDocente: function () {
                    this.docentes_agregar.push({
                        agregado: true,
                        Trabajador: this.docente_actas.Trabajador,
                        TrabajadorTeoria: this.docente.Trabajador,
                        Nombredocente: this.docente.NombreCompleto,
                        nombre_docente: this.docente.NombreCompleto,
                        Capacidad: this.capacidad,
                        Escuela: this.curso.escuela.id,
                        Curricula: this.curso.Curricula,
                        Curso: this.curso.Curso,
                        Semestre: '2017-1',
                        tipo: 'N',
                        grupos: [{
                            Trabajador: this.docente.Trabajador,
                            Nombredocente: this.docente.NombreCompleto,
                            Capacidad: this.capacidad,
                            Escuela: this.curso.escuela.id,
                            Curricula: this.curso.Curricula,
                            Curso: this.curso.Curso,
                            Semestre: '2017-1'
                        }]
                    });
                    this.agregandoNuevo = false;
                },
                guardarGrupo: function () {
                    this.docentes_agregar_grupo.push({
                        Trabajador: this.docente.Trabajador,
                        Nombredocente: this.docente.NombreCompleto,
                        Capacidad: this.capacidad,
                        Escuela: this.curso.escuela.id,
                        Curricula: this.curso.Curricula,
                        Curso: this.curso.Curso,
                        Semestre: '2017-1'
                    });
                    this.agregandoGrupoNuevo = false;
                },
                obtenerLongitud: function (curso) {
                    var cont = 0;

                    for (var i in curso.secciones) {
                        var seccion = curso.secciones[i];
                        for (var j in seccion.grupos) {
                            cont++;
                        }
                    }

                    return cont == 0 ? 1 : cont;
                },
                selectSeccion: function (seccion) {
                    this.modalSeccion = true;
                    this.$http.get('/api/cursoprogramado/' + seccion.CursoProgramado).then(function (response) {
                        this.seccion = response.data;
                       // $('#seccion_docente_acta').select2().val(this.seccion.Trabajador).trigger("change");
                    });
                }
            },
            computed: {}
        });
    </script>
@endsection

