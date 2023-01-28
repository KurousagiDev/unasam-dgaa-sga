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
                <form action="/evaluaciones/seguimiento/ingresantes" method="POST" id="form1" @submit.prevent="validar">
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
                            <div class="col-md-3">
                                <b>1. ¿Trabajas?</b>
                            </div>
                            <div class="col-md-9" v-show="trabaja == 'si'">
                                <b>2. En caso de trabajar</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <select name="trabaja" id="trabaja" v-model="trabaja" class="form-control" required>
                                        <option value="si">Sí estoy trabajando</option>
                                        <option value="no_y_estoy_buscando">No estoy trabajando, pero estoy buscando</option>
                                        <option value="no_y_no_estoy_buscando">No estoy trabajando y no estoy buscando</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group" v-show="trabaja == 'si'">
                                    <label for="recibe_pago">¿Recibes pago por tu trabajo?</label>
                                    <select name="recibe_pago" id="recibe_pago" v-model="recibe_pago" class="form-control">
                                        <option :value="0">No</option>
                                        <option :value="1">Sí</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group" v-show="trabaja == 'si'">
                                    <label for="empleo_formal">¿Se trata de un empleo formal?</label>
                                    <select name="empleo_formal" id="empleo_formal" v-model="empleo_formal" class="form-control">
                                        <option :value="0">No</option>
                                        <option :value="1">Sí</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group" v-show="trabaja == 'si'">
                                    <label for="horas_trabajo_semana">¿Cuántas horas por semana trabajas?</label>
                                    <select name="horas_trabajo_semana" id="horas_trabajo_semana" v-model="horas_trabajo_semana" class="form-control">
                                        <option value="hasta_10">Hasta 10 horas</option>
                                        <option value="entre_11_y_21">Entre 11 y 21 horas</option>
                                        <option value="mas_de_21">Más de 21 horas</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <b>3. ¿Tienes personas a cargo?</b>
                            </div>
                            <div class="col-md-9" v-if="tiene_personas_cargo == 1">
                                <b>4. En el caso de tener personas a cargo</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <select name="tiene_personas_cargo" id="tiene_personas_cargo" v-model="tiene_personas_cargo" class="form-control" required>
                                        <option :value="0">No</option>
                                        <option :value="1">Sí</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-9" v-show="tiene_personas_cargo == 1">
                                <div class="row">
                                    <div class="col-xs-2">
                                        <label>Hijos</label>
                                        <input min="0" type="number" class="form-control" v-model="hijos" name="hijos">
                                    </div>
                                    <div class="col-xs-2">
                                        <label>Padres</label>
                                        <input min="0" type="number" class="form-control" v-model="padres" name="padres">
                                    </div>
                                    <div class="col-xs-2">
                                        <label>Abuelos</label>
                                        <input min="0" type="number" class="form-control" v-model="abuelos" name="abuelos">
                                    </div>
                                    <div class="col-xs-2">
                                        <label>Hermanos</label>
                                        <input min="0"type="number" class="form-control" v-model="hermanos" name="hermanos">
                                    </div>
                                    <div class="col-xs-2">
                                        <label>Otros</label>
                                        <input min="0" type="number" class="form-control" v-model="otros" name="otros">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <b>5. ¿Crees que elegiste la carrera ideal?</b>
                            </div>
                            <div class="col-md-6">
                                <b>6. ¿Cuál fue el motivo principal ¿Por qué elegiste estudiar esta carrera?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="carrera_ideal" id="carrera_ideal" v-model="carrera_ideal" class="form-control" required>
                                        <option :value="0">No</option>
                                        <option :value="1">Sí</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                @foreach ($opciones->where('grupo', 1) as $key => $o)
                                    <div class="checkbox">
                                        <input id="motivos_carrera{{ $o->id }}" class="magic-checkbox" type="checkbox"
                                               :value="{{ $o->id }}"
                                               v-model="motivos_carrera" name="motivos_carrera[]">
                                        <label for="motivos_carrera{{ $o->id }}">{{ utf8_encode($o->nombre) }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <b>7. ¿Por qué elegiste esta Universidad para realizar tus estudios?</b>
                            </div>
                            <div class="col-md-6">
                                <b>8. ¿Sobre qué aspectos crees que la universidad debería brindar instancias de apoyo a los/las estudiantes a lo largo del primer
                                    año de estudio?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                @foreach ($opciones->where('grupo', 2) as $key => $o)
                                    <div class="checkbox">
                                        <input id="motivos_universidad{{ $o->id }}" class="magic-checkbox" type="checkbox"
                                               :value="{{ $o->id }}"
                                               v-model="motivos_universidad" name="motivos_universidad[]">
                                        <label for="motivos_universidad{{ $o->id }}">{{ utf8_encode($o->nombre) }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                @foreach ($opciones->where('grupo', 3) as $key => $o)
                                    <div class="checkbox">
                                        <input id="aspectos_apoyo{{ $o->id }}" class="magic-checkbox" type="checkbox"
                                               :value="{{ $o->id }}"
                                               v-model="aspectos_apoyo" name="aspectos_apoyo[]">
                                        <label for="aspectos_apoyo{{ $o->id }}">{{ utf8_encode($o->nombre) }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <b>9. De las siguientes cualidades ¿en qué medida te sientes identificado con ellas?</b>
                            </div>
                            <div class="col-md-6">
                                <b>10. De las siguientes habilidades ¿en qué medida crees que las posees?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-bordered table-condensed">
                                    <tbody>
                                        @foreach ($cualidades as $cualidad)
                                            <tr>
                                                <td>{{ ucfirst($cualidad) }}</td>
                                                <td>
                                                    <input required id="{{ $cualidad }}_nada" class="magic-radio" type="radio" value="nada"
                                                           v-model="{{ $cualidad }}" name="{{ $cualidad }}">
                                                    <label for="{{ $cualidad }}_nada">Nada</label>
                                                </td>
                                                <td>
                                                    <input required id="{{ $cualidad }}_algo" class="magic-radio" type="radio" value="algo"
                                                           v-model="{{ $cualidad }}" name="{{ $cualidad }}">
                                                    <label for="{{ $cualidad }}_algo">Algo</label>
                                                </td>
                                                <td>
                                                    <input required id="{{ $cualidad }}_medio" class="magic-radio" type="radio" value="medio"
                                                           v-model="{{ $cualidad }}" name="{{ $cualidad }}">
                                                    <label for="{{ $cualidad }}_medio">Medio</label>
                                                </td>
                                                <td>
                                                    <input required id="{{ $cualidad }}_mucho" class="magic-radio" type="radio" value="mucho"
                                                           v-model="{{ $cualidad }}" name="{{ $cualidad }}">
                                                    <label for="{{ $cualidad }}_mucho">Mucho</label>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-bordered table-condensed">
                                    <tbody>
                                        @foreach ($habilidades as $habilidad)
                                            <tr>
                                                <td>{{ ucfirst($habilidad['nombre']) }}</td>
                                                <td>
                                                    <input required id="{{ $habilidad['codigo'] }}_nada" class="magic-radio" type="radio" value="nada"
                                                           v-model="{{ $habilidad['codigo'] }}" name="{{ $habilidad['codigo'] }}">
                                                    <label for="{{ $habilidad['codigo'] }}_nada">Nada</label>
                                                </td>
                                                <td>
                                                    <input required id="{{ $habilidad['codigo'] }}_algo" class="magic-radio" type="radio" value="algo"
                                                           v-model="{{ $habilidad['codigo'] }}" name="{{ $habilidad['codigo'] }}">
                                                    <label for="{{ $habilidad['codigo'] }}_algo">Algo</label>
                                                </td>
                                                <td>
                                                    <input required id="{{ $habilidad['codigo'] }}_medio" class="magic-radio" type="radio" value="medio"
                                                           v-model="{{ $habilidad['codigo'] }}" name="{{ $habilidad['codigo'] }}">
                                                    <label for="{{ $habilidad['codigo'] }}_medio">Medio</label>
                                                </td>
                                                <td>
                                                    <input required id="{{ $habilidad['codigo'] }}_mucho" class="magic-radio" type="radio" value="mucho"
                                                           v-model="{{ $habilidad['codigo'] }}" name="{{ $habilidad['codigo'] }}">
                                                    <label for="{{ $habilidad['codigo'] }}_mucho">Mucho</label>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <b>11. De las siguientes actitudes, indica las que crees que mejor te representan</b>
                            </div>
                            <div class="col-md-6">
                                <b>12. Horas de trabajo global que piensas dedicar semanalmente a los estudios universitarios</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                @foreach ($opciones->where('grupo', 4) as $key => $o)
                                    <div class="checkbox">
                                        <input id="actitudes{{ $o->id }}" class="magic-checkbox" type="checkbox"
                                               :value="{{ $o->id }}"
                                               v-model="actitudes" name="actitudes[]">
                                        <label for="actitudes{{ $o->id }}">{{ utf8_encode($o->nombre) }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="horas_trabajo_global" id="horas_trabajo_global" v-model="horas_trabajo_global" class="form-control" required>
                                        <option value="menos_20">Menos de 20 horas</option>
                                        <option value="de_20_a_25">De 20 a 25 horas</option>
                                        <option value="de 26_a_30">De 26 a 30 horas</option>
                                        <option value="de_31_a_35">De 31 a 35 horas</option>
                                        <option value="de_36_a_40">De 36 a 40 horas</option>
                                        <option value="mas_de_40">Más de 40 horas</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <b>13. Indica tu interés por el siguiente tipo de actividades de ocio y tiempo libre </b>
                            </div>
                            <div class="col-md-6">
                                <b>14. ¿Qué tipo de actividades de ocio y tiempo libre te gustaría que la UNASAM te facilitase? </b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-bordered table-condensed">
                                    <tbody>
                                        @foreach ($intereses as $interes)
                                            <tr>
                                                <td>{{ ucfirst($interes['nombre']) }}</td>
                                                <td>
                                                    <input required id="{{ $interes['codigo'] }}_nada" class="magic-radio" type="radio" value="nada"
                                                           v-model="{{ $interes['codigo'] }}" name="{{ $interes['codigo'] }}">
                                                    <label for="{{ $interes['codigo'] }}_nada">Nada</label>
                                                </td>
                                                <td>
                                                    <input required id="{{ $interes['codigo'] }}_algo" class="magic-radio" type="radio" value="algo"
                                                           v-model="{{ $interes['codigo'] }}" name="{{ $interes['codigo'] }}">
                                                    <label for="{{ $interes['codigo'] }}_algo">Algo</label>
                                                </td>
                                                <td>
                                                    <input required id="{{ $interes['codigo'] }}_medio" class="magic-radio" type="radio" value="medio"
                                                           v-model="{{ $interes['codigo'] }}" name="{{ $interes['codigo'] }}">
                                                    <label for="{{ $interes['codigo'] }}_medio">Medio</label>
                                                </td>
                                                <td>
                                                    <input required id="{{ $interes['codigo'] }}_mucho" class="magic-radio" type="radio" value="mucho"
                                                           v-model="{{ $interes['codigo'] }}" name="{{ $interes['codigo'] }}">
                                                    <label for="{{ $interes['codigo'] }}_mucho">Mucho</label>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                @foreach ($opciones->where('grupo', 5) as $key => $o)
                                    <div class="checkbox">
                                        <input id="actividades_ocio{{ $o->id }}" class="magic-checkbox" type="checkbox"
                                               :value="{{ $o->id }}"
                                               v-model="actividades_ocio" name="actividades_ocio[]">
                                        <label for="actividades_ocio{{ $o->id }}">{{ utf8_encode($o->nombre) }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <b>15. ¿Cómo te ves profesionalmente en 10 años?</b>
                            </div>
                            <div class="col-md-6">
                                <b>16. ¿Cuentas con conexión a internet?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="actividve_futuroades_ocio" id="actividve_futuroades_ocio" v-model="actividve_futuroades_ocio"
                                            class="form-control" required>
                                        <option value="ejerciendo_profesion">Ejerciendo mi profesión</option>
                                        <option value="propia_empresa">Teniendo mi propia empresa de acuerdo a la carrera estudiada</option>
                                        <option value="sirviendo_a_sociedad">Servir a la sociedad con mi carrera profesional</option>
                                        <option value="creando_empleo">Creando empleo.</option>
                                        <option value="teniendo_posgrado">Teniendo un estudio de postgrado y especializaciones</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="tiene_internet" id="tiene_internet" v-model="tiene_internet" class="form-control" required>
                                        <option value="si_todo_el_tiempo">Si, todo el tiempo que lo necesito</option>
                                        <option value="si_menos_del_necesario">Si, aunque menos tiempo del necesario</option>
                                        <option value="no">No, no cuento con conexión</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <b>17. ¿Cómo te ves profesionalmente en 10 años?</b>
                            </div>
                            <div class="col-md-6">
                                <b>18. ¿Qué dispositivo electrónico tienes a tu disposición?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-bordered table-condensed">
                                    <tbody>
                                        @foreach ($herramientas as $herramienta)
                                            <tr>
                                                <td>{{ ucfirst($herramienta['nombre']) }}</td>
                                                <td>
                                                    <input required id="{{ $herramienta['codigo'] }}_nada" class="magic-radio" type="radio" value="nada"
                                                           v-model="{{ $herramienta['codigo'] }}" name="{{ $herramienta['codigo'] }}">
                                                    <label for="{{ $herramienta['codigo'] }}_nada">Nada</label>
                                                </td>
                                                <td>
                                                    <input required id="{{ $herramienta['codigo'] }}_algo" class="magic-radio" type="radio" value="algo"
                                                           v-model="{{ $herramienta['codigo'] }}" name="{{ $herramienta['codigo'] }}">
                                                    <label for="{{ $herramienta['codigo'] }}_algo">Algo</label>
                                                </td>
                                                <td>
                                                    <input required id="{{ $herramienta['codigo'] }}_medio" class="magic-radio" type="radio" value="medio"
                                                           v-model="{{ $herramienta['codigo'] }}" name="{{ $herramienta['codigo'] }}">
                                                    <label for="{{ $herramienta['codigo'] }}_medio">Medio</label>
                                                </td>
                                                <td>
                                                    <input required id="{{ $herramienta['codigo'] }}_mucho" class="magic-radio" type="radio" value="mucho"
                                                           v-model="{{ $herramienta['codigo'] }}" name="{{ $herramienta['codigo'] }}">
                                                    <label for="{{ $herramienta['codigo'] }}_mucho">Mucho</label>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                @foreach ($opciones->where('grupo', 6) as $key => $o)
                                    <div class="checkbox">
                                        <input id="dispositivo_electronico{{ $o->id }}" class="magic-checkbox" type="checkbox"
                                               :value="{{ $o->id }}"
                                               v-model="dispositivo_electronico" name="dispositivo_electronico[]">
                                        <label for="dispositivo_electronico{{ $o->id }}">{{ utf8_encode($o->nombre) }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>



                        <div class="row">
                            <div class="col-md-6">
                                <b>19. Conoces y/o has hecho uso de plataformas educativas</b>
                            </div>
                            <div class="col-md-6">
                                <b>20. ¿Quién financia tus gastos universitarios (incluye transporte, alimentación, vivienda)?</b>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-bordered table-condensed">
                                    <tbody>
                                        <tr>
                                            <td>Moodle SVA (Sistema Virtual de Aprendizaje)</td>
                                            <td>
                                                <input required id="moodle_sva_nunca" class="magic-radio" type="radio" value="nunca"
                                                       v-model="moodle_sva" name="moodle_sva">
                                                <label for="moodle_sva_nunca">Nunca</label>
                                            </td>
                                            <td>
                                                <input required id="moodle_sva_a_veces" class="magic-radio" type="radio" value="a_veces"
                                                       v-model="moodle_sva" name="moodle_sva">
                                                <label for="moodle_sva_a_veces">A veces</label>
                                            </td>
                                            <td>
                                                <input required id="moodle_sva_siempre" class="magic-radio" type="radio" value="siempre"
                                                       v-model="moodle_sva" name="moodle_sva">
                                                <label for="moodle_sva_siempre">Mucho</label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Microsoft Teams</td>
                                            <td>
                                                <input required id="microsoft_teams_nunca" class="magic-radio" type="radio" value="nunca"
                                                       v-model="microsoft_teams" name="microsoft_teams">
                                                <label for="microsoft_teams_nunca">Nunca</label>
                                            </td>
                                            <td>
                                                <input required id="microsoft_teams_a_veces" class="magic-radio" type="radio" value="a_veces"
                                                       v-model="microsoft_teams" name="microsoft_teams">
                                                <label for="microsoft_teams_a_veces">A veces</label>
                                            </td>
                                            <td>
                                                <input required id="microsoft_teams_siempre" class="magic-radio" type="radio" value="siempre"
                                                       v-model="microsoft_teams" name="microsoft_teams">
                                                <label for="microsoft_teams_siempre">Mucho</label>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="financia_gastos" id="financia_gastos" v-model="financia_gastos" class="form-control" required>
                                        <option value="mis_padres">Mis padres</option>
                                        <option value="mis_padres_y_yo">Mis padres y yo</option>
                                        <option value="solo_yo">Solo yo</option>
                                        <option value="beca_universitaria">Beca universitaria</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-6">
                                <b>21. ¿Cómo describe su salud emocional actualmente?</b>
                            </div>
                            <div class="col-md-6">
                                <b>22. Si presentas alguna dificultad en tu salud emocional, ¿Cuál crees que es el motivo o causante?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="salud_emocional" id="salud_emocional" v-model="salud_emocional" class="form-control" required>
                                        <option value="estable">Estable y saludable</option>
                                        <option value="conflictiva">Conflictiva</option>
                                        <option value="estresada">Estresada, preocupada</option>
                                        <option value="desmotivada">Desmotivada</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="dificultad_emocional" id="dificultad_emocional" v-model="dificultad_emocional" class="form-control" required>
                                        <option value="ninguna">Ninguna</option>
                                        <option value="discusion_padres">Discusión con los padres</option>
                                        <option value="problemas_economicos">Problemas económicos</option>
                                        <option value="problemas_pareja">Problemas con mi pareja</option>
                                        <option value="problemas_psicologicos">Problemas psicológicos (ansiedad, depresión, estrés)</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-6">
                                <b>23. ¿Cuáles serían las causas por los cuales abandonarías tu carrera profesional?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="motivos_abandono" id="motivos_abandono" v-model="motivos_abandono" class="form-control" required>
                                        <option value="problemas_familiares">Problemas familiares</option>
                                        <option value="problemas_economicos">Problemas económicos</option>
                                        <option value="deficit_aprendizaje">Déficits de aprendizaje</option>
                                        <option value="desempenio_docente">Desempeño del docente</option>
                                        <option value="falta_vocacion">Por falta de vocación</option>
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
                trabaja: '{{ $guardado->trabaja ?: 'si' }}',

                recibe_pago: '{{ $guardado->recibe_pago ? ($guardado->recibe_pago ? 1 : 0) : 0 }}',
                empleo_formal: '{{ $guardado->empleo_formal ? ($guardado->empleo_formal ? 1 : 0) : 0 }}',
                horas_trabajo_semana: '{{ $guardado->horas_trabajo_semana ?: 'hasta_10' }}',

                tiene_personas_cargo: '{{ $guardado->tiene_personas_cargo ? ($guardado->tiene_personas_cargo ? 1 : 0) : 0 }}',
                hijos: {{ $guardado->hijos ? $guardado->hijos : 0 }},
                padres: {{ $guardado->padres ? $guardado->padres : 0 }},
                abuelos: {{ $guardado->abuelos ? $guardado->abuelos : 0 }},
                hermanos: {{ $guardado->hermanos ? $guardado->hermanos : 0 }},
                otros: {{ $guardado->otros ? $guardado->otros : 0 }},

                carrera_ideal: '{{ $guardado->carrera_ideal ? ($guardado->carrera_ideal ? 1 : 0) : 0 }}',

                motivos_carrera: {{ $guardado->motivos_carrera ? $guardado->motivos_carrera : '[]' }},
                motivos_universidad: {{ $guardado->motivos_universidad ? $guardado->motivos_universidad : '[]' }},
                aspectos_apoyo: {{ $guardado->aspectos_apoyo ? $guardado->aspectos_apoyo : '[]' }},

                //Pregunta 9
                responsable: '{{ $guardado->responsable ?: 'nada' }}',
                emprendedor: '{{ $guardado->emprendedor ?: 'nada' }}',
                lider: '{{ $guardado->lider ?: 'nada' }}',
                analitico: '{{ $guardado->analitico ?: 'nada' }}',
                cooperante: '{{ $guardado->cooperante ?: 'nada' }}',
                original: '{{ $guardado->original ?: 'nada' }}',
                adaptativo: '{{ $guardado->adaptativo ?: 'nada' }}',
                organizado: '{{ $guardado->organizado ?: 'nada' }}',

                metodos_adecuados_estudio: '{{ $guardado->metodos_adecuados_estudio ?: 'nada' }}',
                expresion_oral: '{{ $guardado->expresion_oral ?: 'nada' }}',
                expresion_escrita: '{{ $guardado->expresion_escrita ?: 'nada' }}',
                resolver_problemas: '{{ $guardado->resolver_problemas ?: 'nada' }}',
                facilidad_razonamiento: '{{ $guardado->facilidad_razonamiento ?: 'nada' }}',
                manejo_emociones: '{{ $guardado->manejo_emociones ?: 'nada' }}',

                actitudes: {{ $guardado->actitudes ? $guardado->actitudes : '[]' }},
                horas_trabajo_global: '{{ $guardado->horas_trabajo_global ?: 'menos_20' }}',

                lectura: '{{ $guardado->lectura ?: 'nada' }}',
                culturales: '{{ $guardado->culturales ?: 'nada' }}',
                deportivas: '{{ $guardado->deportivas ?: 'nada' }}',
                medio_ambiente: '{{ $guardado->medio_ambiente ?: 'nada' }}',
                artisticas: '{{ $guardado->artisticas ?: 'nada' }}',

                actividades_ocio: {{ $guardado->actividades_ocio ? $guardado->actividades_ocio : '[]' }},

                
                actividve_futuroades_ocio: '{{ $guardado->actividve_futuroades_ocio ?: 'ejerciendo_profesion' }}',
                tiene_internet: '{{ $guardado->tiene_internet ?: 'si_todo_el_tiempo' }}',

                word: '{{ $guardado->word ?: 'nada' }}',
                excel: '{{ $guardado->excel ?: 'nada' }}',
                power_point: '{{ $guardado->power_point ?: 'nada' }}',
                edicion_audio: '{{ $guardado->edicion_audio ?: 'nada' }}',
                edicion_video: '{{ $guardado->edicion_video ?: 'nada' }}',

                moodle_sva: '{{ $guardado->moodle_sva ?: 'nunca' }}',
                microsoft_teams: '{{ $guardado->microsoft_teams ?: 'nunca' }}',

                dispositivo_electronico: {{ $guardado->dispositivo_electronico ? $guardado->dispositivo_electronico : '[]' }},

                financia_gastos: '{{ $guardado->financia_gastos ?: 'mis_padres' }}',
                salud_emocional: '{{ $guardado->salud_emocional ?: 'estable' }}',
                dificultad_emocional: '{{ $guardado->dificultad_emocional ?: 'ninguna' }}',
                motivos_abandono: '{{ $guardado->motivos_abandono ?: 'problemas_familiares' }}',

            },
            methods: {
                validar: function() {
                    if (this.motivos_carrera.length > 3) {
                        $.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'Debe seleccionar como máximo 3 opciones en la pregunta 6',
                            closeBtn: true,
                            timer: 3000
                        });
                        return;
                    }
                    if (this.motivos_universidad.length > 3) {
                        $.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'Debe seleccionar como máximo 3 opciones en la pregunta 7',
                            closeBtn: true,
                            timer: 3000
                        });
                        return;
                    }
                    if (this.aspectos_apoyo.length > 3) {
                        $.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'Debe seleccionar como máximo 3 opciones en la pregunta 8',
                            closeBtn: true,
                            timer: 3000
                        });
                        return;
                    }

                    $('#form1').submit();
                }
            }
        });
    </script>
@endsection
