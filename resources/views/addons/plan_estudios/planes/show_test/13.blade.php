<div class="row no-break">
    <div class="col-xs-12 mar-btm pad-lft">
        <b>13. Evaluación del currículo</b><br>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>13.1. Evaluación de la coherencia de las competencias genéricas y especificas con el plan de estudios</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        @include('addons.plan_estudios.planes.show.13_coherencia.13_1')
    </div>
</div>
<div class="row no-break">
    <div class="col-xs-12 mar-top mar-btm  pad-lft-2">
        <b>13.2. Escala de valoración del Plan de Estudios de las carreras profesionales de la UNASAM</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        El cumplimiento de los aspectos valorados se pondera con base en la siguiente escala:
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Incumplimiento</th>
                <th class="text-center" style="background-color: #ddd">0</th>
                <th class="text-center" style="background-color: #aaa">1</th>
                <th class="text-center" style="background-color: #999">2</th>
                <th class="text-center" style="background-color: #666">3</th>
                <th>Cumplimiento</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td class="text-center"></td>
                <td class="text-center">Ausencia completa.</td>
                <td class="text-center">Información irrelevante.</td>
                <td class="text-center">Información válida pero insuficiente.</td>
                <td class="text-center">Información válida y suficiente.</td>
                <td class="text-center"></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
@foreach($datos_valoraciones['grupos'] as $grupo)
    <div class="row no-break">
        <div class="col-xs-12 mar-top pad-lft-2">
            <h3>{{ utf8_encode($grupo['nombre']) }}</h3>
        </div>
        <div class="col-xs-12 mar-top pad-lft-2">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th width="35%">Variable</th>
                    <th width="5%">0</th>
                    <th width="5%">1</th>
                    <th width="5%">2</th>
                    <th width="5%">3</th>
                    <th width="45%">Observaciones</th>
                </tr>
                </thead>
                <tbody>
                @foreach($grupo['variables'] as $key=>$variable)
                    <tr>
                        <td>{{ $key+1 }}. {{ utf8_encode($variable->nombre) }}</td>
                        <td>
                            {{$datos_valoraciones['valoraciones'][$variable->id]['calificacion'] == 1?'X':''}}
                        </td>
                        <td>
                            {{$datos_valoraciones['valoraciones'][$variable->id]['calificacion'] == 2?'X':''}}
                        </td>
                        <td>
                            {{$datos_valoraciones['valoraciones'][$variable->id]['calificacion'] == 3?'X':''}}
                        </td>
                        <td>
                            {{$datos_valoraciones['valoraciones'][$variable->id]['calificacion'] == 4?'X':''}}
                        </td>
                        <td class="pad-no">
                            {{$datos_valoraciones['valoraciones'][$variable->id]['observaciones']}}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endforeach
<div class="row no-break break-before">
    <div class="col-xs-12 mar-top mar-btm  pad-lft-2">
        <b>13.3. Evaluación de las sumillas: Rúbrica para evaluar las sumillas</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>Evaluación de las Sumillas</b> <br>
        Es parte de la evaluación curricular, que consiste en evaluar la coherencia con los logros de aprendizajes y el vínculo con el perfil del egresado, en concordancia con los avances científicos, tecnológicos y los cambios sociales. Para ello se contará con el instrumento consistente en una rúbrica.
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <table class="table table-bordered">
            <thead>
            <tr class="bg-gray">
                <th class="text-center">CATEGORÍA</th>
                <th class="text-center">4 Muy Bueno</th>
                <th class="text-center">3 Bueno</th>
                <th class="text-center">2 Regular</th>
                <th class="text-center">1 Deficiente</th>
                <th class="text-center">Puntaje</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td class="text-center"><b>Actualidad de los contenidos</b></td>
                <td class="text-center">Toda la información presentada en la sumilla es actualizada, clara, precisa y minuciosa.</td>
                <td class="text-center">La mayor parte de la información presentada en la sumilla es actualizada, clara, precisa y minuciosa.</td>
                <td class="text-center">La mayor parte de la información presentada en la sumilla es poco actualizada, clara, precisa y no es minuciosa.</td>
                <td class="text-center">La información presentada en la sumilla es muy desactualizada y no es clara ni precisa.</td>
                <td class="text-center"></td>
            </tr>
            <tr>
                <td class="text-center"><b>Descripción de los logros de aprendizajes</b></td>
                <td class="text-center">Todos los logros de aprendizaje están muy bien organizados como unidades didácticas y responden a la sumilla en forma lógica.</td>
                <td class="text-center">La mayoría de los logros de aprendizaje están organizados como unidades didácticas y responden a la sumilla en forma lógica.</td>
                <td class="text-center">Pocos logros de aprendizaje están organizados como unidades didácticas y responden parcialmente a la sumilla.</td>
                <td class="text-center">Los logros de aprendizaje no están organizados como unidades didácticas y no responden a la sumilla.</td>
                <td class="text-center"></td>
            </tr>
            <tr>
                <td class="text-center"><b>Coherencia con las competencias</b></td>
                <td class="text-center">La sumilla de la asignatura responde de manera muy coherente a varias competencias y poseen alto nivel de coherencia con el proceso formativo de la carrera.</td>
                <td class="text-center">La sumilla de la asignatura responde de manera coherente con las competencias y poseen adecuada coherencia con el proceso formativo de la carrera</td>
                <td class="text-center">La sumilla de la asignatura responde de manera poco coherente con las competencias y poseen una baja coherencia con el proceso formativo de la carrera.</td>
                <td class="text-center">La sumilla de la asignatura no tiene vinculación con las competencias y no posee coherencia con el proceso formativo de la carrera.</td>
                <td class="text-center"></td>
            </tr>
            <tr>
                <td><b>Total</b></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            </tbody>
        </table>
    </div>
    <div class="col-xs-5 pad-lft-2">
        <table class="table table-responsive table-bordered table-condensed">
            <thead>
            <tr class="bg-gray">
                <th colspan="2">Escala de valoración</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>APROBADO</td>
                <td>9 a 12 Puntos</td>
            </tr>
            <tr>
                <td>CORREGIR</td>
                <td>de 6 a 8 Puntos</td>
            </tr>
            <tr>
                <td>REHACER</td>
                <td>de 3 a 5 Puntos</td>
            </tr>
            </tbody>
        </table>
    </div>
    <div class="col-xs-5">
        <table class="table table-responsive table-bordered table-condensed">
            <thead>
            <tr class="bg-gray">
                <th colspan="2">Calificación</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>APROBADO</td>
                <td width="20%"></td>
            </tr>
            <tr>
                <td>CORREGIR</td>
                <td></td>
            </tr>
            <tr>
                <td>REHACER</td>
                <td></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<div class="row no-break break-before">
    <div class="col-xs-12 mar-top mar-btm  pad-lft-2">
        <b>13.4. Rúbrica para evaluar el silabo</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <table class="table table-responsive table-bordered table-condensed">
            <thead>
            <tr class="bg-gray">
                <th rowspan="2">CRITERIO</th>
                <th colspan="3">ÍNDICE</th>
                <th rowspan="2">Puntaje</th>
            </tr>
            <tr>
                <th>Destacado (3)</th>
                <th>Aceptable (2)</th>
                <th>Deficiente (1)</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>
                    Estructura general del sílabo
                </td>
                <td>
                    Todos los elementos del sílabo corresponden al esquema propuesto en el diseño silabar.
                </td>
                <td>
                    Algunos elementos del sílabo no corresponden al esquema propuesto en el diseño silabar.
                </td>
                <td>
                    La mayoría de elementos del sílabo no corresponden al esquema propuesto en el diseño silabar.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    I. Información general
                </td>
                <td>
                    Tiene toda la información general solicitada en el esquema propuesto en el diseño curricular.
                </td>
                <td>
                    Contiene información general de la asignatura, pero algunas de ellas no son coherentes con el plan de estudio o la programación semestral.
                </td>
                <td>
                    Carece de información general de la asignatura o la mayoría de la información no es coherente con el plan de estudios y la programación semestral.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    II. Sumilla
                </td>
                <td>
                    La sumilla que contiene el resumen de la asignatura, las competencias que vinculan la asignatura con el perfil de egreso, esta con la unidad de competencia, las capacidades y los problemas que resuelve en forma muy coherente.
                </td>
                <td>
                    La sumilla que contiene el resumen de la asignatura, las competencias que vinculan la asignatura con el perfil de egreso, esta con la unidad de competencia, las capacidades y los problemas que resuelve tiene algunas deficiencias e incoherencias.
                </td>
                <td>
                    La sumilla que contiene el resumen de la asignatura, las competencias que vinculan la asignatura con el perfil de egreso, esta con la unidad de competencia, las capacidades y los problemas que resuelve son muy deficientes y no son coherentes.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    III. Programación de contenidos, actividades y recursos
                </td>
                <td>
                    Las unidades didácticas programadas guardan relación con las capacidades, estas con los contenidos declarativos procedimentales y actitudinales, los cuales se traducen en actividades de aprendizaje y recursos en forma muy pertinente.
                </td>
                <td>
                    Las unidades didácticas programadas guardan relación con las capacidades, estas con los contenidos declarativos procedimentales y actitudinales, los cuales se traducen en actividades de aprendizaje y recursos en forma poco adecuada.
                </td>
                <td>
                    Las unidades didácticas programadas guardan relación con las capacidades, estas con los contenidos declarativos procedimentales y actitudinales, los cuales se traducen en actividades de aprendizaje y recursos en forma muy inadecuada.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    IV. Estrategias de Evaluación
                </td>
                <td>
                    Los procedimientos de evaluación articulan los indicadores de evaluación por cada unidad didáctica, vinculados a los instrumentos, procedimientos y evidencias; articulados al sistema de evaluación de modo coherente y adecuado a la asignatura.
                </td>
                <td>
                    Los procedimientos de evaluación articulan los indicadores de evaluación por cada unidad didáctica, vinculados a los instrumentos, procedimientos y evidencias; articulados al sistema de evaluación de modo poco coherente e inadecuado a la asignatura.
                </td>
                <td>
                    Los procedimientos de evaluación articulan los indicadores de evaluación por cada unidad didáctica, vinculados a los instrumentos, procedimientos y evidencias; articulados al sistema de evaluación de modo incoherente e inadecuado a la asignatura.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    V. Actividades complementarias
                </td>
                <td>
                    Las actividades de investigación formativa y responsabilidad social propuestas son pertinentes y guardan relación con las capacidades y competencias de la asignatura.
                </td>
                <td>
                    Las actividades de investigación formativa y responsabilidad social propuestas son pertinentes y guardan escasa relación con las capacidades y competencias de la asignatura.
                </td>
                <td>
                    Las actividades de investigación formativa y responsabilidad social propuestas son pertinentes y no guardan ninguna relación con las capacidades y competencias de la asignatura.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    VI. Tutoría y Consejería
                </td>
                <td>
                    Considera actividades de tutoría y consejería presencial y virtual, explicando claramente su finalidad y proponiendo el horario y lugar para su ejecución.
                </td>
                <td>
                    Considera actividades de tutoría y consejería presencial, explicando medianamente su finalidad y proponiendo el horario y lugar para su ejecución.
                </td>
                <td>
                    Considera actividades de tutoría y consejería presencial, no explica con claridad su finalidad, el horario y lugar propuesto para su ejecución no es pertinente.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    VII. Referencias Bibliográficas
                </td>
                <td>
                    Presenta referencias bibliográficas accesibles tanto en las bibliotecas de la UNASAM o Base de Datos claramente identificadas
                </td>
                <td>
                    Presenta referencias bibliográficas accesibles tanto en las bibliotecas de la UNASAM o Base de Datos con algunas deficiencias e imprecisiones.
                </td>
                <td>
                    Presenta referencias bibliográficas accesibles tanto en las bibliotecas de la UNASAM o Base de Datos con muchas deficiencias e imprecisiones.
                </td>
                <td></td>
            </tr>
            <tr>
                <td><b>TOTAL</b></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            </tbody>
        </table>
    </div>

    <div class="col-xs-5 pad-lft-2">
        <table class="table table-responsive table-bordered table-condensed">
            <thead>
            <tr class="bg-gray">
                <th colspan="2">Escala de valoración</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>APROBADO</td>
                <td>20 a 24 Puntos</td>
            </tr>
            <tr>
                <td>CORREGIR</td>
                <td>de 14 a 19 Puntos</td>
            </tr>
            <tr>
                <td>REHACER</td>
                <td>de 8 a 13 Puntos</td>
            </tr>
            </tbody>
        </table>
    </div>
    <div class="col-xs-5">
        <table class="table table-responsive table-bordered table-condensed">
            <thead>
            <tr class="bg-gray">
                <th colspan="2">Calificación</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>APROBADO</td>
                <td width="20%"></td>
            </tr>
            <tr>
                <td>CORREGIR</td>
                <td></td>
            </tr>
            <tr>
                <td>REHACER</td>
                <td></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>