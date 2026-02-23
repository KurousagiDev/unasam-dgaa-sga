    <tr v-for="sesion in sesiones">
        <td>
            <div class="d-flex w-100 justify-content-between">
                <h6 class="mb-1">@{{ sesion.curso.nombre }}</h6>
                <span class="badge bg-light text-dark">@{{ sesion.seccion }} -
                    @{{ sesion.grupo }} (@{{sesion.tipo}})</span>
            </div>
            <p class="mb-1">@{{ sesion.escuela.nombre }}</p>
            <small>@{{ sesion.curso.codigo }} @{{ sesion.curricula }}</small>
        </td>
        <td class="text-center">@{{ sesion.numero_sesion }}</td>
        <td class="text-center">
            @{{ sesion.dia_nombre }}
        </td>
        <td class="text-center">
            @{{ sesion.fecha_inicio_hora }}
        </td>
        <td class="text-center">
            @{{ sesion.fecha_fin_hora }}
        </td>
        
        <template v-if="!!sesion.sesion_real">
            <td class="text-center"
                :class="sesion.sesion_real.numero_sesion == sesion.numero_sesion ? '' : 'text-danger'">
                @{{ sesion.sesion_real.numero_sesion }}
                <br>
                <button class="btn btn-outline-danger btn-sm" @click="eliminarSesionReal(sesion.sesion_real.id)">
                    <i class="psi-trash"></i>
                </button>
            </td>
            <td class="text-center"
                :class="sesion.sesion_real.fecha_inicio == sesion.fecha_inicio ? '' : 'text-danger'">
                @{{ sesion.sesion_real.dia_nombre }}
            </td>

            <td class="text-center"
                :class="sesion.sesion_real.fecha_inicio == sesion.fecha_inicio ? '' : 'text-danger'">
                @{{ sesion.sesion_real.fecha_inicio_hora }}
            </td>
            <td class="text-center" :class="sesion.sesion_real.fecha_fin == sesion.fecha_fin ? '' : 'text-danger'">
                @{{ sesion.sesion_real.fecha_fin_hora }}
            </td>
        </template>
        <template v-else>
            <td colspan="4" class="text-center">
                <span class="badge bg-red">No asignado</span>
            </td>
            <td class="text-center">
                <button v-if="!sesion.loaded" class="btn btn-primary" @click="corregir(sesion)" :disabled="sesion.loading">
                    Reprogramar
                </button>
                <span class="badge bg-blue" v-else>
                    Actualizar la página<i class="psi-alligator fs-3 ms-3"></i> 
                </span>
            </td>
        </template>
        <td class="text-center"  v-if="!!sesion.sesion_real">
            <button class="btn btn-outline-secondary" @click="corregir(sesion)">
                Actualizar
            </button>
        </td>
    </tr>
