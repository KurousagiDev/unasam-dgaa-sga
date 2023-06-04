<div class="modal fade" id="modal_integrar_seccion" role="dialog">
    <div class="modal-dialog modal-lg" role="document" id="modal_integrar"
         data-target="#modal_integrar">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                          aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">@{{ curso_seleccionado.nombre }}
                    <small> @{{curso_seleccionado.escuela?curso_seleccionado.escuela.abreviatura:''}}. Sección: @{{ seccion.seccion }}</small>
                </h3>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-xs-12 table-responsive">
                        <table class="table table-bordered table-condensed table-hover" style="font-size: 12px">
                            <thead>
                                <tr>
                                    <th>Integraciones</th>
                                    <th class="text-center" width="4%">Secc.</th>
                                    <th class="text-center" width="4%">HT</th>
                                    <th class="text-center" width="4%">HP</th>
                                    <th class="text-center" width="4%">Créd.</th>
                                    <th class="text-center" width="4%">Alum.</th>
                                    <th class="text-center" width="5%"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="integrado in integrados.cursos">
                                    <td>
                                        <div class="row mar-no pad-no">
                                            <h6 class="col-xs-12 pad-no mar-no text-nowrap" style="margin-bottom: 5px !important">
                                                @{{ integrado.curso.nombre }}
                                            </h6>
                                            <div class="col-xs-12 pad-no">
                                                <ul class="list-inline mar-no" style="margin-left : 0 !important">
                                                    <li class="tag tag-sm text-info" style="padding: 1px 7px">@{{ integrado.escuela.nombre }}</li>
                                                    <li class="tag tag-sm" style="padding: 1px 4px">@{{ integrado.curso.codigo }}</li>
                                                    <li class="tag tag-sm" style="padding: 1px 4px">@{{ integrado.curso.curricula }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">@{{ integrado.seccion }}</td>
                                    <td class="text-center">@{{ integrado.curso.horas_teoria }}</td>
                                    <td class="text-center">@{{ integrado.curso.horas_practica }} @{{ integrado.curso.horas_practica_reales == integrado.curso.horas_practica ? '' : ('(' + integrado.curso.horas_practica_reales + ')') }}</td>
                                    <td class="text-center">@{{ integrado.curso.creditos }}</td>
                                    <td class="text-right">@{{ integrado.alumnos_count }}</td>
                                    <td class="text-center">
                                        <button type="submit"
                                                v-on:click="eliminarIntegracion(integrado, seccion)"
                                                name="btnEliminarIntegracion"
                                                class="btn btn-danger btn-xs"><i class="fa fa-remove"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="text-bold" style="text-align: right">Alumnos en cursos hijo</td>
                                    <td class="text-right text-bold">@{{ integrados.total_padre }}</td>
                                    <td class="text-center"></td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="text-bold" style="text-align: right">Alumnos en curso padre</td>
                                    <td class="text-right text-bold">@{{ seccion.alumnos }}</td>
                                    <td class="text-center"></td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="text-bold" style="text-align: right">Total de Alumnos</td>
                                    <td class="text-right text-bold">@{{ seccion.alumnos + integrados.total_padre }}</td>
                                    <td class="text-center"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <h4>Cursos para integrar:</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="escuela">Escuela: </label>
                            <select v-model="escuela_integrar" class="form-control"
                                    id="escuela_integrar">
                                @foreach ($escuelas as $escuela)
                                    <option value="{{ $escuela->escuela_id }}">{{ $escuela->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label><br>
                        <button v-on:click=seleccionarEscuelaIntegrar(seccion)
                                class="btn btn-labeled btn-primary fa fa-send">Seleccionar
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="nano" v-if="integrados.disponibles.length > 0" style="height: 300px">
                            <div class="nano-content">
                                <label for="escuela">Cursos: </label>
                                <div class="form-group table-responsive">
                                    <table class="table table-bordered table-condensed" style="font-size:11px"
                                           id="tabla_integrar">
                                        <thead>
                                            <tr>
                                                <th>Cur</th>
                                                <th>Curso</th>
                                                <th>Nombre</th>
                                                <th>Sec</th>
                                                <th>Cre</th>
                                                <th>Cic</th>
                                                <th>Ht</th>
                                                <th>Hp</th>
                                                <th>Mat</th>
                                                <th>I</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="cur in integrados.disponibles">
                                                <td>@{{ cur.curricula }}</td>
                                                <td>@{{ cur.curso }}</td>
                                                <td>@{{ cur.nombre }}</td>
                                                <td>@{{ cur.seccion }}</td>
                                                <td>@{{ cur.numerocreditos }}</td>
                                                <td>@{{ cur.ciclo }}</td>
                                                <td>@{{ cur.horasteoria }}</td>
                                                <td>@{{ cur.horaspractica }}</td>
                                                <td>@{{ cur.total }}</td>
                                                <td style="width:2px">
                                                    <button v-on:click="agregarIntegracion(cur, seccion)"
                                                            name="btnIntegrar"
                                                            class="btn btn-bordered-primary btn-hover-primary btn-xs"><i
                                                           class="fa fa-plus"></i></button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div v-else class="alert alert-info">
                            Seleccione una escuela y haga click en seleccionar para comenzar
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="row">
                    <div class="col-md-12 text-right">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
