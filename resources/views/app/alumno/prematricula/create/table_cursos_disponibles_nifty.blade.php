<tr :class="{ 'table-light': curso.matriculado }"
    v-show="((curso.llevable || curso.matriculado) && !mostrar_especiales) || mostrar_especiales">
    <td>
        <span class="badge bg-success" v-if="curso.matriculado"><i class="psi-quill-3"></i> Prematriculado</span>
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
    <td v-if="curso.llevable || curso.matriculado">
        <button v-if="curso.matriculado == 1"
                @click.prevent="quitarMatricula(curso)"
                @if (!user()->administrador()) :disabled="!curso.modificable || loading" @else :disabled="loading" @endif
                class="btn btn-danger">
            <i class="psi-eraser-2"></i> Quitar
        </button>
        <button @click.prevent="agregaMatricula(curso)" :disabled="loading"
                v-if="curso.llevable && curso.matriculado == 0"
                class="btn btn-success">
            <i class="psi-pen-3"></i> Inscribirse
        </button>
    </td>
    <td v-else colspan="2">
        <div class="d-flex align-items-center" v-if="!matricula_excepcional" >
            <ul class="my-2">
                <template v-for="motivo in curso.motivos">
                    <li class="" v-if="motivo.length > 3">@{{ motivo }}</li>
                </template>
            </ul>
        </div>
    </td>
</tr>
