<template v-for="(curso, index) in cursosFiltrados">
    <template v-for="(seccion, index2) in curso.secciones">
        <tr v-for="(grupo, index3) in seccion.grupos">
            <td class="text-center" {!! $clases->curso_filas !!}>
                <span class="d-block" style="font-size: 12px">
                    @{{ index + 1 }} <br>
                    <small class="text-muted">@{{ curso.escuela && curso.escuela.abreviatura ? curso.escuela.abreviatura : '' }}</small>
                </span>
            </td>
            <td class="fw-bold" style="padding: 5px;" {!! $clases->curso_filas !!}>
                <div class="d-block">@{{ curso.nombre }}</div>
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
                    <span class="text-muted small">@{{ curso.curricula }} — @{{ curso.codigo }}</span>
                    <span class="badge bg-info" v-if="curso.tiene_prioridad">Currícula vigente</span>
                    <span class="badge bg-secondary">@{{ curso.ciclo_romano }}</span>
                </div>
            </td>
            <td class="text-center" {!! $clases->curso_filas !!}>@{{ curso.horas_teoria }}</td>
            <td class="text-center" {!! $clases->curso_filas !!}>
                @{{ curso.horas_practica }}@{{ (curso.horas_reales == curso.horas_practica || curso.horas_reales == null) ? '' : ('(' + curso.horas_reales + ')') }}
            </td>
            <td class="text-center" {!! $clases->curso_filas !!}>@{{ curso.creditos }}</td>
            <td {!! $clases->curso_filas !!} class="text-center">
                <span class="text-danger" data-bs-title="Sin alumnos" data-bs-toggle="tooltip" v-if="curso.alumnos == 0">@{{ curso.alumnos }}</span>
                <span class="text-danger" data-bs-title="Sin secciones programadas" data-bs-toggle="tooltip" v-else-if="curso.secciones.length == 0">@{{ curso.alumnos }}</span>
                <span class="text-success fw-bold" data-bs-title="Suficientes secciones programadas" data-bs-toggle="tooltip" v-else-if="curso.alumnos <= curso.secciones.length * 40">@{{ curso.alumnos }}</span>
                <span class="text-warning fw-bold" data-bs-title="No hay suficientes secciones programadas" data-bs-toggle="tooltip" v-else>@{{ curso.alumnos }}</span>
            @if(user()->administrador())
                <span class="fw-bold" :data-bs-title="curso.ingresantes + ' ingresantes'" data-bs-toggle="tooltip" v-if="curso.ingresantes > 0"> 
                    <i class="pli-information ps-1"></i>
                </span>
            @endif
            </td>
            <!--td class="text-center fw-bold" {!! $clases->curso_filas !!}>@{{ curso.ingresantes }}</!--td-->
            <td {!! $clases->curso_filas !!}>
                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-title="Agregar sección" data-bs-toggle="tooltip" @click="agregarSeccion(curso)">
                    <i class="pli-add"></i>
                </button>
            </td>
            <td {!! $clases->seccion_filas !!}>
                <div v-if="!!seccion.curso_programado_id">
                    <a href="#" class="text-decoration-none fw-semibold" @click.prevent="modificarSeccion(seccion, curso)">
                        (@{{ seccion.seccion }}) @{{ seccion.nombre_docente ? seccion.nombre_docente : '— Sin docente —' }}
                    </a>
                    <span class="float-end text-muted">@{{ seccion.alumnos }}</span>
                </div>
                <div v-if="!!seccion.curso_programado_id && seccion.tipo != 'N'" class="mt-1">
                    <span class="badge bg-secondary" style="font-size: 10px" data-bs-title="Curso integrado (Hijo)" data-bs-toggle="tooltip" v-if="seccion.tipo == 'H'">Hijo</span>
                    <span class="badge bg-danger" style="font-size: 10px" data-bs-title="Curso integrado (Madre)" data-bs-toggle="tooltip" v-else-if="seccion.tipo == 'P' && es_madre()">Madre</span>
                    <span class="badge bg-info" style="font-size: 10px" data-bs-title="Curso integrado (Padre)" data-bs-toggle="tooltip" v-else-if="seccion.tipo == 'P'">Padre</span>
                </div>
            </td>
            <td {!! $clases->seccion_filas !!} class="text-center">
                <button type="button" class="btn btn-sm btn-outline-primary rounded-circle" data-bs-title="Integrar" data-bs-toggle="tooltip"
                        @click="integrarSeccion(seccion, curso, true)" v-if="seccion.tipo != 'H'">
                    <i class="psi-arrow-fork" style="font-size: 13px"></i>
                </button>
            </td>
            <td>
                <div v-if="!!grupo.curso_programado_grupo_id">
                    <a href="#" class="text-decoration-none" @click.prevent="modificarGrupo(grupo, seccion, curso)">
                        (@{{ grupo.grupo }}) @{{ grupo.nombre_docente ? grupo.nombre_docente : '— Sin docente —' }}
                    </a>
                    <span class="float-end text-muted">@{{ grupo.alumnos }}</span>
                </div>
            </td>
            <td class="text-center" {!! $clases->seccion_filas !!}>
                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-title="Agregar grupo" data-bs-toggle="tooltip" @click="agregarGrupo(seccion, curso)">
                    <i class="pli-add"></i>
                </button>
            </td>
        </tr>
    </template>
</template>
