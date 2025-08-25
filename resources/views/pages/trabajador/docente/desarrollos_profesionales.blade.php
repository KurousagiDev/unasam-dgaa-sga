<h5 class="mb-3 mt-4">Desarrollo Profesional</h5>
<hr>
<div class="row g-3">
    <div class="col-12">
        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
            <button class="btn btn-sm btn-info" type="button" @click="addDesarrolloProfesional()">
                <i class="pli-add me-1"></i>Agregar Desarrollo Profesional
            </button>
        </div>
    </div>
</div>
<div class="row g-3 mt-2" v-if="desarrollosProfesionales.length > 0">
    <div class="col-12">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="30%">Denominación</th>
                        <th width="30%">Institución</th>
                        <th width="15%">Inicio</th>
                        <th width="15%">Fin</th>
                        <th width="10%" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(desarrollo, index) in desarrollosProfesionales" :key="index">
                        <td>
                            <input type="text" class="form-control" v-model="desarrollo.denominacion"
                                   placeholder="Curso/Diplomado/Especialización">
                        </td>
                        <td>
                            <input type="text" class="form-control" v-model="desarrollo.institucion"
                                   placeholder="Institución">
                        </td>
                        <td>
                            <input type="date" class="form-control date-input" v-model="desarrollo.inicio">
                        </td>
                        <td>
                            <input type="date" class="form-control date-input" v-model="desarrollo.fin">
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-danger" type="button"
                                    @click="removeItem(desarrollosProfesionales, index)">
                                <i class="pli-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>