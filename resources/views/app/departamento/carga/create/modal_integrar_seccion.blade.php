<div class="modal fade" id="modal_integrar_seccion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" id="modal_integrar">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Integrar - @{{ curso_seleccionado.Nombre }} <small class="text-muted">Sección: @{{ seccion.Seccion }}</small></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="text-thin">Integraciones: </h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered table-sm" style="font-size: 11px">
                            <thead>
                            <tr>
                                <td colspan="8" class="bold text-end">Total Padre</td>
                                <td>@{{integrados.total_padre}}</td>
                                <td></td>
                            </tr>
                            <tr>
                                <th>Cur</th>
                                <th>Curso</th>
                                <th>Nombre</th>
                                <th>Sec</th>
                                <th>Escuela</th>
                                <th>Ht</th>
                                <th>Hp</th>
                                <th>Cre</th>
                                <th>Tot</th>
                                <th>-</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="cur in integrados.cursos">

                                <td>@{{cur.curriculai}}</td>
                                <td>@{{cur.cursoi}}</td>
                                <td>@{{cur.nombrei}}</td>
                                <td>@{{cur.seccioni}}</td>
                                <td>@{{cur.descripcion}}</td>
                                <td>@{{cur.numeroCreditosi}}</td>
                                <td>@{{cur.horasTeoriai}}</td>
                                <td>@{{cur.horasPracticai}}</td>
                                <td>@{{cur.totalhijo}}</td>
                                <td style="width:2px">
                                    <button type="button" class="btn btn-sm btn-outline-danger" @click="eliminarIntegracion(cur, seccion)">
                                                <i class="pli-remove"></i>
                                            </button>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="8" class="bold text-end">Total</td>
                                <td>@{{ totalHorasIntegradas }}</td>
                                <td></td>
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
                            <label for="escuela_integrar" class="form-label">Escuela</label>
                            <select v-model="escuela_integrar" class="form-select" id="escuela_integrar">
                                @foreach($escuelas as $escuela)
                                    <option value="{{$escuela->escuela_id}}">{{$escuela->nombre}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label><br>
                        <button type="button" class="btn btn-primary" @click="seleccionarEscuelaIntegrar(seccion)">
                            <i class="pli-mail-send"></i> Seleccionar
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="overflow-auto" v-if="integrados.disponibles.length > 0" style="max-height: 300px">
                                <label class="form-label">Cursos</label>
                                    <table class="table table-bordered table-sm" style="font-size:11px"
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
                                            <td>@{{cur.curricula}}</td>
                                            <td>@{{cur.curso}}</td>
                                            <td>@{{cur.nombre}}</td>
                                            <td>@{{cur.seccion}}</td>
                                            <td>@{{cur.numerocreditos}}</td>
                                            <td>@{{cur.ciclo}}</td>
                                            <td>@{{cur.horasteoria}}</td>
                                            <td>@{{cur.horaspractica}}</td>
                                            <td>@{{cur.total}}</td>
                                            <td style="width:2px">
                                                <button type="button" class="btn btn-sm btn-outline-primary" @click="agregarIntegracion(cur, seccion)">
                                                <i class="pli-add"></i>
                                            </button>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                        </div>
                        <div v-else class="alert alert-info">
                            Seleccione una escuela y haga click en seleccionar para comenzar
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>
