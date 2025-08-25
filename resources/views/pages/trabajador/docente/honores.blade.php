<h5 class="mb-3">Honores y Distinciones</h5>
<hr>
<div class="row g-3">
    <div class="col-12">
        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
            <button class="btn btn-sm btn-info" type="button" @click="addHonor()">
                <i class="pli-add me-1"></i>Agregar Honor/Distinción
            </button>
        </div>
    </div>
</div>
<div class="row g-3 mt-2" v-if="honores.length > 0">
    <div class="col-12">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="35%">Denominación</th>
                        <th width="35%">Institución</th>
                        <th width="20%">Fecha</th>
                        <th width="10%" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(honor, index) in honores" :key="index">
                        <td>
                            <input type="text" class="form-control" v-model="honor.denominacion"
                                   placeholder="Denominación">
                        </td>
                        <td>
                            <input type="text" class="form-control" v-model="honor.institucion"
                                   placeholder="Institución">
                        </td>
                        <td>
                            <input type="date" class="form-control date-input" v-model="honor.fecha">
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-danger" type="button"
                                    @click="removeItem(honores, index)">
                                <i class="pli-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>