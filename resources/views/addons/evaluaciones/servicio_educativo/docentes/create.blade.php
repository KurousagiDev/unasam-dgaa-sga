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
                    <h3 class="panel-title">ENCUESTA DIRIGIDA A DOCENTES</h3>
                </div>
                <form action="/evaluaciones/servicio_educativo/docentes" method="POST" id="form1" @submit.prevent="validar">
                    {{ csrf_field() }}
                    <div class="panel-body" id="panel" data-target="#panel">
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-thin text-lg">
                                    INSTRUCCIONES
                                </p>
                                <p>

                                    Estimado docente santiaguino, la universidad nacional Santiago Antúnez de Mayolo pone a su consideración la siguiente encuesta a fin de recoger su apreciación con
                                    respecto a la modalidad más conveniente para el servicio educativo superior universitario y de acuerdo al contexto de pandemia ocasionado por el Covid-19. Todo ello
                                    coadyuvará de manera consensuada en acuerdo con la comunidad universitaria, ya que la decisión que se tome deberá priorizar el bienestar y cuidado de todos.

                                    Por ello, se le invita a compartir su opinión respecto a un posible retorno a la nueva normalidad del servicio educativo superior universitario, así como sus
                                    expectativas, dudas y/o preocupaciones.

                                    Esta información es confidencial y será utilizada solo con el propósito mencionado.

                                </p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <b>2. ¿Usted tiene alguna enfermedad diagnosticada que le genere un riesgo de salud para volver a la universidad durante la pandemia?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <select name="tiene_enfermedad" id="tiene_enfermedad" v-model="tiene_enfermedad" class="form-control" required>
                                        <option :value="0">No</option>
                                        <option :value="1">Sí</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <b>3. ¿Cómo evalúa la respuesta de los estudiantes ante esta modalidad de clases no presenciales (educación virtual)?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">

                                <div class="form-group">
                                    <select name="evaluacion_respuesta_estudiantes" id="evaluacion_respuesta_estudiantes" v-model="evaluacion_respuesta_estudiantes" class="form-control">
                                        <option :value="1">Muy mala</option>
                                        <option :value="2">Mala</option>
                                        <option :value="3">Regular</option>
                                        <option :value="4">Buena</option>
                                        <option :value="5">Muy buena</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <b>4. Califique los siguientes criterios que detallen su respuesta anterior</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Criterios</th>
                                            <th width="15%" class="text-center">Muy mala</th>
                                            <th width="15%" class="text-center">Mala</th>
                                            <th width="15%" class="text-center">Regular</th>
                                            <th width="15%" class="text-center">Buena</th>
                                            <th width="15%" class="text-center">Muy buena</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Acceso a internet</td>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <td class="text-center">
                                                    <div class="radio">
                                                        <input id="acceso_internet{{ $i }}" class="magic-radio" type="radio" :value="{{ $i }}"
                                                               v-model="acceso_internet" name="acceso_internet">
                                                        <label for="acceso_internet{{ $i }}"></label>
                                                    </div>
                                                </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td>Conectividad</td>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <td class="text-center">
                                                    <div class="radio">
                                                        <input id="conectividad{{ $i }}" class="magic-radio" type="radio" :value="{{ $i }}"
                                                               v-model="conectividad" name="conectividad">
                                                        <label for="conectividad{{ $i }}"></label>
                                                    </div>
                                                </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td>Retroalimentación y monitoreo académico</td>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <td class="text-center">
                                                    <div class="radio">
                                                        <input id="retroalimentacion{{ $i }}" class="magic-radio" type="radio" :value="{{ $i }}"
                                                               v-model="retroalimentacion" name="retroalimentacion">
                                                        <label for="retroalimentacion{{ $i }}"></label>
                                                    </div>
                                                </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td>Relaciones interpersonales</td>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <td class="text-center">
                                                    <div class="radio">
                                                        <input id="relaciones_interpersonales{{ $i }}" class="magic-radio" type="radio" :value="{{ $i }}"
                                                               v-model="relaciones_interpersonales" name="relaciones_interpersonales">
                                                        <label for="relaciones_interpersonales{{ $i }}"></label>
                                                    </div>
                                                </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td>Ansiedad, depresión y/o apatía</td>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <td class="text-center">
                                                    <div class="radio">
                                                        <input id="ansiedad_otros{{ $i }}" class="magic-radio" type="radio" :value="{{ $i }}"
                                                               v-model="ansiedad_otros" name="ansiedad_otros">
                                                        <label for="ansiedad_otros{{ $i }}"></label>
                                                    </div>
                                                </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td>Computadora, laptop o celular</td>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <td class="text-center">
                                                    <div class="radio">
                                                        <input id="computadora_otros{{ $i }}" class="magic-radio" type="radio" :value="{{ $i }}"
                                                               v-model="computadora_otros" name="computadora_otros">
                                                        <label for="computadora_otros{{ $i }}"></label>
                                                    </div>
                                                </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td>Comunicación y participación activa</td>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <td class="text-center">
                                                    <div class="radio">
                                                        <input id="comunicacion{{ $i }}" class="magic-radio" type="radio" :value="{{ $i }}"
                                                               v-model="comunicacion" name="comunicacion">
                                                        <label for="comunicacion{{ $i }}"></label>
                                                    </div>
                                                </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td>Concentración</td>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <td class="text-center">
                                                    <div class="radio">
                                                        <input id="concentracion{{ $i }}" class="magic-radio" type="radio" :value="{{ $i }}"
                                                               v-model="concentracion" name="concentracion">
                                                        <label for="concentracion{{ $i }}"></label>
                                                    </div>
                                                </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td>Logro de capacidades del curso.</td>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <td class="text-center">
                                                    <div class="radio">
                                                        <input id="logro_capacidades{{ $i }}" class="magic-radio" type="radio" :value="{{ $i }}"
                                                               v-model="logro_capacidades" name="logro_capacidades">
                                                        <label for="logro_capacidades{{ $i }}"></label>
                                                    </div>
                                                </td>
                                            @endfor
                                        </tr>
                                        <tr>
                                            <td>Proceso de evaluación</td>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <td class="text-center">
                                                    <div class="radio">
                                                        <input id="proceso_evaluacion{{ $i }}" class="magic-radio" type="radio" :value="{{ $i }}"
                                                               v-model="proceso_evaluacion" name="proceso_evaluacion">
                                                        <label for="proceso_evaluacion{{ $i }}"></label>
                                                    </div>
                                                </td>
                                            @endfor
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <b>5. ¿Qué tan satisfecho se encuentra con el proceso de suspensión de clases presenciales implementada por la universidad? </b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <select name="satisfaccion_modalidad_no_presencial" id="satisfaccion_modalidad_no_presencial" v-model="satisfaccion_modalidad_no_presencial" class="form-control">
                                        <option :value="1">Muy insatisfecho</option>
                                        <option :value="2">Insatisfecho</option>
                                        <option :value="3">Indiferente</option>
                                        <option :value="4">Satisfecho</option>
                                        <option :value="5">Muy satisfecho</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    
                        <div class="row">
                            <div class="col-md-12">
                                <b>6. ¿Cuál crees que es el mejor momento para retomar las clases presenciales? </b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <select name="mejor_momento_retomar_clases" id="mejor_momento_retomar_clases" v-model="mejor_momento_retomar_clases" class="form-control">
                                        <option value="2021-2">2021-2</option>
                                        <option value="2022-1">2022-1</option>
                                        <option value="2022-2">2022-2</option>
                                        <option value="aun_no">Aún no ha llegado el momento.</option>
                                        <option value="no_precisa">No precisa.</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <b>7. ¿Cuáles son las principales preocupaciones que tiene frente al retorno presencial o semipresencial de clases?  (Seleccione como máximo 2 opciones)</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                @foreach ($opciones->where('grupo', 1) as $key => $preocupacion)
                                    <div class="checkbox">
                                        <input id="preocupacion{{ $preocupacion->id }}" class="magic-checkbox" type="checkbox" :value="{{ $preocupacion->id }}"
                                               v-model="principales_preocupaciones" name="principales_preocupaciones[]">
                                        <label for="preocupacion{{ $preocupacion->id }}">{{ utf8_encode($preocupacion->nombre) }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <b>8. ¿Cuáles de las siguientes medidas considera pertinentes para implementar en el retorno a clases?  (Seleccione como máximo 2 opciones)</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                @foreach ($opciones->where('grupo', 2) as $key => $medida)
                                    <div class="checkbox">
                                        <input id="medida{{ $medida->id }}" class="magic-checkbox" type="checkbox" :value="{{ $medida->id }}"
                                               v-model="medidas_retorno" name="medidas_retorno[]">
                                        <label for="medida{{ $medida->id }}">{{ utf8_encode($medida->nombre) }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <b>9. ¿Considera que la comunidad santiaguina (autoridades, estudiantes, docentes y administrativos) pueda cumplir con los protocolos de bioseguridad para el servicio
                                    presencial o semipresencial de manera segura? </b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <select name="nivel_cumplimiento_protocolos" id="nivel_cumplimiento_protocolos" v-model="nivel_cumplimiento_protocolos" class="form-control">
                                        <option :value="1">Muy poco</option>
                                        <option :value="2">Poco</option>
                                        <option :value="3">Regular</option>
                                        <option :value="4">Lo considero</option>
                                        <option :value="5">Lo considero plenamente</option>
                                    </select>
                                </div>
                            </div>
                        </div>  
                        
                        <div class="row">
                            <div class="col-md-12">
                                <b>10.	Muchas gracias por contestar. En el siguiente espacio puede escribir sus apreciaciones personales orientadas a solucionar las problemáticas planteadas en este cuestionario</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <textarea name="comentarios" id="comentarios" v-model="comentarios" rows="10" class="form-control"></textarea>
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
                tiene_enfermedad: '{{ $guardado->tiene_enfermedad ? ($guardado->tiene_enfermedad?1:0) : 0 }}',
                evaluacion_respuesta_estudiantes: {{ $guardado->evaluacion_respuesta_estudiantes ? $guardado->evaluacion_respuesta_estudiantes : 1 }},

                acceso_internet: {{ $guardado->acceso_internet ? $guardado->acceso_internet : 3 }},
                conectividad: {{ $guardado->conectividad ? $guardado->conectividad : 3 }},
                retroalimentacion: {{ $guardado->retroalimentacion ? $guardado->retroalimentacion :  3}},
                relaciones_interpersonales: {{ $guardado->relaciones_interpersonales ? $guardado->relaciones_interpersonales : 3 }},
                ansiedad_otros: {{ $guardado->ansiedad_otros ? $guardado->ansiedad_otros : 3 }},
                computadora_otros: {{ $guardado->computadora_otros ? $guardado->computadora_otros : 3 }},
                comunicacion: {{ $guardado->comunicacion ? $guardado->comunicacion : 3 }},
                concentracion: {{ $guardado->concentracion ? $guardado->concentracion : 3 }},
                logro_capacidades: {{ $guardado->logro_capacidades ? $guardado->logro_capacidades : 3 }},
                proceso_evaluacion: {{ $guardado->proceso_evaluacion ? $guardado->proceso_evaluacion : 3 }},

                satisfaccion_modalidad_no_presencial: {{ $guardado->satisfaccion_modalidad_no_presencial ? $guardado->satisfaccion_modalidad_no_presencial : 1 }},
                mejor_momento_retomar_clases: '{{ $guardado->mejor_momento_retomar_clases ? $guardado->mejor_momento_retomar_clases : "no_precisa" }}',
                principales_preocupaciones: {{ $guardado->principales_preocupaciones ? $guardado->principales_preocupaciones : '[]' }},
                medidas_retorno: {{ $guardado->medidas_retorno ? $guardado->medidas_retorno : '[]' }},
                nivel_cumplimiento_protocolos: {{ $guardado->nivel_cumplimiento_protocolos ? $guardado->nivel_cumplimiento_protocolos : 1 }},

                comentarios: '{{ $guardado->comentarios ? $guardado->comentarios : "" }}'
            },
            methods: {
                validar: function() {
                    if (this.principales_preocupaciones.length > 2) {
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

                    $('#form1').submit();
                }
            }
        });
    </script>
@endsection
