<div class="modal fade"  id="modificar_seccion_modal" role="dialog">
    <div class="modal-dialog modal-lg" role="document" id="modal_modificar_seccion" data-target="#modal_modificar_seccion">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Modificar sección - @{{ curso_seleccionado.Nombre }} <small> Seccion: @{{ seccion.Seccion }}</small></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8 bord-hor">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="seccion_docente_acta">Docente que firma el acta: </label>
                                    <select v-model="seccion.Trabajador" class="form-control"
                                            style="width: 100%; z-index: 9999"
                                            v-select="seccion.Trabajador" id="seccion_docente_acta">
                                        <option value="">-- Sin Asignación--</option>
                                        <option :value="docente.Trabajador"
                                                v-for="docente in docentes">@{{ docente.NombreCompleto }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="seccion_docente">Docente que dicta la teoría: </label>
                                    <select v-model="seccion.TrabajadorTeoria" class="form-control"
                                            style="width: 100%; z-index: 9999"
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
                            <div class="col-md-3"  v-if="seccion.tipo != 'H'">
                                <label>&nbsp;</label><br>
                                <button class="btn btn-info btn-block" v-on:click="integrarSeccion(seccion, curso_seleccionado, true)">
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
                <div class="row">
                    <div class="col-md-3 text-left">
                        <button type="button" class="btn btn-danger btn-labeled fa fa-remove"
                                v-on:click="eliminarSeccion(seccion)">
                            Eliminar
                        </button>
                    </div>

                    <div class="col-md-9 text-right">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>

                        <button type="button" class="btn btn-primary btn-labeled fa fa-save"
                                v-on:click="actualizarSeccion(seccion)">Guardar sección
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
