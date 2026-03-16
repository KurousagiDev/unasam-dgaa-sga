<div class="modal fade" id="modificar_grupo_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" id="modal_modificar_grupo">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modificar grupo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="row mb-2">
                            <div class="col-md-12">
                                <label for="grupo_docente_acta_mod" class="form-label">Docente</label>
                                <select v-model="grupo.Trabajador" class="form-select" v-select="grupo.Trabajador" id="grupo_docente_acta_mod">
                                    <option value="">-- Sin Asignación --</option>
                                    <option :value="docente.Trabajador" v-for="docente in docentes">@{{ docente.NombreCompleto }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="capacidad_gr_mod" class="form-label">Capacidad</label>
                                <input type="text" class="form-control" id="capacidad_gr_mod" name="capacidad" v-model="grupo.Capacidad" placeholder="Capacidad">
                            </div>
                            <div class="col-md-3">
                                <label for="grupo_mod" class="form-label">Grupo</label>
                                <select v-model="grupo.Grupo" class="form-select" id="grupo_mod">
                                    <option :value="sec" v-for="sec in grupos">@{{ sec }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        @include('app.departamento.carga.create.reportes_rapidos', ['tipo' => 'Trabajador','nivel'=>'grupo'])
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="me-auto">
                    <button type="button" class="btn btn-danger" @click="eliminarGrupo(grupo_modificar)">
                        <i class="pli-remove"></i> Eliminar
                    </button>
                </div>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" @click="actualizarGrupo(grupo_modificar)">
                    <i class="pli-save"></i> Guardar grupo
                </button>
            </div>
        </div>
    </div>
</div>
