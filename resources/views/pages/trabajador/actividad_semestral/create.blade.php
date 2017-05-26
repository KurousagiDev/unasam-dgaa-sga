@extends('layout.principal')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">{{$trabajador->NombreCompleto}} - Declaración de actividad semestral</h1>
@endsection
{{--Content--}}
@section('content')
    <div class="col-md-12" id="app">
        <div class="panel  panel-bordered-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Declaración de actividad semestral del docente -
                    Semestre {{config('settings')->semestre}}</h3>
            </div>
            <div class="panel-body">
                <h4>I. Datos actualizados del docente <a href="../edit"
                                                         class="btn btn-xs btn-mint btn-icon fa fa-edit"></a></h4>

                <div class="row">
                    <table class="table table-condensed table-bordered">
                        <thead>
                        <tr>
                            <th>Apellidos y Nombres Completos</th>
                            <th>Condición</th>
                            <th>Categoria</th>
                            <th>Regimen de dedicación</th>
                            <th>Regimen de dedicación</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>{{utf8_encode($trabajador->NombreCompleto)}}</td>
                            <td>{{utf8_encode($trabajador->condicion->Descripcion)}}</td>
                            <td>{{utf8_encode($trabajador->categoria->Descripcion)}}</td>
                            <td>{{utf8_encode($trabajador->dedicacion->Descripcion)}}</td>
                            <td>{{utf8_encode($trabajador->departamento->nombre)}}</td>
                        </tr>
                        </tbody>
                        <thead>
                        <tr>
                            <th>Dirección actual</th>
                            <th>Teléfono</th>
                            <th>Celular</th>
                            <th>Fecha de nacimiento</th>
                            <th>Fecha de ingreso a la UNASAM</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>{{$trabajador->Direccion}}</td>
                            <td>{{$trabajador->Telefono}}</td>
                            <td>{{$trabajador->Celular}}</td>
                            <td>{{$trabajador->FechaNacimiento}}</td>
                            <td>{{$trabajador->FechaIngreso}}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <hr>
                <h4>II. Distribución horaria semanal</h4>

                <div class="row">
                    <table class="table table-condensed table-bordered">
                        <thead>
                        <tr>
                            <th colspan="9">1. Carga académica <span
                                        class="text-right pull-right">AÑO Y SEMESTRE ACADEMICO: {{config('settings')->semestre}}</span>
                            </th>
                        </tr>
                        <tr>
                            <th colspan="2">Cursos asignados</th>
                            <th>Ciclo</th>
                            <th>Escuela</th>
                            <th>Creditos</th>
                            <th>HT</th>
                            <th>HP</th>
                            <th>Total horas</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($cursos as $key=>$curso)
                            <tr>
                                <td colspan="2">{{$key+1}}. {{utf8_encode($curso->nombre)}}</td>

                                <td>{{$curso->ciclo}}</td>
                                <td>{{utf8_encode($curso->escuelita) }}</td>
                                <td>{{$curso->numerocreditos}}</td>
                                <td>{{$curso->horasteoria}}</td>
                                <td>{{$curso->horaspractica}}</td>
                                <td>{{$curso->horasteoria + $curso->horaspractica}}</td>
                                @if($key==0)
                                    <td rowspan="{{count($cursos)}}" class="text-center text-bold">
                                        TOTAL HORAS SEMANAL
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                        </tbody>
                        <tr>
                            <td colspan="7"></td>
                            <td>{{--$cursos->sum('horasteoria') + $cursos->sum('horaspractica')--}}
                                <input type="number" v-model="actividad.horas.horas_carga" min="0"
                                       class="form-control text-center"
                                       value="{{$cursos->sum('horasteoria') + $cursos->sum('horaspractica')}}">
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="9"></td>
                        </tr>
                        <tbody>
                        <tr>
                            <td colspan="3"><b>2. Preparación de clases y evaluaciones</b><br>
                                60% de la carga académica total
                            </td>
                            <td colspan="5"></td>
                            <td class="text-center">{{--round(($cursos->sum('horasteoria') + $cursos->sum('horaspractica'))*0.6,0)--}}
                                <input type="number" v-model="actividad.horas.horas_preparacion" min="3"
                                       class="form-control text-center"
                                       value="{{round(($cursos->sum('horasteoria') + $cursos->sum('horaspractica'))*0.6,0)}}">
                            </td>

                        </tr>
                        <tr>
                            <td colspan="3"><b>3. Tutoría y consejería estudiantil</b><br>(02 horas/curso)</td>
                            <td colspan="5"></td>
                            <td class="text-center">{{--count($cargas) * 2--}}
                                <input type="number" v-model="actividad.horas.horas_tutoria"
                                       class="form-control text-center"
                                       value="{{count($cargas) * 2}}">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><b>4. Investigación</b><br>(Mínimo 03 horas semanales)</td>
                            <td></td>
                            <td colspan="5">
                                <input type="text" v-model="actividad.investigacion" class="form-control text-center">
                            </td>
                            <td class="text-center mar-no pad-no">
                                <input type="number" class="form-control text-center" value="3"
                                       v-model="actividad.horas.horas_investigacion" required>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3"><b>5. Proyección Social y Extención Universitaria</b><br>(Mínimo 02 horas
                                semanales)
                            </td>
                            <td colspan="5">
                                <input type="text" v-model="actividad.proyeccion" class="form-control text-center">
                            </td>
                            <td class="text-center mar-no pad-no">
                                <input type="number" class="form-control text-center" value="2"
                                       v-model="actividad.horas.horas_proyeccion" min="0" required>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><b>6. Cargos directivos</b><br>Director de la unidad de investigación,
                                Director de la unidad de postgrado,
                                Jefe de laboratorio, Jefe de sección, Secretario de consejo de facultad, Otros cargos
                                similares. Libre y balanceada disponibilidad
                                de horas semanales que compromete a este rubro.
                            </td>
                            <td>
                                <button class="btn btn-xs btn-mint btn-labeled fa fa-edit"
                                        @click.prevent="editItem('#editCargosModal')">Editar
                                </button>
                            </td>
                            <td colspan="5">
                                <p v-for="cargo in actividad.cargos" track-by="$index"> - @{{ cargo }}</p>
                            </td>
                            <td class="text-center mar-no pad-no">
                                <input type="number" class="form-control text-center" value="0"
                                       v-model="actividad.horas.horas_cargos" min="0" required>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><b>7. Autoridades</b><br>Decanos, Directores generales, Directores y Jefes
                                de Oficina, Directores de Escuela, Director de Departamento,
                                Libre y balanceada disponibilidad de horas semanales que compromete a este rubro.
                            </td>
                            <td>
                                <button class="btn btn-xs btn-mint btn-labeled fa fa-edit"
                                        @click.prevent="editItem('#editAutoridadesModal')">Editar
                                </button>
                            </td>
                            <td colspan="5">
                                <p v-for="autoridad in actividad.autoridades" track-by="$index"> - @{{ autoridad }}</p>
                            </td>
                            <td class="text-center mar-no pad-no">
                                <input type="number" class="form-control text-center" value="0"
                                       v-model="actividad.horas.horas_autoridades" min="0" required>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><b>8. Comisiones Permanentes</b><br>(duración mínima un año)<br>(02 horas
                                semanales)
                            </td>
                            <td>
                                <button class="btn btn-xs btn-mint btn-labeled fa fa-edit"
                                        @click.prevent="editItem('#editComiPermaModal')">Editar
                                </button>
                            </td>
                            <td colspan="5">
                                <p track-by="$index" v-for="comision in actividad.comisiones_permanentes">
                                    - @{{ comision }}</p>
                            </td>
                            <td class="text-center mar-no pad-no">
                                <input type="number" class="form-control text-center" value="0"
                                       v-model="actividad.horas.horas_comision_permanente" min="0" required>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><b>9. Comisiones Transitorias</b><br>Jurado de Tesis, Asesor de Tesis, Apoyo
                                Adm, Asesor de prácticas pre profesionales, Organización de eventos, etc.<br>(02 horas
                                semanales)
                            </td>
                            <td>
                                <button class="btn btn-xs btn-mint btn-labeled fa fa-edit"
                                        @click.prevent="editItem('#editComiTransiModal')">Editar
                                </button>
                            </td>
                            <td colspan="5">
                                <p v-for="comision in actividad.comisiones_transitorias" track-by="$index">
                                    - @{{ comision }}</p>
                            </td>
                            <td class="text-center mar-no pad-no">
                                <input type="number" class="form-control text-center" value="0"
                                       v-model="actividad.horas.horas_comision_transitorias" min="0" required>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><b>10. Producción Intelectual</b><br>Formulación y desarrollo de proyectos,
                                Publicaciones, Otros similares.<br>(01 hora semanal)
                            </td>
                            <td>
                                <button class="btn btn-xs btn-mint btn-labeled fa fa-edit"
                                        @click.prevent="editItem('#editProduccionModal')">Editar
                                </button>
                            </td>
                            <td colspan="5">
                                <p v-for="produccion in actividad.producciones" track-by="$index">
                                    - @{{ produccion }}</p>
                            </td>
                            <td class="text-center mar-no pad-no">
                                <input type="number" class="form-control text-center" value="0"
                                       v-model="actividad.horas.horas_produccion" min="0" required>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3"><b>11. Capacitación</b><br>(Mínimo 01 hora semanal)
                            </td>
                            <td colspan="5">
                                <input type="text" v-model="actividad.capacitacion" class="form-control text-center">
                            </td>
                            <td class="text-center mar-no pad-no">
                                <input type="number" class="form-control text-center" value="0"
                                       v-model="actividad.horas.horas_capacitacion" min="0" required>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3"><b>12. Registro de información digital</b><br>(Mínimo 02 horas semanales /
                                materia)
                            </td>
                            <td colspan="5">
                                <input type="text" v-model="actividad.registro" class="form-control text-center">
                            </td>
                            <td class="text-center mar-no pad-no">
                                <input type="number" class="form-control text-center" value="0"
                                       v-model="actividad.horas.horas_registro_digital" min="0" required>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3"><b>13. Elaboración de material digital</b><br>(Mínimo 02 horas semanales /
                                materia)
                            </td>
                            <td colspan="5">
                                <input type="text" v-model="actividad.elaboracion" class="form-control text-center">
                            </td>
                            <td class="text-center mar-no pad-no">
                                <input type="number" class="form-control text-center" value="0"
                                       v-model="actividad.horas.horas_elaboracion_digital" min="0" required>
                            </td>
                        </tr>
                        </tbody>
                        <tr>
                            <th colspan="8" class="text-right">TOTAL DE HORAS SEMANALES (Mínimo 40)</th>
                            <th class="text-center">
                                @{{ total_horas }}
                            </th>
                        </tr>
                    </table>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-3">
                        <button class="pull-right btn btn-labeled btn-primary fa fa-save"
                                @click.prevent="saveActividad()">
                            Guardar
                        </button>
                    </div>
                    <div class="col-md-3">
                        <a :href="'/trabajador/{{$trabajador->Trabajador}}/actividad_semestral/'+ id"
                           class="pull-right btn btn-labeled btn-mint fa fa-print">
                            Imprimir
                        </a>
                    </div>
                </div>
                <hr>
            </div>
        </div>
        <div class="modal fade" id="editCargosModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title">6. Cargos directivos</h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="Cargo" class="control-label">Nombre del cargo: </label>
                                    <input type="text" class="form-control" id="Cargo" name="Cargo"
                                           v-model="actividad.cargo"
                                           placeholder="Cargo" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>&nbsp;</label><br>
                                <button class="btn btn-icon fa fa-plus btn-primary"
                                        @click.prevent="addItem(actividad.cargo, actividad.cargos)"></button>
                            </div>
                        </div>
                        <hr>
                        Lista de cargos:
                        <div class="row">
                            <ul class="list-group">
                                <li class="list-group-item" v-for="cargo in actividad.cargos" track-by="$index">
                                    <span @click.prevent="removeItem(actividad.cargo, actividad.cargos)"
                                          class="badge badge-danger">X</span>
                                    @{{ cargo }}
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-hover-primary" data-dismiss="modal">Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editAutoridadesModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title">7. Autoridades</h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="Cargo" class="control-label">Nombre del cargo de autoridad: </label>
                                    <input type="text" class="form-control" id="Autoridad" name="Autoridad"
                                           v-model="actividad.autoridad"
                                           placeholder="Autoridad" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>&nbsp;</label><br>
                                <button class="btn btn-icon fa fa-plus btn-primary"
                                        @click.prevent="addItem(actividad.autoridad, actividad.autoridades)"></button>
                            </div>
                        </div>
                        <hr>
                        Lista de cargos:
                        <div class="row">
                            <ul class="list-group">
                                <li class="list-group-item" track-by="$index"
                                    v-for="autoridad in actividad.autoridades">
                                    <span @click.prevent="removeItem(actividad.autoridad, actividad.autoridades)"
                                          class="badge badge-danger">X</span>
                                    @{{ autoridad }}
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-hover-primary" data-dismiss="modal">Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editComiPermaModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title">7. Comisiones permantes</h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="Cargo" class="control-label">Nombre de la comisión: </label>
                                    <input type="text" class="form-control" id="Comision" name="Comision"
                                           v-model="actividad.comision_permanente"
                                           placeholder="Comision" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>&nbsp;</label><br>
                                <button class="btn btn-icon fa fa-plus btn-primary"
                                        @click.prevent="addItem(actividad.comision_permanente, actividad.comisiones_permanentes)"></button>
                            </div>
                        </div>
                        <hr>
                        Lista de comisiones permanentes:
                        <div class="row">
                            <ul class="list-group">
                                <li class="list-group-item" track-by="$index"
                                    v-for="comision in actividad.comisiones_permanentes">
                                    <span @click.prevent="removeItem(actividad.comision, actividad.comisiones_permanentes)"
                                          class="badge badge-danger">X</span>
                                    @{{ comision }}
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-hover-primary" data-dismiss="modal">Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editComiTransiModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title">8. Comisiones transitorias</h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="Cargo" class="control-label">Nombre de la comisión: </label>
                                    <input type="text" class="form-control" id="Comision1" name="Comision1"
                                           v-model="actividad.comision_transitoria"
                                           placeholder="Comision" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>&nbsp;</label><br>
                                <button class="btn btn-icon fa fa-plus btn-primary"
                                        @click.prevent="addItem(actividad.comision_transitoria, actividad.comisiones_transitorias)"></button>
                            </div>
                        </div>
                        <hr>
                        Lista de comisiones transitorias:
                        <div class="row">
                            <ul class="list-group">
                                <li class="list-group-item" track-by="$index"
                                    v-for="comision in actividad.comisiones_transitorias">
                                    <span @click.prevent="removeItem(actividad.comision, actividad.comisiones_transitorias)"
                                          class="badge badge-danger">X</span>
                                    @{{ comision }}
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-hover-primary" data-dismiss="modal">Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editProduccionModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title">9. Producción Intelectual</h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="Cargo" class="control-label">Nombre de la producción
                                        intelectual: </label>
                                    <input type="text" class="form-control" id="Produccion" name="Produccion"
                                           v-model="actividad.produccion"
                                           placeholder="Produccion" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>&nbsp;</label><br>
                                <button class="btn btn-icon fa fa-plus btn-primary"
                                        @click.prevent="addItem(actividad.produccion, actividad.producciones)"></button>
                            </div>
                        </div>
                        <hr>
                        Lista de producciones:
                        <div class="row">
                            <ul class="list-group">
                                <li class="list-group-item" track-by="$index"
                                    v-for="produccion in actividad.producciones">
                                    <span @click.prevent="removeItem(actividad.produccion, actividad.producciones)"
                                          class="badge badge-danger">X</span>
                                    @{{ produccion }}
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-hover-primary" data-dismiss="modal">Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        td, th, table, thead, tbody {
            border-color: #7f7f7f !important;
            vertical-align: middle !important;
        }

        th {
            border-top-width: 3px !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                id: 0,
                actividad: {
                    horas: {},
                    cargo: '',
                    autoridad: '',
                    cargos: [],
                    autoridades: [],
                    comisiones_permanentes: [],
                    comision_permanente: '',
                    comisiones_transitorias: [],
                    comision_transitoria: '',
                    producciones: [],
                    produccion: ''
                },
            },
            ready: function () {
                this.fetchActividad();
            },
            methods: {
                saveActividad: function () {
                    var self = this;
                    swal({
                                title: "Guardar Actividad Semestral",
                                text: "¿Está seguro de que desea guardar estos datos?",
                                type: "warning",
                                showCancelButton: true,
                                closeOnConfirm: false,
                                cancelButtonText: 'Cancelar',
                                confirmButtonText: 'Sí, validar',
                                showLoaderOnConfirm: true
                            }, function () {
                                self.$http.post('.', self.$data).then(function (response) {
                                    swal('Completado', 'Ficha guardada', 'success');
                                }).catch(function (response) {
                                    swal('Completado', 'Ficha guardada', 'success');
                                });
                            }
                    );
                },
                fetchActividad: function () {
                    this.$http.get('', {
                        ajax: true
                    }).then(function (response) {
                        if (response.data) {
                            // console.log(response.data.contenido)
                            this.actividad = JSON.parse(response.data.contenido).actividad;
                            this.id = response.data.id;
                        }
                    });
                },
                editItem: function (item) {
                    $(item).modal('toggle');
                },
                addItem: function (item, stack) {
                    if (item.length > 0) {
                        stack.push(item);
                    }
                },
                removeItem: function (item, stack) {
                    stack.$remove(item);
                }
            },
            computed: {
                total_horas: function () {
                    sum = 0;
                    for (var i in this.actividad.horas) {
                        sum = parseInt(this.actividad.horas[i]) + sum;
                    }
                    return sum;
                }
            }
        });
    </script>
@endsection