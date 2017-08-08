<div class="modal fade" tabindex="-1" id="modificar_grupo_modal" role="dialog">
    <div class="modal-dialog" role="document" id="modal_modificar_grupo" data-target="#modal_modificar_grupo">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Modificar grupo</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="grupo_docente_acta">Docente: </label>
                            <select v-model="grupo.Trabajador" class="form-control"
                                    style="width: 100%; z-index: 9999"
                                    v-select="grupo.Trabajador" id="grupo_docente_acta">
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
                                   v-model="grupo.Capacidad"
                                   placeholder="Capacidad">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="grupo">Grupo: </label>
                            <select v-model="grupo.Grupo" class="form-control"
                                    id="grupo">
                                <option :value="sec" v-for="sec in grupos">@{{ sec }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="row">
                    <div class="col-md-3 text-left">
                        <button type="button" class="btn btn-danger btn-labeled fa fa-remove"
                                v-on:click="eliminarGrupo(grupo)">
                            Eliminar
                        </button>
                    </div>

                    <div class="col-md-9 text-right">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>

                        <button type="button" class="btn btn-primary btn-labeled fa fa-save"
                                v-on:click="actualizargrupo(grupo)">Guardar sección
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
