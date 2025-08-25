<h5 class="mb-3">Experiencia Docente</h5>
<hr>
<div class="row g-3">
    <div class="col-12">
        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
            <button class="btn btn-sm btn-info" type="button" @click="addExperienciaDocente()">
                <i class="pli-add me-1"></i>Agregar Experiencia Docente
            </button>
        </div>
    </div>
</div>
<div class="row g-3 mt-2" v-if="experienciasDocente.length > 0">
    <div class="col-12">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="20%">Institución</th>
                        <th width="15%">Categoría</th>
                        <th width="15%">Régimen</th>
                        <th width="25%">Cursos</th>
                        <th width="10%">Inicio</th>
                        <th width="10%">Fin</th>
                        <th width="5%" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(experiencia, index) in experienciasDocente" :key="index">
                        <td>
                            <input type="text" class="form-control" v-model="experiencia.institucion"
                                   placeholder="Institución">
                        </td>
                        <td>
                            <input type="text" class="form-control" v-model="experiencia.categoria"
                                   placeholder="Categoría">
                        </td>
                        <td>
                            <input type="text" class="form-control" v-model="experiencia.regimen"
                                   placeholder="Régimen">
                        </td>
                        <td>
                            <textarea class="form-control" v-model="experiencia.cursos"
                                    placeholder="Cursos dictados" rows="2"></textarea>
                        </td>
                        <td>
                            <input type="date" class="form-control date-input" v-model="experiencia.inicio">
                        </td>
                        <td>
                            <input type="date" class="form-control date-input" v-model="experiencia.fin">
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-danger" type="button"
                                    @click="removeItem(experienciasDocente, index)">
                                <i class="pli-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>