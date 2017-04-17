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
                            <table class="table table-hover table-condensed" id="table_teoria"
                                   style="width: 100%; font-size: 11px">
                                <thead>
                                <tr class="bg-gray-dark">
                                    <th @click.prevent="criterio_orden = 'escuela.abreviatura'">Escuela</th>
                                    <th @click.prevent="criterio_orden = 'Curso'">Código</th>
                                    <th>Curr.</th>
                                    <th @click.prevent="criterio_orden = 'Nombre'">Curso</th>
                                    <th>Ciclo</th>
                                    <th>H.T.</th>
                                    <th>H.P.</th>
                                    <th>Docentes que proponen dictar el curso</th>
                                    <th>Sel.</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-if="(curso.docentes.length > 0 && cursos_con_carga) || !cursos_con_carga"
                                    v-for="curso in cursos | filterBy escuela in 'escuela.abreviatura' | orderBy criterio_orden">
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
                                                        @{{ !docente.teoria_confirmada?'T':docente.seccion}}
                                                    </button>
                                                    <button class="btn btn-xs btn-default mar-no"
                                                            :class="{'btn-danger' : docente.practica_confirmada}"
                                                            @click.prevent="toggleConfirmado(docente, 'practica_confirmada', curso.docentes)">
                                                        @{{ !docente.practica_confirmada?'P':docente.grupo}}
                                                    </button>
                                                    {{--}} <button class="btn btn-xs btn-default btn-hover-info btn-icon fa fa-plus mar-no"
                                                             @click.prevent="agregarGrupo(docente, curso.docentes)">
                                                     </button>--}}
                                                </td>
                                                <td>
                                                    <input v-if="docente.teoria_confirmada" type="number"
                                                           class="mar-no pad-no"
                                                           v-model="docente.seccion" style="width: 20px; color: #000">
                                                </td>
                                                <td>
                                                    <input v-if="docente.practica_confirmada" type="text"
                                                           class="mar-no pad-no"
                                                           v-model="docente.grupo" placeholder=""
                                                           style="width: 20px; color: #000">
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                    <td>
                                        <button class="btn btn-xs btn-default btn-hover-primary btn-icon fa fa-plus mar-no"
                                                @click.prevent="agregarSeccion(curso.docentes, curso)">
                                        </button>
                                        <button class="btn btn-xs btn-default btn-hover-primary btn-icon fa fa-plus mar-no"
                                                @click.prevent="eliminarSeccion(curso.docentes, curso)">
                                        </button>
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

            <p style="display: block;">Por favor seleccione un docente:</p>
            <fieldset>
                <select v-model="docente" class="form-control" style="width: 100%; z-index: 1021"
                        v-selectjson="docente">
                    <option :value="docente|json" v-for="docente in docentes">@{{ docente.NombreCompleto }}</option>
                </select>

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
    </div>

@endsection
@section('css')
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            /* display: none; <- Crashes Chrome on hover */
            -webkit-appearance: none;
            margin: 0; /* <-- Apparently some margin are still there even though it's hidden */
        }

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
                agregandoNuevo: false,
                docente: {},
                escuela: '',
                curso: {},
                cursos_con_carga: false,
                criterio_orden: 'Nombre'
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
                                        //   window.location = ".";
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
                agregarSeccion: function (docentes, curso) {
                    this.docentes_agregar = docentes;
                    this.curso = curso;
                    this.agregandoNuevo = true;
                },
                eliminarSeccion: function (docentes, curso) {

                },
                guardarDocente: function () {
                    this.docentes_agregar.push({
                        agregado: true,
                        trabajador_id: this.docente.Trabajador,
                        nombre: this.docente.NombreCompleto,
                        escuela_id: this.curso.escuela.id,
                        curricula: this.curso.Curricula,
                        curso: this.curso.Curso,
                        seccion: 0,
                        grupo: 0,
                        teoria_confirmada: false,
                        practica_confirmada: false
                    });
                    this.agregandoNuevo = false;
                }
            },
            computed: {}
        });
    </script>
@endsection

