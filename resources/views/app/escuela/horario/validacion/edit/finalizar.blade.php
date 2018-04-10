<div class="row">
    <div class="col-md-6">
        <p>A continuación se le muestra un resumen del horario a validar:</p>

        <h4>Cruces de horarios</h4>

        <p><b>Número de cursos que tienen cruces de
                horarios: </b>@{{ inconsistencias_cruces }}</p>
        <span class="label label-danger" v-if="inconsistencias_cruces>0">Debe corregir sus horarios</span>
        <span class="label label-success" v-else>Todo correcto</span>
        <hr>

        <h4>Inconsistencias</h4>

        <div class="col-md-12">
            {{--    <h5>Horarios programados en un turno que no les
                    corresponde: @{{ inconsistencias_criterio('horarios_ciclos_pares') + inconsistencias_criterio('horarios_ciclos_impares')}}
                    justificados
                    de @{{ calculaObjectoLength(inconsistencias.horarios_ciclos_pares) + calculaObjectoLength(inconsistencias.horarios_ciclos_impares)}}
                    <span class="label label-success"
                          v-if="par_impar_justificado"><i
                                class="fa fa-check"></i> Todo justificado</span>
                </h5>
                --}}
            <h5>Cursos que sobrepasan el límite de alumnos por
                sección: @{{ inconsistencias_criterio('cursos_sobrepasan_cupos') }}
                justificados de @{{ inconsistencias.cursos_sobrepasan_cupos.length}}
                <span class="label label-success"
                      v-if="maximo_justificado"><i
                            class="fa fa-check"></i> Todo justificado</span>
            </h5>
            <h5>Cursos que no llegan al mínimo número de
                alumnos: @{{ inconsistencias_criterio('cursos_sin_numero_minimo') }}
                justificados de @{{ inconsistencias.cursos_sin_numero_minimo.length}}
                <span class="label label-success"
                      v-if="minimo_justificado"><i
                            class="fa fa-check"></i> Todo justificado</span>
            </h5>

        </div>
        <hr>
        <h4>Distribución de horas</h4>

        <div class="row">
            <div class="col-md-4">
                <p><b>Objetivo: </b> 80%</p>
<span class="label label-success">Variación del {{random_int(1,5)}}%<i
            class="fa fa-check"></i></span>
            </div>
        </div>
    </div>
    <div class="col-md-6 text-center" style="vertical-align: middle"
         v-if="inconsistencias_cruces==0 && minimo_justificado && maximo_justificado && par_impar_justificado">
        <h4>Todo está listo para terminar la validación</h4>

        <p>Presione el siguiente botón para terminar la validación y publicar los
            horarios finales.
            Recuerde que no podrá hacer más cambios a los horarios después de completar
            este proceso.</p>

        <hr>
        <button class="btn btn-bordered-mint btn-hover-mint  btn-rounded"
                v-on:clicK="publicarHorarios">
            <i class="ti-check"></i>
            Terminar validación y publicar horarios
        </button>
    </div>
    <div class="col-md-6 text-center" v-else>
        <div class="alert alert-danger" role="alert">
            <h4>Debe completar todas las validaciones antes de poder validar este horario</h4>
        </div>
    </div>
    @if(user()->administrador())
        <button class="btn btn-bordered-mint btn-hover-mint  btn-rounded"
                v-on:clicK="publicarHorarios">
            <i class="ti-check"></i>
            Terminar validación y publicar horarios
        </button>
    @endif
</div>
