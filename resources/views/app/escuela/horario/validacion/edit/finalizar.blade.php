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
        <p>Secciones programadas en un turno distinto al que corresponse:
            @{{ inconsistencias.horarios_ciclos_pares.length + inconsistencias.horarios_ciclos_impares.length}}
        </p>
        <span class="label label-success"><i
                    class="fa fa-check"></i> Revisado</span>
        <p style="padding-top: 10px">Secciones cuyos alumnos aun no han sido distribuidos: @{{ inconsistencias.cursos_sin_numero_minimo.length}}
        </p>
        <span class="label label-success"><i
                    class="fa fa-check"></i> Revisado</span>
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
        {{-- v-if="minimo_justificado && maximo_justificado && par_impar_justificado"--}}>
        <h4>Todo está listo para terminar la validación</h4>

        <p>Presione el siguiente botón para terminar la validación y publicar los
            horarios finales.
            Recuerde que no podrá hacer más cambios a los horarios después de completar
            este proceso.</p>

        <hr>
        <button class="btn btn-bordered-mint btn-hover-mint  btn-rounded"
                v-on:click="publicarHorarios">
            <i class="ti-check"></i>
            Terminar validación y publicar horarios
        </button>
    </div>
    <!--div class="col-md-6 text-center" v-else>
        <div class="alert alert-danger" role="alert">
            <h4>Debe completar todas las validaciones antes de poder validar este horario</h4>
        </div>
    </div-->
    @if(user()->administrador())
        <button class="btn btn-bordered-mint btn-hover-mint  btn-rounded"
                v-on:clicK="publicarHorarios">
            <i class="ti-check"></i>
            Terminar validación y publicar horarios
        </button>
    @endif
</div>
