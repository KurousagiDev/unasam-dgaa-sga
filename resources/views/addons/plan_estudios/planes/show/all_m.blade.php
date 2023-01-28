
<br>
<div class="row pad-lft">
    <div class="col-xs-12">
        <p><b>12.2. Infraestructura y equipamiento</b></p><br>
    </div>
</div>
@foreach($plan->tipo_ambiente as $key=>$ambiente)
    <div class="row pad-lft no-break" style="page-break-inside: avoid !important;">
        <div class="col-xs-12">
            <p><b>12.2.{{$key+1}}. {{utf8_encode($ambiente->descripcion)}}</b></p><br>
        </div>
        <div class="col-xs-12">
            <table class="table table-bordered table-condensed"
                   style="font-size: 30px;">
                <tbody>
                <tr class="bg-gray">
                    <th class="text-center"><b>Cant.</b></th>
                    <th class="text-center"><b>Cap.</b></th>
                    <th class="text-center"><b>Mobiliario</b></th>
                    <th class="text-center"><b>Equipamiento</b></th>
                </tr>
                @foreach($ambiente->infraestructura as $infra)
                    <tr>
                        <td class="text-center">{{$infra->cantidad}}</td>
                        <td class="text-center">{{$infra->capacidad}}</td>
                        <td>
                            <ul>
                                @foreach($infra->mobiliario as $mobi)
                                    <li>{{utf8_encode($mobi->descripcion)}}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <ul>
                                @foreach($infra->equipamiento as $equi)
                                    <li>{{utf8_encode($equi->descripcion)}}</li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endforeach
<div class="row pad-lft">
    <div class="col-xs-12">
        <p><b>12.2.{{count($plan->tipo_ambiente)+1}}. Medios y recursos didácticos</b></p><br>
    </div>
</div>
<div class="row pad-lft break-after">
    <div class="col-xs-12">
        <table class="table table-bordered table-condensed"
               style="font-size: 35px">
            <thead>
            <tr class="bg-gray">
                <th class="text-center"><b>Cantidad</b></th>
                <th class="text-center"><b>Descripción</b></th>
            </tr>
            </thead>
            <tbody>
            @foreach($plan->recursosdidacticos as $recurso)
                <tr align="center">
                    <td>{{$recurso->cantidad}}</td>
                    <td>{{utf8_encode($recurso->descripcion)}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<br>
<div class="row pad-lft break-after">
    <div class="col-xs-12">
        <p><b>13. Plan de implementación.</b></p><br>
        <div class="row pad-lft">
            <div class="col-xs-12">
                <p><b>13.1. Implementación de la Certificación progresiva</b></p><br>
            </div>
        </div>
        <div class="row pad-lft">
            <div class="col-xs-12">
                <table class="table table-responsive table-bordered table-condensed"
                       style="font-size: 35px; width:100% !important;">
                    <thead>
                    <tr class="bg-gray">
                        <th class="text-center"><b>N°</b></th>
                        <th class="text-center"><b>Requisitos mínimos</b></th>
                        <th class="text-center"><b>Denominación de la certificación</b></th>
                        <th class="text-center"><b>Período de evaluación</b></th>
                        <th class="text-center"><b>Unidad académica responsable</b></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($plan->certificacionprogresiva as $key=>$certificacion)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>{{$certificacion->requisitos}}</td>
                            <td>{{$certificacion->denominacioncertificado}}</td>
                            <td>{{$certificacion->periodoevaluacion}}</td>
                            <td>{{$certificacion->unidadresponsable}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="row pad-lft">
    <div class="col-xs-12">
        <p><b>14. Evaluación del currículo</b></p><br>
        <div class="row pad-lft">
            <div class="col-xs-12">
                <p><b>14.1. Evaluación de la coherencia de las competencias genéricas y especificas con el plan
                        de estudios </b></p><br>
            </div>
        </div>
    </div>
</div>
<div class="row pad-lft break-after">
    <div class="col-xs-12">
        <table class="table table-responsive table-bordered table-condensed"
               style="font-size: 22px; width:100% !important;">
            <thead>
            <tr class="bg-gray">
                <th rowspan="3">Ciclo</th>
                <th rowspan="3">Asignatura</th>
                <th rowspan="2" colspan="6">Competencias genéricas</th>
                <th colspan="{{$numespec}}" align="center">
                    Competencias específicas
                </th>
            </tr>
            <tr class="bg-gray">
                @foreach($plan->areasdesempenio as $area)
                    <th style="font-size:16px" colspan="{{count($area->competenciasespecificas)}}">
                        {{ utf8_encode($area->descripcion) }}
                    </th>
                @endforeach
            </tr>
            <tr>
                @foreach($plan->competenciasgenericas as $index=>$generica)
                    <th>
                        {{ $index+1 }}
                    </th>
                @endforeach
                <?php  $cont = 1; ?>
                @foreach($plan->areasdesempenio as $numarea=>$area)
                    @foreach($area->competenciasespecificas as $numcompetencia=>$especifica)
                        <th>
                            {{$cont++}}
                        </th>
                    @endforeach
                @endforeach
            </tr>

            </thead>
            <tbody>
            @foreach($ciclos as $c)
                @foreach($plan->cursos->whereLoose('Ciclo',$c->Ciclo) as $curso)
                    <tr>
                        <td>{{$curso->Ciclo}}</td>
                        <td>{{$curso->Nombre}}</td>
                        @foreach($plan->competenciasgenericas as $generica)
                            <td>{{$plan->evaluacionescoherenciagenericas[$curso->id][$generica->id]['calificacion']}}</td>
                        @endforeach
                        @foreach($plan->areasdesempenio as $area)
                            @foreach($area->competenciasespecificas as $especifica)
                                <td>{{$plan->evaluacionescoherenciaespecificas[$curso->id][$especifica->id]['calificacion']}}</td>
                            @endforeach
                        @endforeach
                    </tr>
                @endforeach
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<br><br>
<div class="row pad-lft">
    <div class="row pad-lft">
        <div class="col-xs-12">
            <p><b>14.2. Evaluación del plan de estudios: Rúbrica para evaluar el plan de estudios </b></p><br>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xs-12">
        <table class="table table-responsive table-bordered table-condensed"
               style="font-size: 35px; width:100% !important;">
            <thead>
            <tr class="bg-gray">
                <th>CATEGORÍA</th>
                <th>4 Muy Bueno</th>
                <th>3 Bueno</th>
                <th>2 Regular</th>
                <th>1 Deficiente</th>
                <th>Puntaje</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td><b>Los ejes curriculares</b></td>
                <td>Todos los ejes curriculares están muy bien organizados siguiendo las necesidades formativas
                    de cada desempeño en forma lógica.
                </td>
                <td>
                    La mayoría de los ejes curriculares están bien organizados siguiendo las necesidades
                    formativas de cada desempeño en forma lógica.
                </td>
                <td>
                    Muy pocos ejes curriculares están organizados siguiendo las necesidades formativas de cada
                    desempeño en forma lógica.
                </td>
                <td>
                    Los ejes curriculares están mal organizados y no atienden a las necesidades formativas de
                    cada desempeño.
                </td>
                <td></td>
            </tr>
            <tr>
                <td><b>Las áreas curriculares</b></td>
                <td>Todas las áreas curriculares están muy bien organizadas siguiendo las necesidades formativas
                    de cada carrera en forma lógica.
                </td>
                <td>La mayoría de las áreas curriculares están organizadas siguiendo las necesidades formativas
                    de cada carrera en forma lógica.
                </td>
                <td>
                    Muy pocas áreas curriculares están organizadas siguiendo las necesidades formativas de cada
                    carrera en forma lógica.
                </td>
                <td>
                    Las áreas curriculares están mal organizadas y no atienden a las necesidades formativas de
                    cada carrera.
                </td>
                <td></td>
            </tr>
            <tr>
                <td><b>Organización del Plan de estudios</b></td>
                <td>El plan de estudios presenta todos los elementos como: ciclos, códigos de asignatura,
                    nombres, horas teóricas y prácticas, créditos en forma lógica, clara y precisa.
                </td>
                <td>El plan de estudios presenta la mayoría de los elementos como ciclos, códigos de asignatura,
                    nombres, horas, créditos en forma lógica, clara y precisa.
                </td>
                <td>El plan de estudios presenta elementos incompletos sobre los ciclos, códigos de asignatura,
                    nombres, horas, créditos.
                </td>
                <td>El plan de estudios está mal organizado no muestra orden ni precisión</td>
                <td></td>
            </tr>
            <tr>
                <td><b>Organización de la malla curricular</b></td>
                <td>
                    La secuencia de cursos está muy bien organizada, establecido los requisitos y pesos
                    académicos de manera lógica.
                </td>
                <td>
                    La secuencia de cursos está bien organizada, establecido los requisitos y pesos académicos
                    de manera lógica.
                </td>
                <td>
                    La secuencia de cursos está mal organizada y no se estable los requisitos de manera lógica.
                </td>
                <td>
                    No presente malla curricular ni precisa los requisitos.
                </td>
                <td></td>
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
</div>
<br>
<div class="row">
    <div class="col-xs-5">
        <table class="table table-responsive table-bordered table-condensed"
               style="font-size: 35px; !important;">
            <thead>
            <tr class="bg-gray">
                <th colspan="2">Escala de valoración</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>APROBADO</td>
                <td>13 a 16 Puntos</td>
            </tr>
            <tr>
                <td>CORREGIR</td>
                <td>de 9 a 12 Puntos</td>
            </tr>
            <tr>
                <td>REHACER</td>
                <td>de 4 a 8 Puntos</td>
            </tr>
            </tbody>
        </table>
    </div>
    <div class="col-xs-5">
        <table class="table table-responsive table-bordered table-condensed"
               style="font-size: 32px; width: 60% !important;">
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
<br>
<div class="row pad-lft">
    <div class="row pad-lft">
        <div class="col-xs-12">
            <p><b>14.3. Evaluación de las sumillas: Rúbrica para evaluar las sumillas </b></p><br>
        </div>
        <div class="row pad-lft">
            <div class="row pad-lft">
                <div class="row pad-lft">
                    <div class="row pad-lft">
                        <div class="col-xs-12">
                            <p><b>Evaluación de las Sumillas</b></p><br>
                            <p>Es parte de la evaluación curricular, que consiste en evaluar la coherencia con
                                los
                                logros de
                                aprendizajes y el vínculo con el perfil del egresado, en concordancia con los
                                avances
                                científicos, tecnológicos y los cambios sociales. Para ello se contará con el
                                instrumento
                                consistente en una rúbrica. </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<br>
<div class="row">
    <div class="col-xs-12">
        <table class="table table-responsive table-bordered table-condensed"
               style="font-size: 32px; width:100% !important;">
            <thead>
            <tr class="bg-gray">
                <th>CATEGORÍA</th>
                <th>4 Muy Bueno</th>
                <th>3 Bueno</th>
                <th>2 Regular</th>
                <th>1 Deficiente</th>
                <th>Puntaje</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td><b>Actualidad de los contenidos</b></td>
                <td>Toda la información presentada en la sumilla es actualizada, clara, precisa y minuciosa.
                </td>
                <td>
                    La mayor parte de la información presentada en la sumilla es actualizada, clara, precisa y
                    minuciosa.
                </td>
                <td>
                    La mayor parte de la información presentada en la sumilla es poco actualizada, clara,
                    precisa y no es minuciosa.
                </td>
                <td>
                    La información presentada en la sumilla es muy desactualizada y no es clara ni precisa.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    <b>Descripción de los logros de aprendizajes</b>
                </td>
                <td>
                    Todos los logros de aprendizaje están muy bien organizados como unidades didácticas y
                    responden a la sumilla en forma lógica.
                </td>
                <td>
                    La mayoría de los logros de aprendizaje están organizados como unidades didácticas y
                    responden a la sumilla en forma lógica.
                </td>
                <td>
                    Pocos logros de aprendizaje están organizados como unidades didácticas y responden
                    parcialmente a la sumilla.
                </td>
                <td>
                    Los logros de aprendizaje no están organizados como unidades didácticas y no responden a la
                    sumilla.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    <b>Coherencia con las competencias</b>
                </td>
                <td>
                    La sumilla de la asignatura responde de manera muy coherente a varias competencias y poseen
                    alto nivel de coherencia con el proceso formativo de la carrera.
                </td>
                <td>
                    La sumilla de la asignatura responde de manera coherente con las competencias y poseen
                    adecuada coherencia con el proceso formativo de la carrera
                </td>
                <td>
                    La sumilla de la asignatura responde de manera poco coherente con las competencias y poseen
                    una baja coherencia con el proceso formativo de la carrera.
                </td>
                <td>
                    La sumilla de la asignatura no tiene vinculación con las competencias y no posee coherencia
                    con el proceso formativo de la carrera.
                </td>
                <td></td>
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
</div>
<br>
<div class="row">
    <div class="row pad-lft">
        <div class="row pad-lft">
            <div class="col-xs-5">
                <table class="table table-responsive table-bordered table-condensed"
                       style="font-size: 32px !important;">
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
                <table class="table table-responsive table-bordered table-condensed"
                       style="font-size: 32px; width: 60% !important;">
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
    </div>
</div>
<br>
<div class="row pad-lft">
    <div class="row pad-lft">
        <div class="col-xs-12">
            <p><b>14.4. Rúbrica para evaluar el silabo </b></p><br>
        </div>
    </div>
</div>
<br>
<div class="row">
    <div class="col-xs-12">
        <table class="table table-responsive table-bordered table-condensed"
               style="font-size: 32px; width:100% !important;">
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
                    La mayoría de elementos del sílabo no corresponden al esquema propuesto en el diseño
                    silabar.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    I. Información general
                </td>
                <td>
                    Tiene toda la información general solicitada en el esquema propuesto en el diseño
                    curricular.
                </td>
                <td>
                    Contiene información general de la asignatura, pero algunas de ellas no son coherentes con
                    el plan de estudio o la programación semestral.
                </td>
                <td>
                    Carece de información general de la asignatura o la mayoría de la información no es
                    coherente con el plan de estudios y la programación semestral.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    II. Sumilla
                </td>
                <td>
                    La sumilla que contiene el resumen de la asignatura, las competencias que vinculan la
                    asignatura con el perfil de egreso, esta con la unidad de competencia, las capacidades y los
                    problemas que resuelve en forma muy coherente.
                </td>
                <td>
                    La sumilla que contiene el resumen de la asignatura, las competencias que vinculan la
                    asignatura con el perfil de egreso, esta con la unidad de competencia, las capacidades y los
                    problemas que resuelve tiene algunas deficiencias e incoherencias.
                </td>
                <td>
                    La sumilla que contiene el resumen de la asignatura, las competencias que vinculan la
                    asignatura con el perfil de egreso, esta con la unidad de competencia, las capacidades y los
                    problemas que resuelve son muy deficientes y no son coherentes.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    III. Programación de contenidos, actividades y recursos
                </td>
                <td>
                    Las unidades didácticas programadas guardan relación con las capacidades, estas con los
                    contenidos declarativos procedimentales y actitudinales, los cuales se traducen en
                    actividades de aprendizaje y recursos en forma muy pertinente.
                </td>
                <td>
                    Las unidades didácticas programadas guardan relación con las capacidades, estas con los
                    contenidos declarativos procedimentales y actitudinales, los cuales se traducen en
                    actividades de aprendizaje y recursos en forma poco adecuada.
                </td>
                <td>
                    Las unidades didácticas programadas guardan relación con las capacidades, estas con los
                    contenidos declarativos procedimentales y actitudinales, los cuales se traducen en
                    actividades de aprendizaje y recursos en forma muy inadecuada.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    IV. Estrategias de Evaluación
                </td>
                <td>
                    Los procedimientos de evaluación articulan los indicadores de evaluación por cada unidad
                    didáctica, vinculados a los instrumentos, procedimientos y evidencias; articulados al
                    sistema de evaluación de modo coherente y adecuado a la asignatura.
                </td>
                <td>
                    Los procedimientos de evaluación articulan los indicadores de evaluación por cada unidad
                    didáctica, vinculados a los instrumentos, procedimientos y evidencias; articulados al
                    sistema de evaluación de modo poco coherente e inadecuado a la asignatura.
                </td>
                <td>
                    Los procedimientos de evaluación articulan los indicadores de evaluación por cada unidad
                    didáctica, vinculados a los instrumentos, procedimientos y evidencias; articulados al
                    sistema de evaluación de modo incoherente e inadecuado a la asignatura.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    V. Actividades complementarias
                </td>
                <td>
                    Las actividades de investigación formativa y responsabilidad social propuestas son
                    pertinentes y guardan relación con las capacidades y competencias de la asignatura.
                </td>
                <td>
                    Las actividades de investigación formativa y responsabilidad social propuestas son
                    pertinentes y guardan escasa relación con las capacidades y competencias de la asignatura.
                </td>
                <td>
                    Las actividades de investigación formativa y responsabilidad social propuestas son
                    pertinentes y no guardan ninguna relación con las capacidades y competencias de la
                    asignatura.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    VI. Tutoría y Consejería
                </td>
                <td>
                    Considera actividades de tutoría y consejería presencial y virtual, explicando claramente su
                    finalidad y proponiendo el horario y lugar para su ejecución.
                </td>
                <td>
                    Considera actividades de tutoría y consejería presencial, explicando medianamente su
                    finalidad y proponiendo el horario y lugar para su ejecución.
                </td>
                <td>
                    Considera actividades de tutoría y consejería presencial, no explica con claridad su
                    finalidad, el horario y lugar propuesto para su ejecución no es pertinente.
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    VII. Referencias Bibliográficas
                </td>
                <td>
                    Presenta referencias bibliográficas accesibles tanto en las bibliotecas de la UNASAM o Base
                    de Datos claramente identificadas
                </td>
                <td>
                    Presenta referencias bibliográficas accesibles tanto en las bibliotecas de la UNASAM o Base
                    de Datos con algunas deficiencias e imprecisiones.
                </td>
                <td>
                    Presenta referencias bibliográficas accesibles tanto en las bibliotecas de la UNASAM o Base
                    de Datos con muchas deficiencias e imprecisiones.
                </td>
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
</div>
<br>
<div class="row">
    <div class="row pad-lft">
        <div class="row pad-lft">
            <div class="col-xs-5">
                <table class="table table-responsive table-bordered table-condensed"
                       style="font-size: 32px !important;">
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
                <table class="table table-responsive table-bordered table-condensed"
                       style="font-size: 32px; width: 60% !important;">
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
    </div>
</div>