<div class="row g-2 align-items-end mb-3">
    <div class="col-md-4">
        <label for="departamento" class="form-label fw-bold">Cambiar departamento académico</label>
        <select v-model="departamento" id="departamento" class="form-select">
            @foreach (user()->departamentos()->orderBy('nombre')->get() as $dep)
                <option value="{{ $dep->id }}">{{ $dep->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <a :href="'/departamento/cargas/' + departamento + '/crear?semestre={{ $semestre }}'" class="btn btn-primary">
            <i class="ti-check"></i> Seleccionar
        </a>
    </div>
</div>
<hr>
<div class="row g-2 align-items-end mb-3">
    <div class="col-md-4">
        <label for="escuela" class="form-label fw-bold">Escuela</label>
        <select v-model="escuela" id="escuela" class="form-select" name="escuela_id">
            <option value="" selected>Todas las escuelas</option>
            @foreach ($escuelas as $esc)
                <option value="{{ $esc->escuela_id }}">{{ $esc->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <div class="form-check">
            <input id="cursos_con_carga" class="form-check-input" type="checkbox" v-model="cursos_con_carga">
            <label class="form-check-label fw-bold" for="cursos_con_carga">Ver solo los cursos con alumnos</label>
        </div>
    </div>
    <div class="col-md-2">
        <a :href="ruta_imprimir" target="_blank" class="btn btn-primary btn-sm">
            <i class="pli-printer"></i> Imprimir
        </a>
    </div>
    <div class="col-md-2">
        <button type="button" class="btn btn-outline-primary btn-sm" @click="obtenerCursosDocentes">
            <i class="pli-refresh"></i> Recargar
        </button>
    </div>
</div>
