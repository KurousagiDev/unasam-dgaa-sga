{{-- TEMPORAL_MATRICULA_ESPECIAL: tabla temporal simplificada --}}
<tr :class="{ 'table-light': curso.matriculado }">
    <td>
        <span class="badge bg-success" v-if="curso.matriculado"><i class="psi-quill-3"></i> Matriculado</span>
        <span class="badge bg-info" v-else>Disponible</span>
    </td>
    <td class="text-nowrap">
        <div class="d-flex">
            <div class="flex-grow-1">
                <div class="fw-bold">@{{ curso.curso.nombre }}</div>
            </div>
            <div class="flex-shrink-0 d-flex align-items-center">
                <div class="badge bg-info"
                     data-bs-toggle="tooltip" data-bs-original-title="Ciclo - Créditos - Tipo"> @{{ curso.curso.ciclo.romano }} -
                    @{{ curso.curso.numero_creditos }}
                    - @{{ curso.curso.tipo }} </div>
            </div>
        </div>
        <small class="text-muted">@{{ curso.curso.curricula }} @{{ curso.curso.codigo }}</small>
    </td>
    <td class="text-center">@{{ curso.veces }}</td>
    <td>
        <select title="Sección - Grupo" v-model="curso.rendimiento.seccion"
                class="form-select"
                v-if="curso.grupos.length > 0">
            <option v-for="grupo in curso.grupos"
                    :value="grupo.seccion + '-' + grupo.grupo">
                @{{ 'Sección ' + grupo.seccion + ', Grupo ' + grupo.grupo }}
            </option>
        </select>
        <span v-else class="label label-danger">Sin grupos</span>
    </td>
    <td>
        <button v-if="curso.matriculado == 1 || curso.matriculado {{ user()->administrador() ? '' : '&& curso.llevable' }}"
                @click.prevent="quitarMatricula(curso)"
                @if (!user()->administrador()) :disabled="!curso.modificable || loading" @else :disabled="loading" @endif
                class="btn btn-danger">
            <i class="psi-eraser-2"></i> Quitar
        </button>
        <button @click.prevent="agregaMatricula(curso)" :disabled="loading"
                v-if="curso.llevable && curso.matriculado == 0 && curso.grupos.length > 0"
                class="btn btn-success">
            <i class="psi-pen-3"></i> Inscribirse
        </button>
    </td>
</tr>
