<h5 class="mb-3">Publicaciones</h5>
<hr>
<div class="row g-3">
    <div class="col-12">
        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
            <button class="btn btn-sm btn-info" type="button" @click="addPublicacion()">
                <i class="pli-add me-1"></i>Agregar Publicación
            </button>
        </div>
    </div>
</div>
<div class="row g-3 mt-2" v-if="publicaciones.length > 0">
    <div class="col-12">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="30%">Denominación</th>
                        <th width="30%">Institución/Revista</th>
                        <th width="15%">Inicio</th>
                        <th width="15%">Fin</th>
                        <th width="10%" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(publicacion, index) in publicaciones" :key="index">
                        <td>
                            <input type="text" class="form-control" v-model="publicacion.denominacion"
                                   placeholder="Título de la publicación">
                        </td>
                        <td>
                            <input type="text" class="form-control" v-model="publicacion.institucion"
                                   placeholder="Editorial/Revista/Institución">
                        </td>
                        <td>
                            <input type="date" class="form-control date-input" v-model="publicacion.inicio">
                        </td>
                        <td>
                            <input type="date" class="form-control date-input" v-model="publicacion.fin">
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-danger" type="button"
                                    @click="removeItem(publicaciones, index)">
                                <i class="pli-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>