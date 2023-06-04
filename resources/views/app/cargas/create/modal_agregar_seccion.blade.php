<div class="modal fade" id="agregar_seccion_modal" role="dialog">
    <div class="modal-dialog modal-lg" role="document" id="modal_agregar_seccion" data-target="#modal_agregar_seccion">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Agregar una sección</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8 bord-hor">
                        <div class="row">
                            <div class="col-md-10">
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
                            <div class="col-md-10">
                                <div class="form-group">
                                    <label for="seccion_docente">Docente que dicta la teorí­a: </label>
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
                    <div class="col-md-4">
                        @include('app.departamento.carga.create.reportes_rapidos')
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