@extends('layout.principal')
{{-- Titulo --}}
@section('title')
    <h2 class="page-header text-overflow">Encuesta</h2>
    <p class="text-light">ENCUESTA DIRIGIDA A ESTUDIANTES</p>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">ENCUESTA DIRIGIDA A ESTUDIANTES</h3>
                </div>
                <form action="/evaluaciones/servicio_educativo/alumnos" method="POST" id="form1" @submit.prevent="validar">
                    {{ csrf_field() }}
                    <div class="panel-body" id="panel" data-target="#panel">
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-thin text-lg">
                                    INSTRUCCIONES
                                </p>
                                <p>
                                    Estimado estudiante santiaguino, la universidad nacional Santiago Antúnez de Mayolo pone a su consideración la siguiente encuesta a fin de recoger su apreciación con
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
                                <b>2. ¿Durante el período de clases no presenciales has mantenido comunicación con tus docentes?¿Con qué frecuencia?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <select name="frecuencia_comunicacion_docente" id="frecuencia_comunicacion_docente" v-model="frecuencia_comunicacion_docente" class="form-control" required>
                                        <option value="mensualmente">Mensualmente</option>
                                        <option value="quincenalmente">Quincenalmente</option>
                                        <option value="semanalmente">Semanalmente</option>
                                        <option value="diariamente">Diariamente</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <b>3. ¿Qué materiales has tenido a tu disposición durante los semestres académicos no presenciales? (Seleccione 3 materiales más recurrentes)</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                @foreach ($opciones->where('grupo', 1) as $key => $material)
                                    <div class="checkbox">
                                        <input id="material{{ $material->id }}" class="magic-checkbox" type="checkbox" :value="{{ $material->id }}" v-model="materiales_no_presenciales"
                                               name="materiales_no_presenciales[]">
                                        <label for="material{{ $material->id }}">{{ utf8_encode($material->nombre) }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <b>4. ¿Crees que has tenido algunas de las siguientes dificultades para realizar tus actividades académicas en contexto de pandemia?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                @foreach ($opciones->where('grupo', 2) as $key => $dificultad)
                                    <div class="checkbox">
                                        <input id="dificultad{{ $dificultad->id }}" class="magic-checkbox" type="checkbox" :value="{{ $dificultad->id }}"
                                               v-model="dificultades" name="dificultades[]">
                                        <label for="dificultad{{ $dificultad->id }}">{{ utf8_encode($dificultad->nombre) }}</label>
                                    </div>
                                @endforeach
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
                                <b>6. ¿Qué modalidad de clases consideras mejor para tu aprendizaje?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <select name="modalidad_clases_preferida" id="modalidad_clases_preferida" v-model="modalidad_clases_preferida" class="form-control">
                                        <option value="presencial">Presencial</option>
                                        <option value="no_presencial">No presencial (educación virtual)</option>
                                        <option value="semipresencial">Semipresencial</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <b>7. ¿Cuál crees que es el mejor momento para retomar las clases presenciales? </b>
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
                                <b>8. ¿Cuáles son las principales preocupaciones que tiene frente al retorno presencial o semipresencial de clases? (Seleccione como máximo 2 opciones)</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                @foreach ($opciones->where('grupo', 3) as $key => $preocupacion)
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
                                <b>9. ¿Cuáles de las siguientes medidas consideras más pertinentes para implementar en el retorno a clases? (Seleccione como máximo 2 opciones)</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                @foreach ($opciones->where('grupo', 4) as $key => $medida)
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
                                <b>10. ¿Considera que la comunidad santiaguina (autoridades, estudiantes, docentes y administrativos) pueda cumplir con los protocolos de bioseguridad para el servicio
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
                frecuencia_comunicacion_docente: '{{ $guardado->frecuencia_comunicacion_docente ? $guardado->frecuencia_comunicacion_docente : 'mensualmente' }}',
                materiales_no_presenciales: {{ $guardado->materiales_no_presenciales ? $guardado->materiales_no_presenciales : '[]' }},
                dificultades: {{ $guardado->dificultades ? $guardado->dificultades : '[]' }},
                satisfaccion_modalidad_no_presencial: {{ $guardado->satisfaccion_modalidad_no_presencial ? $guardado->satisfaccion_modalidad_no_presencial : 3 }},
                modalidad_clases_preferida: '{{ $guardado->modalidad_clases_preferida ? $guardado->modalidad_clases_preferida : 'presencial' }}',
                mejor_momento_retomar_clases: '{{ $guardado->mejor_momento_retomar_clases ? $guardado->mejor_momento_retomar_clases : 'no_precisa' }}',
                principales_preocupaciones: {{ $guardado->principales_preocupaciones ? $guardado->principales_preocupaciones : '[]' }},
                medidas_retorno: {{ $guardado->medidas_retorno ? $guardado->medidas_retorno : '[]' }},
                nivel_cumplimiento_protocolos: {{ $guardado->nivel_cumplimiento_protocolos ? $guardado->nivel_cumplimiento_protocolos : 1 }}
            },
            methods: {
                validar: function() {
                    if (this.materiales_no_presenciales.length !== 3) {
                        $.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'Debe seleccionar 3 materiales en la pregunta 3',
                            closeBtn: true,
                            timer: 3000
                        });
                        return;
                    }
                    if (this.principales_preocupaciones.length !== 2) {
                        $.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'Debe seleccionar 2 opciones en la pregunta 8',
                            closeBtn: true,
                            timer: 3000
                        });
                        return;
                    }
                    if (this.medidas_retorno.length !== 2) {
                        $.niftyNoty({
                            type: 'danger',
                            container: "floating",
                            title: 'Error',
                            message: 'Debe seleccionar 2 opciones en la pregunta 9',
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
