<template v-for="(index, curso) in cursos | filterBy escuela in 'escuela.id'">
    <template v-if="index != 0" v-for="(index2, seccion) in curso.secciones">
        <tr v-for="(index3, grupo) in seccion.grupos">
            <td class="text-thin text-center" {!! $clases->curso_filas !!}>
                <h5 class="mar-no" style="font-size: 12px">
                    @{{ index + 1 }} <br>
                    <small class="text-muted">@{{ curso.escuela.abreviatura }}</small>
                </h5>
            </td>
            <td class="text-bold row" style="padding: 5px 5px;" {!! $clases->curso_filas !!}>
                <div class="col-xs-12 pad-no">
                    @{{ curso.nombre }}
                </div>
                <div class="col-xs-6 pad-no text-thin"> @{{ curso.curricula }} - @{{ curso.codigo }}</div>
                <div class="col-xs-6 pad-no text-right">
                    <div class="badge badge-info" v-if="curso.tiene_prioridad"> Currícula vigente </div>
                    <div class="badge badge-default"> @{{ curso.ciclo_romano }} </div>
                </div>
            </td>
            <td class="text-center" {!! $clases->curso_filas !!}>@{{ curso.horas_teoria }}</td>
            <td class="text-center" {!! $clases->curso_filas !!}>
                @{{ curso.horas_practica }}@{{ (curso.horas_reales == curso.horas_practica || curso.horas_reales == null)? '' : ('(' + (curso.horas_reales) + ')') }}
            </td>
            <td class="text-center" {!! $clases->curso_filas !!}>@{{ curso.creditos }}</td>
            <td {!! $clases->curso_filas !!} class="text-center">
                <div class="text-danger" data-original-title="Sin alumnos" data-toggle="tooltip" v-if="curso.alumnos == 0">@{{ curso.alumnos }}</div>
                <div class="text-danger" data-original-title="Sin secciones programadas" data-toggle="tooltip" v-if="curso.alumnos != 0 && curso.secciones.length == 0">@{{ curso.alumnos }}</div>
                <template v-if="curso.alumnos != 0 && curso.secciones.length != 0">
                    <div class="text-success text-bold" data-original-title="Suficientes secciones programadas" data-toggle="tooltip"
                         v-if="curso.alumnos <= curso.secciones.length * 40"> @{{ curso.alumnos }} </div>
                    <div class="text-warning text-bold" data-original-title="No hay suficientes secciones programadas" data-toggle="tooltip"
                         v-if="curso.alumnos > curso.secciones.length * 40">@{{ curso.alumnos }}</div>
                </template>

            </td>
            <td class="text-center text-bold" {!! $clases->curso_filas !!}>
                @{{curso.ingresantes}}
            </td>
            <td {!! $clases->curso_filas !!}>
                <button class="btn btn-hover-primary btn-default btn-xs btn-icon add-tooltip"
                        data-original-title="Agregar sección" data-toggle="tooltip"
                        @click="agregarSeccion(curso)">
                    <i class="fa fa-plus"></i>
                </button>
            </td>
            <td {!! $clases->seccion_filas !!} class="row">
                <div v-if="!!seccion.curso_programado_id" class="col-xs-12 pad-no">
                    <a href="#" class="text-semibold btn-link"
                       @click.prevent="modificarSeccion(seccion, curso)">
                        (@{{ seccion.seccion }}) @{{ seccion.nombre_docente ? seccion.nombre_docente : ' -- Sin docente -- ' }}
                    </a>

                    <span style="float: right" class="text-thin">@{{ seccion.alumnos }}</span>
                </div>
                <div v-if="!!seccion.curso_programado_id && seccion.tipo != 'N'" class="col-xs-6 pad-no text-thin" style="margin-top: 5px">
                    <div class="label label-default" style="font-size: 10px !important"
                         data-original-title="Curso integrado (Hijo)" data-toggle="tooltip" v-if="seccion.tipo == 'H'">Hijo</div>
                    <template v-if="seccion.tipo == 'P'">
                        <div class="label label-pink" style="font-size: 10px !important"
                             data-original-title="Curso integrado (Madre)" data-toggle="tooltip" v-if="es_madre()">Madre</div>
                        <div class="label label-info" style="font-size: 10px !important"
                             data-original-title="Curso integrado (Padre)" data-toggle="tooltip" v-else>Padre</div>
                    </template>
                </div>
            </td>
            <td {!! $clases->seccion_filas !!} class="text-center">
                <button class="btn btn-default btn-hover-primary btn-circle btn-xs"
                        data-original-title="Integrar" data-toggle="tooltip"
                        v-on:click="integrarSeccion(seccion, curso, true)"
                        v-if="seccion.tipo != 'H'">
                    <i class="psi-arrow-fork" style="font-size: 13px"></i>
                </button>
            </td>
            <td class="row">
                <div class="col-xs-12 pad-no"  v-if="!!grupo.curso_programado_grupo_id">
                    <a href="#" class="btn-link"
                       @click="modificarGrupo(grupo, seccion, curso)">
                        (@{{ grupo.grupo }}) @{{ grupo.nombre_docente ? grupo.nombre_docente : ' -- Sin docente -- ' }} </a>
                    <span style="float: right" class="text-thin">@{{ grupo.alumnos }}</span>
                </div>
            </td>
            <td class="text-center" {!! $clases->seccion_filas !!}>
                <button class="btn btn-hover-primary btn-default btn-xs btn-icon add-tooltip"
                        data-original-title="Agregar grupo" data-toggle="tooltip"
                        @click="agregarGrupo(seccion, curso)">
                    <i class="fa fa-plus"></i>
                </button>
            </td>
        </tr>
    </template>
</template>
