<h4 class="text-thin">Cursos</h4>
<table id="matricula"
       class="table table-condensed table-hover"
       style="width: 100%; font-size: 12px">
    <thead>
    <tr>
        <th>Estado</th>
        <th width="40%">Curso</th>
        <th class="hidden-xs">Cic-Cred-T</th>
        <th class="hidden-xs">Vez</th>
        <th class="hidden-xs">Grupos</th>
        <th>Control</th>
    </tr>
    </thead>
    <tbody>
    <tr v-for="curso in cursos | orderBy n" :class="{'bg-gray':curso.matriculado}"
        v-if="((curso.llevable {{user()->administrador()?'|| curso.matriculado':'|| curso.matriculado'}}) && !mostrar_especiales) || mostrar_especiales">
        <td>
            <span class="label label-success" v-if="curso.matriculado"><i class="psi-quill-3"></i> Matriculado</span>
        </td>
        <td>
            <p class="mar-no text-bold">@{{ curso.curso.nombre }}</p>
            <p class="mar-no text-thin">@{{ curso.curso.codigo }}</p>
        </td>
        <td>
            <span class="label label-info">@{{ curso.curso.ciclo.romano }} - @{{ curso.curso.numero_creditos }}
                - @{{ curso.curso.tipo }}</span></td>
        <td class="text-center">@{{ curso.veces }}</td>
        <td v-if="curso.llevable || curso.matriculado">
            <select title="Seccion - Grupo" v-model="curso.rendimiento.seccion"
                    class="form-control pad-no"
                    v-if="curso.grupos.length > 0">
                <option v-for="grupo in curso.grupos"
                        :value="grupo.seccion + '-' + grupo.grupo">@{{ grupo.seccion + '-' + grupo.grupo }}
                    (@{{ grupo.alumnos_teoria + (grupo.alumnos_practica==grupo.alumnos_teoria?'':(' - ' + grupo.alumnos_practica)) }}
                    ) @{{ grupo.docente }}
                </option>
            </select>
            <span v-else class="label label-danger">Sin grupos</span>
        </td>
        <td v-if="curso.llevable || curso.matriculado">
            <button v-if="curso.matriculado == 1 || curso.matriculado {{user()->administrador()?'':'&& curso.llevable'}}"
                    @click.prevent="quitarMatricula(curso)"
                    @if(!user()->administrador())
                    :disabled="!curso.modificable"
                    @endif
                    class="btn btn-danger btn-xs">
                <i class="psi-eraser-2"></i> Quitar
            </button>
            <!--div class="addTooltip label label-default" data-toggle="tooltip"
                 v-if="curso.curso.ciclo.valor == 1"
                 data-original-title="No permitido por que no se cuenta con la lista de ingresantes">
                No permitido
            </div-->
            <button @click.prevent="agregaMatricula(curso)"
                    v-if="curso.llevable && curso.matriculado == 0 && curso.grupos.length > 0{{--&& curso.curso.ciclo.valor != 1--}}"
                    class="btn btn-success btn-xs">
                <i class="psi-pen-3"></i> Inscribirse
            </button>
        </td>
        <td v-else colspan="2">
                <span class="label label-default" v-for="motivo in curso.motivos" style="display: block"
                      v-if="motivo != '' && !matricula_excepcional">@{{ motivo }}</span><br v-if="!matricula_excepcional">
            @if(user()->administrador())
                <div v-if="matricula_excepcional">
                <div class="input-group" v-if="curso.grupos.length > 0">
                    <select title="Seccion - Grupo" v-model="curso.rendimiento.seccion"
                            class="form-control pad-no">
                        <option v-for="grupo in curso.grupos"
                                :value="grupo.seccion + '-' + grupo.grupo">@{{ grupo.seccion + '-' + grupo.grupo }}
                            (@{{ grupo.alumnos_teoria + (grupo.alumnos_practica==grupo.alumnos_teoria?'':(' - ' + grupo.alumnos_practica)) }}
                            ) @{{ grupo.docente }}
                        </option>
                    </select>
                    <div class="input-group-btn">
                        <button @click.prevent="agregaMatricula(curso)" style="display: inline"
                                v-if="curso.grupos.length > 0{{--&& curso.curso.ciclo.valor != 1--}}"
                                class="btn btn-success">
                            <i class="psi-pen-3"></i>
                        </button>
                    </div>
                </div>
                <span v-else class="label label-danger">Sin grupos</span>
                </div>
            @endif
        </td>
    </tr>
    </tbody>
</table>