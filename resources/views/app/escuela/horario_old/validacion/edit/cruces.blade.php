<div class="col-md-8">
    {{--
    <table class="table table-bordered table-condensed" style="font-size: 11px">
        <thead>
        <tr>
            <th>Estado</th>
            <th>Curso</th>
            <th>Código</th>
            <th>Ciclo</th>
            <th>Tipo</th>
            <th>Sección</th>
            <th>Cruces</th>
            <th>Alumnos</th>
            <th>Total</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="(index, cruce) in cruces_por_curso_ordenado">
            <td> <div class="icon-wrap icon-wrap-sm icon-circle bg-danger"
                      v-if="cruce.alumnos-cruce.cruces < cruce.alumnos_requeridos_minimos">
                    <i class="fa fa-remove"></i>
                </div>
                <div class="icon-wrap icon-wrap-sm icon-circle bg-warning"
                     v-else
                     v-if="cruce.alumnos-cruce.cruces < cruce.alumnos_requeridos">
                    <i class="fa fa-warning"></i>
                </div>
                <div class="icon-wrap icon-wrap-sm icon-circle bg-success"
                     v-if="cruce.alumnos-cruce.cruces >= cruce.alumnos_requeridos">
                    <i class="fa fa-check"></i>
                </div>
            </td>
            <td>@{{ cruce.curso }}</td>
            <td>@{{ cruce.curso_id }}</td>
            <td>@{{ cruce.ciclo }}</td>
            <td>@{{ cruce.tipo }}</td>
            <td>@{{ cruce.seccion }}</td>
            <td>@{{ cruce.cruces }}</td>
            <td>@{{ cruce.alumnos }}</td>
            <td>@{{ cruce.alumnos + cruce.cruces }}</td>
        </tr>
        </tbody>
    </table>
    --}}
    <div class="row">
        <div class="col-md-12">
            <h3>Horarios que ocasionan cierre de secciones</h3>
        </div>
    </div>
    <hr>
    <div class="row">
        <h4>Número de alumnos para aperturar un curso según el ciclo</h4>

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
    </div>
    <div class="nano" style="height: 500px">
        <div class="nano-content">
            <div class="list-group">
                <a href="#" class="list-group-item  list-item-sm"
                   v-on:click="muestraAlumnos(cruce)"
                   v-for="(index, cruce) in cruces_por_curso_ordenado">

                    <div class="media-left pos-rel" style="vertical-align: middle;">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-danger"
                             v-if="cruce.alumnos-cruce.cruces < cruce.alumnos_requeridos_minimos">
                            <i class="fa fa-remove"></i>
                        </div>
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-warning"
                             v-else
                             v-if="cruce.alumnos-cruce.cruces < cruce.alumnos_requeridos">
                            <i class="fa fa-warning"></i>
                        </div>
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-success"
                             v-if="cruce.alumnos-cruce.cruces >= cruce.alumnos_requeridos">
                            <i class="fa fa-check"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <div class="add-tooltip" data-toggle="tooltip"
                             style="float: right"
                             data-original-title="@{{cruce.cruces}} de @{{cruce.alumnos}} (@{{cruce.porcentaje_cruces}}%) alumnos tienen cruces de horario en este curso, por lo que su matrícula sería eliminada">
                            <span class="badge badge-primary">@{{cruce.porcentaje_cruces}}% de cruces</span>
                        </div>
                        <h5>@{{cruce.curso}}
                            <small>@{{cruce.curso_id}}</small>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        </h5>
                        <p>
                            Ciclo: <b>@{{cruce.ciclo}}</b>,
                            Curso: <b>@{{cruce.tipo=='O'?'Obligatorio':'Electivo'}}</b>,
                            Sección: <b>@{{cruce.seccion}}</b>
                    <span style="float: right !important;">
                        Se eliminarán <b>@{{ cruce.cruces }}
                            matrícula(s), </b> quedan <b>@{{ cruce.alumnos - cruce.cruces }} alumno(s).</b>
                    </span>
                        </p>


                    </div>
                </a>
            </div>
        </div>
    </div>

</div>
<div class="col-md-4">
    <div class="row">
        <div class="col-md-11 col-md-offset-1">
            <div class="form-group">
                <label for="ordenar_por" class="control-label">Ordenar
                    por: </label>
                <select class="form-control" id="ordenar_por"
                        v-model="ordenar_cruces_por">
                    <option value="porcentaje_cruces">Porcentaje de cruces
                    </option>
                    <option value="cruces">Número de cruces</option>
                    <option value="valor">Ciclo</option>
                    <option value="curso">Curso</option>
                    <option value="curso_id">Código</option>
                    <option value="tipo">Tipo de curso</option>
                    <option value="seccion">Sección</option>
                </select>
            </div>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="list-group">
            <div class="list-group-item">
                <div class="media-left pos-rel" style="vertical-align: middle">
                    <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                        <i class="fa fa-remove"></i>
                    </div>
                </div>
                <div class="media-body">
                    <h4>No permitido</h4>

                    <p>Este curso tiene demasiados cruces de horarios, lo que
                        ocasionaría que el curso se cierre afectando la
                        programación de carga.</p>
                </div>
            </div>
            <div class="list-group-item">
                <div class="media-left pos-rel" style="vertical-align: middle">
                    <div class="icon-wrap icon-wrap-sm icon-circle bg-warning">
                        <i class="fa fa-warning"></i>
                    </div>
                </div>
                <div class="media-body">
                    <h4>Precaución</h4>

                    <p>Este curso tiene cruces de horarios, por lo que podría
                        cerrarse de no estar inmerso en la VlGÉSIMA DISPOSICIÖN
                        COMPLEMENTARIA de la Directiva de implementación de este
                        semestre.</p>
                </div>
            </div>
            <div class="list-group-item">
                <div class="media-left pos-rel" style="vertical-align: middle">
                    <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                        <i class="fa fa-check"></i>
                    </div>
                </div>
                <div class="media-body">
                    <h4>Permitido</h4>

                    <p>Este curso tiene cruces de horarios, pero a pesar de eso
                        cumple con el número mínimo de estudiantes necesarios
                        para que se aperture el curso.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <h4>Cursos que se cerrarían: @{{ inconsistencias_cruces }}</h4>
    </div>
    <span class="label label-danger" v-if="inconsistencias_cruces>0">Debe corregir sus horarios</span>
    <span class="label label-success" v-else>Todo correcto</span>

</div>