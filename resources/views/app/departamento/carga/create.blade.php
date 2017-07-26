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
                <div class="panel-body" id="panel_carga" data-target="#panel_carga">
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
                                                   @click.prevent="modificarSeccion(seccion)">(@{{ seccion.Seccion }})
                                                    - @{{ seccion.nombre_docente }} </a>
                                            </td>
                                            <td>(@{{ grupo.Grupo }}) - @{{ grupo.Nombredocente }}</td>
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
        <div class="modal fade" tabindex="-1" id="agregar_seccion_modal" role="dialog">
            <div class="modal-dialog" role="document"id="modal_agregar_seccion" data-target="#modal_agregar_seccion">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title">Agregar una seccion</h4>
                    </div>
                    <div class="modal-body" >
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="seccion_docente_acta">Docente que firma el acta: </label>
                                    <select v-model="seccion.Trabajador" class="form-control"
                                            style="width: 100%; z-index: 1021"
                                            v-select="seccion.Trabajador" id="seccion_docente_acta">
                                        <option value="">-- Sin Asignación--</option>
                                        <option :value="docente.Trabajador"
                                                v-for="docente in docentes">@{{ docente.NombreCompleto }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="seccion_docente">Docente que dicta la teoría: </label>
                                    <select v-model="seccion.TrabajadorTeoria" class="form-control"
                                            style="width: 100%; z-index: 1021"
                                            v-select="seccion.TrabajadorTeoria" id="seccion_docente">
                                        <option value="">-- Sin Asignación--</option>
                                        <option :value="docente.Trabajador"
                                                v-for="docente in docentes">@{{ docente.NombreCompleto }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="capacidad" class="control-label">Capacidad</label>
                                    <input type="text" class="form-control" id="capacidad" name="capacidad"
                                           v-model="seccion.Capacidad"
                                           placeholder="Capacidad">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="seccion">Sección: </label>
                                    <select v-model="seccion.Seccion" class="form-control"
                                            id="seccion">
                                        <option :value="sec" v-for="sec in secciones">@{{ sec }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-hover-danger" data-dismiss="modal">Cancelar
                        </button>
                        <button type="button" class="btn btn-primary btn-labeled fa fa-save"
                                v-on:click="guardarSeccion()">Guardar sección
                        </button>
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
                agregandoGrupoNuevo: false,
                docente: {},
                docente_actas: {},
                escuela: '',
                curso: {},
                cursos_con_carga: false,
                capacidad: 40,
                modalSeccion: false,
                secciones: [1, 2, 3, 4, 5, 6, 7, 8, 9],
                seccion: {
                    Trabajador: '',
                    TrabajadorTeoria: '',
                    Seccion: 1,
                    Capacidad: 40
                }
            },
            ready: function () {
                $.niftyNav('collapse');
                $("#panel_carga").niftyOverlay();
                $("#modal_agregar_seccion").niftyOverlay()
                this.fetchData();
            },
            methods: {
                fetchData: function () {
                    $("#panel_carga").niftyOverlay('show');
                    this.$http.get('/api/departamento/{{$departamento->id}}/carga/create', {
                        semestre: '{{$semestre}}'
                    }).then(function (response) {
                        this.cursos = response.data.cursos;
                        this.docentes = response.data.docentes;
                        $("#panel_carga").niftyOverlay('hide');
                    }).catch(function (response) {
                        swal('Error', response.data.msg, 'error');
                        $("#panel_carga").niftyOverlay('hide');
                    });
                },
                agregarSeccion: function (secciones_agregar, curso) {
                    $("#agregar_seccion_modal").modal('show');
                    var secciones = [1, 2, 3, 4, 5, 6, 7, 8, 9];
                    var diferencia = _.map(curso.secciones, function (curso) {
                        return parseInt(curso.Seccion);
                    });
                    this.secciones = _.difference(secciones, diferencia);
                    this.seccion.Seccion = this.secciones[0];
                    this.seccion.Capacidad = 40;
                    this.docentes_agregar = secciones_agregar;
                    this.curso = curso;
                },
                modificarSeccion: function (seccion) {
                    this.$http.get('/api/departamento/{{$departamento->id}}/carga/' + seccion.CursoProgramado + '/edit', {
                        tipo: 'T'
                    }).then(function (response) {
                        this.seccion = response.data.seccion;
                        this.secciones = response.data.secciones;
                        $("#agregar_seccion_modal").modal('show');
                    });
                },
                guardarSeccion: function () {
                    $("#modal_agregar_seccion").niftyOverlay('show');
                    this.$http.post('/api/departamento/{{$departamento->id}}/carga', {
                        tipo: 'T',
                        seccion: this.seccion,
                        curso: this.curso,
                        semestre: '{{$semestre}}'
                    }).then(function (response) {
                        this.docentes_agregar.push(response.data.seccion);
                        $("#agregar_seccion_modal").modal('hide');
                        $("#modal_agregar_seccion").niftyOverlay('hide');
                    }).catch(function (response) {
                        $("#modal_agregar_seccion").niftyOverlay('hide');
                        swal('Error','No se pudo guardar','error');
                    });
                },
                agregarGrupo: function (grupos, curso) {
                    this.docentes_agregar_grupo = grupos;
                    this.curso = curso;
                    this.agregandoGrupoNuevo = true;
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
                }
            },
            computed: {}
        });
    </script>
@endsection

