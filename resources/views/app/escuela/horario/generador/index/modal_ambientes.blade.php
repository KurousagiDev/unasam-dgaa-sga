<div class="modal fade" id="agregar_ambiente_modal" tabindex="-1" aria-labelledby="agregar_ambiente_modal_label" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="agregar_ambiente_modal_label">Programar ambientes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="mb-3">Asignados</h5>
                <select id="ambientes_programados"
                        class="form-select"
                        style="width: 100%"
                        multiple
                        name="ambientes_programados">
                    <option v-for="ambiente in ambientes"
                            :key="ambiente.codigo"
                            :value="ambiente.codigo">
                        @{{ ambiente.codigo }} | @{{ ambiente.nombre }}
                    </option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" @click="guardarAmbientes(curso)">
                    <i class="pli-save"></i> Guardar
                </button>
            </div>
        </div>
    </div>
</div>
