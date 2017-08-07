@foreach($categorias as $categoria=>$preguntas)
    <div id="categoria_{{$preguntas->numero}}" class="tab-pane {{$preguntas->numero==1?'active in':''}}">
        <div class="row">
            <h3>{{$categoria}}</h3>
        </div>
        <hr>
        @if($preguntas->numero==1)
            <div class="row">
                <p>Estimado estudiante:
                    Estamos trabajando en un estudio que servirá para determinar el grado en que se vienen desarrollando
                    las
                    competencias investigativas de los estudiantes de nuestra Universidad.
                    Queremos pedir tu ayuda para que contestes algunas preguntas que no llevarán mucho tiempo. Tus
                    respuestas serán confidenciales. No hay preguntas delicadas.
                    Las opiniones de todos los encuestados serán sumadas e incluidas en el informe final, pero nunca se
                    comunicarán datos individuales.
                    Te pedimos que contestes este cuestionario con la mayor sinceridad posible.</p>
                <h4>Instrucciones</h4>

                <p>Por favor marca en la alternativa correspondiente en cada una de las preguntas siguientes.
                    No hay respuestas correctas ni incorrectas. Éstas simplemente reflejan tu opinión particular.
                    En cada una de las preguntas, de las Variables de Investigación, se tienen seis opciones de
                    respuesta,
                    para
                    evaluar qué tan de acuerdo estás, de haber adquirido la habilidad o competencia correspondiente: (6)
                    muy
                    de acuerdo, (5) de acuerdo, (4) poco de acuerdo, (3) poco en desacuerdo, (2) en desacuerdo, o (1)
                    muy en
                    desacuerdo. Además se tiene la opción No aplica, para utilizarse en el caso de que alguna de las
                    preguntas
                    no pudiese ser respondida según el caso correspondiente.
                    Entonces, con esta encuesta evaluaras tu propia percepción de la adquisición de esa competencia.
                    De antemano: ¡MUCHAS GRACIAS POR TU COLABORACIÓN!</p>
            </div>
        @endif
        <h4>Preguntas:</h4>
        <hr>
        @if($preguntas->numero==1)
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group">
                        <h5 style="display: inline">Has participado en alguna investigación formal?</h5>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="form-group">
                        <input type="radio" class="labelauty2" data-labelauty="Si" name="respuesta[0][respuesta]"
                               required
                               value="1" checked>
                        <input type="radio" class="labelauty2" data-labelauty="No" name="respuesta[0][respuesta]"
                               required
                               value="0">
                        <input type="hidden" name="respuesta[0][pregunta_id]" value="1">
                        <input type="hidden" name="respuesta[0][semestre]"
                               value="2017-1">
                        <input type="hidden" name="respuesta[0][alumno_id]"
                               value="{{$alumno->id}}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group">
                        <h5 style="display: inline">Cantidad de investigaciones formales en que has participado</h5>
                    </div>
                </div>

                <input type="hidden" name="respuesta[1][pregunta_id]" value="2">

                <div class="col-md-3">
                    <div class="form-group">
                        <input type="number" class="form-control" name="respuesta[1][respuesta]" value="0">
                        <input type="hidden" name="respuesta[1][semestre]"
                               value="2017-1">
                        <input type="hidden" name="respuesta[1][alumno_id]"
                               value="{{$alumno->id}}">
                    </div>
                </div>
            </div>
        @else
            <div class="row">
                <table class="table">
                    <thead>
                    <tr>
                        <th width="3%">N°</th>
                        <th>Evalúa si eres capaz de:</th>
                        <th width="7%" class="text-center">Muy de acuerdo</th>
                        <th width="7%" class="text-center">De acuerdo</th>
                        <th width="7%" class="text-center">Poco de acuerdo</th>
                        <th width="7%" class="text-center">Poco en desacuerdo</th>
                        <th width="7%" class="text-center">En desacuerdo</th>
                        <th width="7%" class="text-center">Muy en desacuerdo</th>
                        <th width="7%" class="text-center">No aplica</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($preguntas as $key=>$pregunta)
                        <tr>
                            <td>{{$pregunta->tipo}}</td>
                            <td>{{$pregunta->descripcion}}</td>
                            @for($i = 1; $i<=6; $i++)
                                <td class="text-center">
                                    <input type="radio" class="labelauty" data-labelauty="O|X" required
                                           name="respuesta[{{$pregunta->tipo + 1}}][respuesta]"
                                           value="{{$i}}" {{$i==3?'checked':''}}>
                                </td>
                            @endfor
                            <td class="text-center">
                                <input type="radio" class="labelauty" data-labelauty="O|X" required
                                       data-numero="{{$pregunta->tipo}}"
                                       name="respuesta[{{$pregunta->tipo + 1}}][respuesta]" value="0">
                                <input type="hidden" name="respuesta[{{$pregunta->tipo + 1}}][pregunta_id]"
                                       value="{{$pregunta->id}}">
                                <input type="hidden" name="respuesta[{{$pregunta->tipo + 1}}][semestre]"
                                       value="2017-1">
                                <input type="hidden" name="respuesta[{{$pregunta->tipo + 1}}][alumno_id]"
                                       value="{{$alumno->id}}">
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endforeach