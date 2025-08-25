<h5 class="mb-3 mt-4">Idiomas</h5>
<div class="row g-3">
    <div class="col-12">
        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
            <button class="btn btn-sm btn-info" type="button" @click="addIdioma()">
                <i class="pli-add me-1"></i>Agregar Idioma
            </button>
        </div>
    </div>
</div>
<div class="row g-3 mt-2" v-if="idiomas.length > 0">
    <div class="col-12">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="30%">Idioma</th>
                        <th width="20%">Nivel</th>
                        <th width="40%">Institución</th>
                        <th width="10%" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(idioma, index) in idiomas" :key="index">
                        <td>
                            <input type="text" class="form-control" v-model="idioma.idioma"
                                   placeholder="Idioma">
                        </td>
                        <td>
                            <input type="text" class="form-control" v-model="idioma.nivel"
                                   placeholder="Nivel">
                        </td>
                        <td>
                            <input type="text" class="form-control" v-model="idioma.lugar"
                                   placeholder="Institución">
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-danger" type="button"
                                    @click="removeItem(idiomas, index)">
                                <i class="pli-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>