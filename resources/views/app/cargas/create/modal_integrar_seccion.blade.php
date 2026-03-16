<div class="modal fade" id="modal_integrar_seccion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" id="modal_integrar">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@{{ curso_seleccionado.nombre }} <small class="text-muted">@{{ curso_seleccionado.escuela ? curso_seleccionado.escuela.abreviatura : '' }}. Sección: @{{ seccion.seccion }}</small></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-bordered table-sm table-hover" style="font-size: 12px">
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
                                        <div class="d-block">
                                            <h6 class="mb-1 text-nowrap">@{{ integrado.curso && integrado.curso.nombre }}</h6>
                                            <ul class="list-inline mb-0 ps-0">
                                                <li class="badge bg-info me-1">@{{ integrado.escuela && integrado.escuela.nombre }}</li>
                                                <li class="badge bg-secondary me-1">@{{ integrado.curso && integrado.curso.codigo }}</li>
                                                <li class="badge bg-secondary">@{{ integrado.curso && integrado.curso.curricula }}</li>
                                            </ul>
                                        </div>
                                    </td>
                                    <td class="text-center">@{{ integrado.seccion }}</td>
                                    <td class="text-center">@{{ integrado.curso && integrado.curso.horas_teoria }}</td>
                                    <td class="text-center">@{{ integrado.curso && integrado.curso.horas_practica }} @{{ integrado.curso && integrado.curso.horas_practica_reales == integrado.curso.horas_practica ? '' : ('(' + (integrado.curso.horas_practica_reales) + ')') }}</td>
                                    <td class="text-center">@{{ integrado.curso && integrado.curso.creditos }}</td>
                                    <td class="text-end">@{{ integrado.alumnos_count }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-danger" @click="eliminarIntegracion(integrado, seccion)">
                                            <i class="pli-remove"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="fw-bold text-end">Alumnos en cursos hijo</td>
                                    <td class="text-end fw-bold">@{{ integrados.total_padre }}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="fw-bold text-end">Alumnos en curso padre</td>
                                    <td class="text-end fw-bold">@{{ seccion.alumnos }}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="fw-bold text-end">Total de Alumnos</td>
                                    <td class="text-end fw-bold">@{{ (seccion.alumnos || 0) + (integrados.total_padre || 0) }}</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <hr>
                <div class="row mb-2">
                    <div class="col-12">
                        <h6 class="fw-bold">Cursos para integrar</h6>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label for="escuela_integrar" class="form-label">Escuela</label>
                        <select v-model="escuela_integrar" class="form-select" id="escuela_integrar">
                            @foreach ($escuelas as $esc)
                                <option value="{{ $esc->escuela_id }}">{{ $esc->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="button" class="btn btn-primary" @click="seleccionarEscuelaIntegrar(seccion)">
                            <i class="pli-mail-send"></i> Seleccionar
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="overflow-auto" v-if="integrados.disponibles.length > 0" style="max-height: 300px">
                            <label class="form-label">Cursos</label>
                            <table class="table table-bordered table-sm" style="font-size: 11px" id="tabla_integrar">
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
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary" @click="agregarIntegracion(cur, seccion)">
                                                <i class="pli-add"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div v-else class="alert alert-info mb-0">Seleccione una escuela y haga click en seleccionar para comenzar</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>
