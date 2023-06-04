<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="escuela" class="control-label text-bold">Cambiar departamento
                académico</label>
            <select v-model="departamento" id="departamento" class="form-control">
                @foreach (user()->departamentos()->orderBy('nombre')->get() as $dep)
                    <option value="{{ $dep->id }}">{{ $dep->nombre }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <label class="control-label text-bold">&nbsp;</label><br>

        <a type="submit"
           :href="'/departamento/cargas/' + departamento + '/crear?semestre={{ $semestre }}'"
           class="btn btn-bordered-primary btn-hover-primary btn-rounded">
            <i class="ti-check"> </i> Seleccionar
        </a>
    </div>
</div>
<hr>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="escuela" class="control-label text-bold">Escuela</label>
            <select v-model="escuela" id="escuela" class="form-control" name="escuela_id">
                <option value="" selected>Todas las escuelas</option>
                @foreach ($escuelas as $escuela)
                    <option value="{{ $escuela->escuela_id }}">{{ $escuela->nombre }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <label class="control-label text-bold">Filtro de docentes:</label>

        <div class="checkbox">
            <input id="cursos_con_carga" class="magic-checkbox" type="checkbox"
                   v-model="cursos_con_carga">
            <label for="cursos_con_carga">Ver solo los cursos con alumnos</label>
        </div>
    </div>
    <div class="col-md-2">
        <label>&nbsp;</label><br>
        <a :href="ruta_imprimir"
           target="_blank"
           class="btn btn-primary btn-labeled fa fa-print">
            Imprimir
        </a>
    </div>
    <div class="col-md-2">
        <label>&nbsp;</label><br>
        <button @click="obtenerCursosDocentes()"
                class="btn btn-primary btn-labeled fa fa-refresh">
            Recargar
        </button>
    </div>
</div>
