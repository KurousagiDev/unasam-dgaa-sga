<div class="modal fade" id="agregar_seccion_modal" tabindex="-1" aria-labelledby="agregarSeccionLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" id="modal_agregar_seccion">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="agregarSeccionLabel">Agregar una sección</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="row mb-2">
                            <div class="col-md-10">
                                <label for="seccion_docente_acta" class="form-label">Docente que firma el acta</label>
                                <select v-model="seccion.Trabajador" class="form-select" v-select="seccion.Trabajador" id="seccion_docente_acta">
                                    <option value="">-- Sin Asignación --</option>
                                    <option :value="docente.Trabajador" v-for="docente in docentes">@{{ docente.NombreCompleto }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-10">
                                <label for="seccion_docente" class="form-label">Docente que dicta la teoría</label>
                                <select v-model="seccion.TrabajadorTeoria" class="form-select" v-select="seccion.TrabajadorTeoria" id="seccion_docente">
                                    <option value="">-- Sin Asignación --</option>
                                    <option :value="docente.Trabajador" v-for="docente in docentes">@{{ docente.NombreCompleto }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="capacidad" class="form-label">Capacidad</label>
                                <input type="text" class="form-control" id="capacidad" name="capacidad" v-model="seccion.Capacidad" placeholder="Capacidad">
                            </div>
                            <div class="col-md-3">
                                <label for="seccion" class="form-label">Sección</label>
                                <select v-model="seccion.Seccion" class="form-select" id="seccion">
                                    <option :value="sec" v-for="sec in secciones">@{{ sec }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        @include('app.departamento.carga.create.reportes_rapidos')
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" @click="guardarSeccion()"><i class="pli-save"></i> Guardar sección</button>
            </div>
        </div>
    </div>
</div>