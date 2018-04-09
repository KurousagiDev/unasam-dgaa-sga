<div class="modal fade" id="agregar_ambiente_modal" role="dialog">
    <div class="modal-dialog" role="document" id="modal_agregar_ambiente" data-target="#modal_agregar_ambiente">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Programar ambientes</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <h4>Asignados</h4>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <select v-selectmultiple="ambientes_programados" v-model="ambientes_programados"
                                id="ambientes_programados" class="form-control"
                                style="width: 100%; z-index: 1021"
                                multiple name="ambientes_programados">
                            <option v-for="ambiente in ambientes"
                                    :value="ambiente.codigo">@{{ ambiente.codigo  }} | @{{ ambiente.nombre }}</option>
                        </select>

                    </div>

                </div>
                <hr>
                <div class="row">
                    <h4>Disponibles</h4>
                </div>
                <div class="row">
                    <pre>@{{ ambientes | json }}</pre>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-hover-danger" data-dismiss="modal">Cancelar
                </button>
                <button type="button" class="btn btn-primary btn-labeled fa fa-save"
                        v-on:click="guardarGrupo()">Guardar grupo
                </button>
            </div>
        </div>
    </div>
</div>