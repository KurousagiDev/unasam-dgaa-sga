<div class="modal fade" id="modificar_seccion_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" id="modal_modificar_seccion">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modificar sección - @{{ curso_seleccionado.Nombre }} <small class="text-muted">Sección: @{{ seccion.Seccion }}</small></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="row mb-2">
                            <div class="col-md-12">
                                <label for="seccion_docente_acta_mod" class="form-label">Docente que firma el acta</label>
                                <select v-model="seccion.Trabajador" class="form-select" v-select="seccion.Trabajador" id="seccion_docente_acta_mod">
                                    <option value="">-- Sin Asignación --</option>
                                    <option :value="docente.Trabajador" v-for="docente in docentes">@{{ docente.NombreCompleto }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-12">
                                <label for="seccion_docente_mod" class="form-label">Docente que dicta la teoría</label>
                                <select v-model="seccion.TrabajadorTeoria" class="form-select" v-select="seccion.TrabajadorTeoria" id="seccion_docente_mod">
                                    <option value="">-- Sin Asignación --</option>
                                    <option :value="docente.Trabajador" v-for="docente in docentes">@{{ docente.NombreCompleto }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="capacidad_mod" class="form-label">Capacidad</label>
                                <input type="text" class="form-control" id="capacidad_mod" name="capacidad" v-model="seccion.Capacidad" placeholder="Capacidad">
                            </div>
                            <div class="col-md-3">
                                <label for="seccion_mod" class="form-label">Sección</label>
                                <select v-model="seccion.Seccion" class="form-select" id="seccion_mod">
                                    <option :value="sec" v-for="sec in secciones">@{{ sec }}</option>
                                </select>
                            </div>
                            <div class="col-md-3" v-if="seccion.tipo != 'H'">
                                <label class="form-label">&nbsp;</label>
                                <button type="button" class="btn btn-info w-100" @click="integrarSeccion(seccion, curso_seleccionado, true)">
                                    Integrar
                                </button>
                            </div>
                        </div>
                        @if(user()->administrador())
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="dirigido" name="dirigido"
                                           v-model="seccion.Dirigido"
                                           placeholder="dirigido">
                                    <label for="dirigido" class="control-label">Es Dirigido?</label>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="col-md-4">
                        @include('app.departamento.carga.create.reportes_rapidos')
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <div class="me-auto">
                    <button type="button" class="btn btn-danger" @click="eliminarSeccion(seccion_modificar)">
                        <i class="pli-remove"></i> Eliminar
                    </button>
                </div>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" @click="actualizarSeccion(seccion_modificar)">
                    <i class="pli-save"></i> Guardar sección
                </button>
            </div>
        </div>
    </div>
</div>
