<div class="row">
    <h4>Horarios programados en un turno que no corresponde</h4>

    <h5>Directiva de implementación del semestre 2018-1, Art. 6.5 <b>F.</b></h5>

    <p>Con la finalidad de evitar el cruce de las horas de clases de
        los
        estudiantes, se programarán los horarios de los <b>ciclos impares en el
            turno de mañana</b> y de los <b>ciclos pares en el turno de
            tarde.</b></p>
</div>
<div class="row">
    <div class="col-md-6">
        <h5>Ciclos pares</h5>
    </div>
    <div class="col-md-6">
        <h5>Ciclos impares</h5>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="panel-group accordion" id="accordion" v-show="inconsistencias.horarios_ciclos_pares.length > 0">
            <div class="panel panel-bordered-primary"
                 v-for="(key, horario) in inconsistencias.horarios_ciclos_pares">

                <div class="panel-heading">
                    <h3 class="panel-title">
                        <span class="panel-control" style="font-size: 13px">
                            <span class="label label-bordered-danger">
                                @{{ horario.length }} @{{ horario.length == 1?'problema':'problemas' }}
                            </span>
                        </span>
                        <a data-parent="#accordion" data-toggle="collapse"
                           :href="'#collapse'+key" aria-expanded="true"
                           class="">
                            Ciclo @{{ horario[0].ciclo }}
                        </a>
                    </h3>
                </div>

                <div class="panel-collapse collapse"
                     :class="{'in' :  $index == 0}"
                     :id="'collapse'+key" aria-expanded="true" style="">
                    <div class="panel-body pad-no">
                        <ul class="list-group">
                            <li class="list-group-item list-item-sm"
                                v-for="hora in horario">
                                <h5>@{{ hora.curso }}
                                    <small>@{{ hora.curso_id }}</small>
                                         <span class="badge badge-primary pull-right">
                                       @{{ hora.seccion }} - @{{ hora.grupo }}
                                             (@{{ hora.tipo_hora }})
                                    </span>
                                    <i style="padding: 1px;"
                                       data-toggle="tooltip"
                                       data-html="true"
                                       data-placement="right"
                                       :data-original-title="'<span style=\'white-space: nowrap\'>Sección: ' + hora.seccion + ', Grupo: '
                                                                               + hora.grupo + '</span><br> ' + hora.tipos +
                                                                               '<br>' + hora.docente"
                                       class="ti-help text-light icon-circle bg-dark">
                                    </i>
                                    <i class="fa fa-check text-success add-tooltip" data-toggle="tooltip"
                                       data-original-title="Justificado"
                                       v-show="hora.justificacion.length > 1"></i>
                                </h5>
                                <p>@{{ hora.horas }} hora(s) programadas en el
                                    turno incorrecto</p>
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5>Justificación</h5>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                    <textarea class="form-control" id="justificacion" name="justificacion"
                                              v-model="hora.justificacion"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="alert alert-success">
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
    <div class="col-md-6">
        <div class="panel-group accordion" id="accordion2" v-show="inconsistencias.horarios_ciclos_impares.length > 0">
            <div class="panel panel-bordered-mint"
                 v-for="(key, horario) in inconsistencias.horarios_ciclos_impares">

                <div class="panel-heading">
                    <h3 class="panel-title">
                        <span class="panel-control" style="font-size: 13px">
                            <span class="label label-bordered-danger">
                                @{{ horario.length }} @{{ horario.length == 1?'problema':'problemas' }}
                            </span>
                        </span>
                        <a data-parent="#accordion2" data-toggle="collapse"
                           :href="'#collapse'+key" aria-expanded="true"
                           class="">
                            Ciclo @{{ horario[0].ciclo }}
                        </a>
                    </h3>
                </div>

                <div class="panel-collapse collapse"
                     :id="'collapse'+key" aria-expanded="true" style="">
                    <div class="panel-body pad-no">
                        <ul class="list-group">
                            <li class="list-group-item list-item-sm"
                                v-for="hora in horario">
                                <h5>@{{ hora.curso }}
                                    <small>@{{ hora.curso_id }}</small>
                                         <span class="badge badge-mint pull-right">
                                       @{{ hora.seccion }} - @{{ hora.grupo }}
                                             (@{{ hora.tipo_hora }})
                                    </span>
                                    <i style="padding: 1px;"
                                       data-toggle="tooltip"
                                       data-html="true"
                                       data-placement="right"
                                       :data-original-title="'<span style=\'white-space: nowrap\'>Sección: ' + hora.seccion + ', Grupo: '
                                                                               + hora.grupo + '</span><br> ' + hora.tipos +
                                                                               '<br>' + hora.docente"
                                       class="ti-help text-light icon-circle bg-dark">
                                        <i class="fa fa-check text-success add-tooltip" data-toggle="tooltip"
                                           data-original-title="Justificado"
                                           v-show="hora.justificacion.length > 1"></i>
                                    </i>
                                </h5>
                                <p>@{{ hora.horas }} hora(s) programadas en el
                                    turno incorrecto</p>
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5>Justificación</h5>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                    <textarea class="form-control" id="justificacion" name="justificacion"
                                              v-model="hora.justificacion"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="alert alert-success">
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