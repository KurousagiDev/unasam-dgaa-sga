<div class="row">
    <h4>Mínimo número de estudiantes</h4>

    <h5>Directiva de implementación del semestre 2018-1, Art. 5.1 <b>C. 2, 3 y
            4.</b></h5>

    <p>Existe un número mínimo de alumnos que deben estar matriculados en una
        materia para que se aperture durante el semestre 2018-1

                                                <span data-original-title="{!! $texto_minimos  !!} "
                                                      data-toggle="tooltip" class="add-tooltip"
                                                      data-html="true"
                                                      data-placement="left">
                                                    <i class="ti-info-alt"></i>
                                                </span>
    </p>
</div>
<div class="row" v-if="inconsistencias.cursos_sin_numero_minimo.length > 0">
    <div class="col-md-12 pad-no table-responsive" style="padding-right: 15px !important">
        <table class="table table-condensed table-bordered">
            <thead>
            <tr>
                <th></th>
                <th>Curso</th>
                <th>Ciclo</th>
                <th>Sección</th>
                <th>Integrado</th>
                <th>Alumnos</th>
                <th>Mínimo</th>
            </tr>
            </thead>
            <tbody>
            <template v-for="curso in inconsistencias.cursos_sin_numero_minimo">
                <tr>
                    <td class="text-center">
                        <button class="btn btn-rounded btn-hover-primary btn-xs"
                                :class="{'btn-bordered-primary' : !curso.detalles_visible, 'btn-primary': curso.detalles_visible}"
                                v-on:click="curso.detalles_visible = !curso.detalles_visible">
                            <i class="fa fa-plus"></i>
                        </button>
                    </td>
                    <td>
                        <h5 style="font-size: 11px" class="pad-no mar-no">@{{ curso.curso }}
                            <small>@{{ curso.curso_id }}</small>
                        </h5>
                    </td>
                    <td class="text-center">@{{ curso.ciclo }}</td>
                    <td class="text-center">@{{ curso.seccion }}</td>
                    <td class="text-center">@{{ curso.tipito == 'I'?'Sí':'No' }}</td>
                    <td class="text-center">@{{ curso.alumnos }}</td>
                    <td class="text-center">
                        <span class="label label-bordered-danger"
                              style="font-size: 100%"
                              v-if="curso.alumnos_requeridos_minimos > curso.alumnos">@{{ curso.alumnos_requeridos_minimos }}</span>
                        <span class="label label-bordered-warning"
                              style="font-size: 100%" v-else
                              v-if="curso.alumnos_requeridos > curso.alumnos">
                            @{{ curso.alumnos_requeridos }}
                        </span>
                        <i class="fa fa-check text-success add-tooltip" data-toggle="tooltip"
                           data-original-title="Justificado"
                           v-show="curso.justificacion.length > 1"></i>
                    </td>
                </tr>
                <tr v-if="curso.detalles_visible">
                    <td colspan="7">
                        <div class="row">
                            <div class="col-xs-6">
                                <h5>Generales</h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-6">
                                <p>
                                    <b>Departamento: </b> @{{ curso.departamento }}
                                </p>
                            </div>
                            <div class="col-xs-6">
                                <p><b>Escuela(s): </b> @{{ curso.escuela }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12">
                                <p><b>Docente: </b>@{{ curso.docente }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-6">
                                <h5>Matriculados</h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-4">
                                <p>
                                    <b>@{{ curso.tipito == 'I'?'En el curso padre':'Total' }}
                                        : </b> @{{ curso.alumnos }}</p>
                            </div>
                            <div class="col-xs-4" v-if="curso.tipito == 'I'">
                                <p><b>En cursos
                                        hijos: </b> @{{ curso.alumnos - curso.matriculados }}
                                </p>
                            </div>
                            <div class="col-xs-4" v-if="curso.tipito == 'I'">
                                <p><b>Total: </b> @{{ curso.alumnos }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-6">
                                <h5>Estado</h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12">
                                <p v-if="curso.alumnos_requeridos_minimos > curso.alumnos">
                                    El curso no cumple con la norma.</p>

                                <p v-else
                                   v-if="curso.alumnos_requeridos > curso.alumnos">
                                    El curso solo cumpliría con la norma de
                                    estar inmerso en la VlGÉSIMA DISPOSICIÖN
                                    COMPLEMENTARIA de la Directiva de
                                    implementación de este semestre..</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <h5>Justificación</h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <textarea class="form-control" id="justificacion" name="justificacion"
                                              v-model="curso.justificacion"></textarea>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            </template>
            </tbody>
        </table>
    </div>
</div>
<div class="row" v-else>
    <div class="col-md-11">
        <div class="alert alert-success">
            <div class="media">
                <div class="media-left">
                                                        <span class="icon-wrap icon-wrap-xs icon-circle alert-icon">
                                                            <i class="fa fa-check icon-2x"></i></span>
                </div>
                <div class="media-body">
                    <h4 class="alert-title">
                        No presenta inconsistencias
                    </h4>

                    <p class="alert-message">
                        No se han encontrado inconsistencias
                        para este artículo de la directiva</p></div>
            </div>
        </div>
    </div>
</div>