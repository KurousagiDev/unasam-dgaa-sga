<h5 class="mb-3">Grados y Títulos</h5>
<hr>
<div class="row g-3">
    <div class="col-md-4">
        <div class="mb-3" :class="{'is-invalid': !docente.bachiller}">
            <label for="grados_bachiller" class="form-label">Bachiller en</label>
            <input type="text" class="form-control" id="grados_bachiller" name="grados_bachiller" required
                   v-model="docente.bachiller" placeholder="Bachiller">
        </div>
    </div>
    <div class="col-md-8">
        <div class="mb-3" :class="{'is-invalid': !docente.titulo_profesional}">
            <label for="grados_titulo_profesional" class="form-label">Título profesional</label>
            <input type="text" class="form-control" id="grados_titulo_profesional" name="grados_titulo_profesional" required
                   v-model="docente.titulo_profesional" placeholder="Título profesional">
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-6">
        <div class="mb-3" :class="{'is-invalid': !docente.universidad_titulo}">
            <label for="grados_universidad" class="form-label">Universidad que le otorgó</label>
            <input type="text" class="form-control" id="grados_universidad" name="grados_universidad" required
                   v-model="docente.universidad_titulo" placeholder="Universidad que le otorgó">
        </div>
    </div>
</div>

<!-- Estudios adicionales -->
<h6 class="mb-3 mt-4">Estudios Adicionales</h6>
<div class="row g-3">
    <div class="col-12">
        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
            <button class="btn btn-sm btn-info" type="button" @click="addGrado()">
                <i class="pli-add me-1"></i>Agregar Estudio
            </button>
        </div>
    </div>
</div>
<div class="row g-3 mt-2" v-if="grados.length > 0">
    <div class="col-12">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="20%">Nivel</th>
                        <th width="30%">Denominación</th>
                        <th width="25%">Universidad</th>
                        <th width="15%">Año</th>
                        <th width="10%" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(grado, index) in grados" :key="index">
                        <td>
                            <select class="form-select" v-model="grado.nivel">
                                <option value="Maestría">Maestría</option>
                                <option value="Doctorado">Doctorado</option>
                                <option value="PostDoc">PostDoc</option>
                                <option value="Especialización">Especialización</option>
                                <option value="Diplomado">Diplomado</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" class="form-control" v-model="grado.denominacion"
                                   placeholder="Denominación del estudio">
                        </td>
                        <td>
                            <input type="text" class="form-control" v-model="grado.universidad"
                                   placeholder="Universidad/Institución">
                        </td>
                        <td>
                            <input type="number" class="form-control" v-model="grado.ano"
                                   placeholder="Año" min="1950" max="2050">
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-danger" type="button"
                                    @click="removeItem(grados, index)">
                                <i class="pli-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>