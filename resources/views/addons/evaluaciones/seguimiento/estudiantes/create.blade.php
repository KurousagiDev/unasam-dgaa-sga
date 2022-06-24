@extends('layout.principal')
{{-- Titulo --}}
@section('title')
    <h2 class="page-header text-overflow">Encuesta</h2>
    <p class="text-light">ENCUESTA DIRIGIDA A DOCENTES</p>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">CUESTIONARIO PARA ESTUDIANTES</h3>
                </div>
                <form action="/evaluaciones/seguimiento/estudiantes" method="POST" id="form1" @submit.prevent="validar">
                    {{ csrf_field() }}
                    <div class="panel-body" id="panel" data-target="#panel">
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-thin text-lg">
                                    INSTRUCCIONES
                                </p>
                                <p>

                                    Estimados estudiantes, con el propósito de recabar información que permitirá realizar un proceso de seguimiento eficaz a favor
                                    de vuestra formación, sírvanse llenar el presente formulario consignando datos reales. Agradecemos el llenado responsable de la
                                    presente encuesta, siendo bastante significativa sus respuestas. Gracias

                                </p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <b>1. ¿Cómo describes la relación con tus docentes?</b>
                            </div>
                            <div class="col-md-6">
                                <b>2. ¿Cómo describes la relación con tus compañeros(as)?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="descripcion_docentes" id="descripcion_docentes" v-model="descripcion_docentes" class="form-control" required>
                                        <option value="muy_cordial">Muy cordial</option>
                                        <option value="poco_cordial">Poco cordial</option>
                                        <option value="indiferente">Indiferente</option>
                                        <option value="poco_agresivo">Poco agresivo</option>
                                        <option value="muy_agresivo">Muy agresivo</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="relacion_companieros" id="relacion_companieros" v-model="relacion_companieros" class="form-control" required>
                                        <option value="muy_cordial">Muy cordial</option>
                                        <option value="poco_cordial">Poco cordial</option>
                                        <option value="indiferente">Indiferente</option>
                                        <option value="poco_agresivo">Poco agresivo</option>
                                        <option value="muy_agresivo">Muy agresivo</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <b>3. ¿Consideras que las actividades recreativas son esenciales en tu vida universitaria?</b>
                            </div>
                            <div class="col-md-6">
                                <b>4. ¿Qué actividad recreativa te gustaría practicar en la universidad? Hasta 3 opciones</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="actividad_recreativa" id="actividad_recreativa" v-model="actividad_recreativa" class="form-control" required>
                                        <option value="no">No</option>
                                        <option value="si">Sí</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-xs-6">
                                        <div class="checkbox">
                                            <input id="futbol" class="magic-checkbox" type="checkbox" value="1"
                                                   v-model="futbol" name="futbol">
                                            <label for="futbol">Fútbol</label>
                                        </div>
                                        <div class="checkbox">
                                            <input id="caminatas" class="magic-checkbox" type="checkbox" value="1"
                                                   v-model="caminatas" name="caminatas">
                                            <label for="caminatas">Caminatas (trekking)</label>
                                        </div>
                                        <div class="checkbox">
                                            <input id="baile" class="magic-checkbox" type="checkbox" value="1"
                                                   v-model="baile" name="baile">
                                            <label for="baile">Baile</label>
                                        </div>
                                        <div class="checkbox">
                                            <input id="ajedrez" class="magic-checkbox" type="checkbox" value="1"
                                                   v-model="ajedrez" name="ajedrez">
                                            <label for="ajedrez">Ajedrez</label>
                                        </div>
                                    </div>
                                    <div class="col-xs-6">
                                        <div class="checkbox">
                                            <input id="voley" class="magic-checkbox" type="checkbox" value="1"
                                                   v-model="voley" name="voley">
                                            <label for="voley">Vóley</label>
                                        </div>
                                        <div class="checkbox">
                                            <input id="deportes_extremos" class="magic-checkbox" type="checkbox" value="1"
                                                   v-model="deportes_extremos" name="deportes_extremos">
                                            <label for="deportes_extremos">Deportes extremos</label>
                                        </div>
                                        <div class="checkbox">
                                            <input id="gimnasio" class="magic-checkbox" type="checkbox" value="1"
                                                   v-model="gimnasio" name="gimnasio">
                                            <label for="gimnasio">Gimnasio</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <b>5.	¿Cuántas horas diarias le asignas a tu aprendizaje individual y grupal?</b>
                            </div>
                            <div class="col-md-6">
                                <b>6.	¿Crees que elegiste la carrera ideal?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="horas_aprendizaje" id="horas_aprendizaje" v-model="horas_aprendizaje" class="form-control" required>
                                        <option value="1_2_horas">De 1 a 2 horas</option>
                                        <option value="2_4_horas">De 2 a 4 horas</option>
                                        <option value="4_a_mas">De 4 a más horas</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="carrera_ideal" id="carrera_ideal" v-model="carrera_ideal" class="form-control" required>
                                        <option :value="0">No</option>
                                        <option :value="1">Sí</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <b>7.	¿Quién financia tus gastos universitarios (incluye transporte, alimentación, vivienda)?</b>
                            </div>
                            <div class="col-md-6">
                                <b>8.	¿Usted trabaja?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="financia_gastos" id="financia_gastos" v-model="financia_gastos" class="form-control" required>
                                        <option value="mis_padres">Mis padres</option>
                                        <option value="mis_padres_y_yo">Mis padres y yo</option>
                                        <option value="solo_yo">Solo yo</option>
                                        <option value="beca_universitaria">Beca universtaria</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="trabaja" id="trabaja" v-model="trabaja" class="form-control" required>
                                        <option :value="0">No</option>
                                        <option :value="1">Sí</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <b>9.	¿Usted vive solo?</b>
                            </div>
                            <div class="col-md-6">
                                <b>10.	¿Cómo describes tu salud emocional actualmente?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="vive_solo" id="vive_solo" v-model="vive_solo" class="form-control" required>
                                        <option :value="0">No</option>
                                        <option :value="1">Sí</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="salud_emocional" id="salud_emocional" v-model="salud_emocional" class="form-control" required>
                                        <option value="estable_y_saludable">Estable y saludable</option>
                                        <option value="conflictiva">Conflictiva</option>
                                        <option value="estresada">Estresada, preocupada</option>
                                        <option value="desmotivada">Desmotivada</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <b>11.	Si presentas alguna dificultad en tu salud emocional, ¿Cuál crees que es el motivo o causante más recurrente?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <select name="dificultad_emocional" id="dificultad_emocional" v-model="dificultad_emocional" class="form-control">
                                        <option value="ninguno">Ninguno</option>
                                        <option value="discusion_padres">Discusión con los padres</option>
                                        <option value="problemas_economicos">Problemas económicos</option>
                                        <option value="problemas_pareja">Problemas con mi pareja</option>
                                        <option value="problemas_psicologicos">Problemas psicológicos (ansiedad, depresión, estrés)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <b>12.	¿Cuáles crees que son los motivos por los que abandonarías la carrera profesional? (Marcar las opciones que considere necesarias)</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="checkbox">
                                        <input id="problemas_familiares" class="magic-checkbox" type="checkbox" value="1"
                                               v-model="problemas_familiares" name="problemas_familiares">
                                        <label for="problemas_familiares">Problemas familiares</label>
                                    </div>
                                    <div class="checkbox">
                                        <input id="problemas_economicos" class="magic-checkbox" type="checkbox" value="1"
                                               v-model="problemas_economicos" name="problemas_economicos">
                                        <label for="problemas_economicos">Problemas económicos</label>
                                    </div>
                                    <div class="checkbox">
                                        <input id="deficit_aprendizaje" class="magic-checkbox" type="checkbox" value="1"
                                               v-model="deficit_aprendizaje" name="deficit_aprendizaje">
                                        <label for="deficit_aprendizaje">Déficits de aprendizaje</label>
                                    </div>
                                    <div class="checkbox">
                                        <input id="desempenio_docente" class="magic-checkbox" type="checkbox" value="1"
                                               v-model="desempenio_docente" name="desempenio_docente">
                                        <label for="desempenio_docente">Desempeño del docente</label>
                                    </div>
                                    <div class="checkbox">
                                        <input id="falta_vocacion" class="magic-checkbox" type="checkbox" value="1"
                                               v-model="falta_vocacion" name="falta_vocacion">
                                        <label for="falta_vocacion">Falta de vocación</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <b>13.	¿Te sientes estresado o ansioso al estudiar? ¿Cuál crees que es la razón?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <select name="tiene_estres" id="tiene_estres" v-model="tiene_estres" class="form-control" required>
                                        <option value="ninguno">Ninguno</option>
                                        <option value="ensenianza_docente">Enseñanza del docente</option>
                                        <option value="falta_tiempo">Falta de tiempo</option>
                                        <option value="economia">Economía</option>
                                        <option value="falta_conocimiento">Falta de conocimiento</option>
                                        <option value="vocacion">Vocación</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="panel-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button @click="validar"
                                    class="btn btn-bordered-primary btn-hover-primary pull-right">
                                <i class="ti-save"></i> Guardar mi respuesta
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !important;
        }

        .breadcrumb {
            padding: 0;
            margin: 0;
        }

        input.labelauty+label {
            display: block !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            ready: function() {
                $("#panel").niftyOverlay();
            },
            data: {
                descripcion_docentes: '{{ $guardado->descripcion_docentes ?: "indiferente" }}',
                relacion_companieros: '{{ $guardado->relacion_companieros ?: "indiferente" }}',
                actividad_recreativa: '{{ $guardado->actividad_recreativa ?: "no" }}',
                horas_aprendizaje: '{{ $guardado->horas_aprendizaje ?: "1_2_horas" }}',
                financia_gastos: '{{ $guardado->financia_gastos ?: "mis_padres" }}',
                salud_emocional: '{{ $guardado->salud_emocional ?: "estable_y_saludable" }}',
                dificultad_emocional: '{{ $guardado->dificultad_emocional ?: "ninguno" }}',
                tiene_estres: '{{ $guardado->tiene_estres ?: "ninguno" }}',

                futbol: '{{ $guardado->futbol ? ($guardado->futbol == 1?true:false) : false }}',
                voley: '{{ $guardado->voley ? ($guardado->voley == 1?true:false) : false }}',
                caminatas: '{{ $guardado->caminatas ? ($guardado->caminatas == 1?true:false) : false }}',
                deportes_extremos: '{{ $guardado->deportes_extremos ? ($guardado->deportes_extremos == 1?true:false) : false }}',
                baile: '{{ $guardado->baile ? ($guardado->baile == 1?true:false) : false }}',
                gimnasio: '{{ $guardado->gimnasio ? ($guardado->gimnasio == 1?true:false) : false }}',
                ajedrez: '{{ $guardado->ajedrez ? ($guardado->ajedrez == 1?true:false) : false }}',

                problemas_familiares: '{{ $guardado->problemas_familiares ? ($guardado->problemas_familiares == 1?true:false) : false }}',
                problemas_economicos: '{{ $guardado->problemas_economicos ? ($guardado->problemas_economicos == 1?true:false) : false }}',
                deficit_aprendizaje: '{{ $guardado->deficit_aprendizaje ? ($guardado->deficit_aprendizaje == 1?true:false) : false }}',
                desempenio_docente: '{{ $guardado->desempenio_docente ? ($guardado->desempenio_docente == 1?true:false) : false }}',
                falta_vocacion: '{{ $guardado->falta_vocacion ? ($guardado->falta_vocacion == 1?true:false) : false }}',

                carrera_ideal: '{{ $guardado->carrera_ideal ? ($guardado->carrera_ideal?1:0) : 0 }}',

                trabaja: '{{ $guardado->trabaja ? ($guardado->trabaja?1:0) : 0 }}',
                vive_solo: '{{ $guardado->vive_solo ? ($guardado->vive_solo?1:0) : 0 }}'
            },
            methods: {
                validar: function() {
                  /*  if (this.principales_preocupaciones.length > 2) {
                        $.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'Debe seleccionar como máximo 2 opciones en la pregunta 7',
                            closeBtn: true,
                            timer: 3000
                        });
                        return;
                    }
                    if (this.medidas_retorno.length > 2) {
                        $.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'Debe seleccionar como máximo 2 opciones en la pregunta 8',
                            closeBtn: true,
                            timer: 3000
                        });
                        return;
                    }
*/
                    $('#form1').submit();
                }
            }
        });
    </script>
@endsection
