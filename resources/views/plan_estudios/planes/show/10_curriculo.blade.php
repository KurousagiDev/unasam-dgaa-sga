<div class="row no-break">
    <div class="col-xs-12 mar-btm pad-lft">
        <b>10. Implementación del currículo</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>10.1. Lineamientos metodológicos de enseñanza y aprendizaje</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <p>{!! nl2br($plan->lineamientos_metodologicos)!!}</p>
    </div>
</div>
<div class="row no-break">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>10.2. Lineamientos metodológicos de enseñanza y aprendizaje</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
       <table class="table table-bordered table-condensed">
           <thead>
           <tr>
               <th width="15%">Programa</th>
               <th width="15%">Proyecto</th>
               <th>Actividades de RSU</th>
               <th>Actividades de investigación formativa</th>
               <th>Asignaturas integradas</th>
           </tr>
           </thead>
           <tbody>
           @foreach($plan->vinculaciones as $key=>$vinculacion)
             @foreach($vinculacion->proyectos as $key2=>$proyecto)
                 @if($vinculacion->proyectos->count() > 0)
                     <tr>
                         @if($key2 == 0)
                             <td rowspan="{{$vinculacion->proyectos->count()}}">
                                 {{utf8_encode($vinculacion->programa)}}
                             </td>
                         @endif
                         <td>
                             {{utf8_encode($proyecto->nombre)}}
                         </td>
                         <td>
                             <ul>
                                 @foreach($proyecto->actividades_rsu as $rsu)
                                     <li>{{utf8_encode($rsu->descripcion)}}</li>
                                 @endforeach
                             </ul>
                         </td>
                         <td>
                             <ul>
                                 @foreach($proyecto->actividades_investigacion as $investigacion)
                                     <li>{{utf8_encode($investigacion->descripcion)}}</li>
                                 @endforeach
                             </ul>
                         </td>
                         <td>
                             <ul>
                                 @foreach($proyecto->asignaturas_integradas as $asignatura)
                                     <li>{{utf8_encode($asignatura->descripcion)}}</li>
                                 @endforeach
                             </ul>
                         </td>
                     </tr>
                 @else
                     <tr>
                         <td>
                             {{utf8_encode($vinculacion->programa)}}
                         </td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                     </tr>
                 @endif
             @endforeach
           @endforeach
           </tbody>
       </table>
    </div>
</div>
<div class="row no-break break-before">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>10.3. Líneas de investigación</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <p><b>10.3.1. Áreas OCDE</b></p><br>
    </div>
    @foreach($plan->lineasinvestigacion as $linea)
        <div class="col-xs-12">
            <br>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <p><b>{{utf8_encode($linea->linea)}}</b></p>
                </div>
            </div>
            <br>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <p><b>A. Líneas de investigación</b></p>
                </div>
                <div class="col-xs-12">
                    <p>{{utf8_encode($linea->definicion)}}</p>
                </div>
            </div>
            <br>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <p><b>B. Sublíneas de Investigación</b></p>
                </div>
                <div class="col-xs-12">
                    <p>{!! utf8_encode(nl2br($linea->objetivos))!!}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row no-break">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>10.4. Prácticas pre profesionales</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <p>{!! nl2br($plan->practicas_pre)!!}</p>
    </div>
</div>
<div class="row no-break break-before">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>10.5. Sistema de evaluación</b>
    </div>
    <div class="col-xs-12  mar-top pad-lft-2">
        <div class="pad-lft-2">
            <p>La implementación del sistema de valuación por
                competencias implica adoptar las bases teóricas y
                metodológicas de la evaluación auténtica, basada en los
                siguientes aspectos:</p>
            <p><b>• Evaluación auténtica.</b></p>
            <div class="row pad-lft">
                <p>
                    La evaluación auténtica o
                    alternativa, es una respuesta al cambio de paradigma
                    del
                    tradicional, cognoscitivista hacia uno centrado en
                    desempeños contextualizados y el desarrollo de
                    competencias; al centrarse en un estudiante real,
                    tomando en cuenta sus diferencias, su contexto y las
                    diferentes situaciones de aprendizaje significativas
                    y
                    complejas que enfrenta, tanto a nivel individual
                    como
                    grupal. </p>
                <p>Díaz Barriga (2010) añade que la evaluación auténtica
                    se caracteriza por demandar que los aprendices
                    resuelvan activamente tareas complejas y auténticas
                    mientras usan sus conocimientos previos, el
                    aprendizaje reciente y las habilidades relevantes
                    para la solución de problemas reales.</p>
            </div>
            <p><b>• Indicadores de desempeños.</b></p>
            <div class="row pad-lft">
                <p>
                    Son criterios que dan cuenta de la idoneidad con la
                    cual se llevar a cabo la unidad de competencia y de
                    manera específica cada elemento de competencia. Se
                    sugiere que cada indicador se acompañe de niveles de
                    logro para orientar la formación y evaluación del
                    desempeño de manera progresiva. </p>
            </div>
            <p><b>• Niveles de logro de aprendizaje</b></p>
            <div class="row pad-lft">
                <p>
                    Criterio de clasificación de los resultados de
                    aprendizaje; sirve para ubicar las unidades de
                    competencia de cada uno de los componentes
                    formativos en cada uno de los ciclos académicos. En
                    esta matriz de niveles de logro se pude discriminar
                    para los elementos de competencia o capacidades para
                    cada unidad didáctica de cada asignatura, esta tarea
                    puede ser realizar guía se sugieren tres niveles, en
                    función de su complejidad y de su relación
                    jerárquica: básico, intermedio y avanzado. </p>

                <div class="row pad-lft">
                    <p><b>- Nivel básico.</b>
                        Cimiento sobre el cual se
                        construirán los demás conocimientos, habilidades
                        y actitudes. En este nivel se espera que los
                        alumnos se familiaricen con los aprendizajes,
                        aunque todavía no se apliquen sistemáticamente o
                        se apliquen en entornos diseñados para logros
                        sencillos. </p>
                </div>
                <div class="row pad-lft">
                    <p><b>- Nivel intermedio.</b>
                        Estadio en el que se
                        consolidan los aprendizajes del nivel básico,
                        aplicándolos sistemáticamente en contextos más
                        complejos, menos controlados, pero aún con
                        asistencia del profesor. </p>
                </div>
                <div class="row pad-lft">
                    <p><b>- Nivel avanzado</b>
                        Grado de la formación en el
                        cual los alumnos actúan autónomamente y
                        evidencian sus aprendizajes empleándolos en
                        escenarios muy similares a las situaciones
                        profesionales o académicas reales; se produce
                        transferencia de saberes, de situaciones tipo a
                        situaciones desconocidas. </p>
                </div>
            </div>
            <p><b> • Instrumentos de evaluación.</b></p>
            <div class="row pad-lft">
                <p>
                    Son las técnicas e instrumentos
                    orientados a la evaluación de desempeños que pueden organizarse por
                    tipo de procedimiento o tipos de saberes. Los principales
                    instrumentos son: </p>
            </div>
            <br>
            <div class="row no-break">
                <div class="col-xs-12">
                    <table class="table table-responsive table-bordered table-condensed">
                        <thead>
                        <tr class="bg-gray">
                            <th class="text-center"><b>SABER</b></th>
                            <th class="text-center"><b>HACER</b></th>
                            <th class="text-center"><b>SER</b></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr align="center">
                            <td>
                                <p>- Organizadores de la información</p>
                                <p>- Práctica calificada</p>
                                <p>- Mapas conceptuales</p>
                                <p>- Escala de actitud</p>
                                <p>- Prueba mixta</p>
                                <p>- Prueba tipo ensayo</p>
                                <p>- Prueba objetiva</p>
                                <p>- Cuestionario</p>
                                <p>- Exposiciones orales</p>
                            </td>
                            <td>
                                <p>- Guía der observación de la práctica</p>
                                <p>- Guía de calificación de exposiciones</p>
                                <p>- Fichas grupales</p>
                                <p>- Apreciación de resultados</p>
                                <p>- Plan de seguimiento</p>
                                <p>- Rúbrica de evaluación</p>
                                <p>- Diario de aprendizaje</p>
                                <p>- Guía de evaluación de proyectos</p>
                                <p>- Guía de observación</p>
                                <p>- Plan de desarrollo</p>
                            </td>
                            <td>
                                <p>- Registro anecdótico</p>
                                <p>- Registro descriptico</p>
                                <p>- Lista de control</p>
                                <p>- Lista de cotejo</p>
                                <p>- Escala de estimación</p>
                                <p>- Coevaluación</p>
                                <p>- Autoevaluación</p>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <br>
            <p><b>• Evidencias o productos.</b></p>
            <div class="row pad-lft">
                <p>
                    Son las pruebas más importantes que debe
                    presentar el estudiante para demostrar el dominio de la unidad de
                    competencia y cada uno de sus elementos. Las evidencias son de
                    cuatro tipos: evidencias de conocimiento, evidencias de actitud,
                    evidencia de hacer y evidencias de productos (se indican productos
                    concretos a presentar). </p>
            </div>
            <br>
            <div class="row break-after">
                <div class="col-xs-12">
                    <table class="table table-responsive table-bordered table-condensed">
                        <thead>
                        <tr class="bg-gray">
                            <th class="text-center"><b>Evidencias de saber</b></th>
                            <th class="text-center"><b>Evidencias del hacer</b></th>
                            <th class="text-center"><b>Evidencias de Actitud</b></th>
                            <th class="text-center"><b>Evidencias de producto</b></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td><p>Son pruebas que buscan determinar dos aspectos, por
                                    un
                                    lado, la forma cómo interpreta, argumenta y propone
                                    el
                                    estudiante frente a determinados problemas o
                                    actividades, y por otro el conocimiento y
                                    comprensión de
                                    conceptos, teorías, procedimientos y técnicas.</p>
                            </td>
                            <td>
                                <p>
                                    Son pruebas de la manera de ejecutar determinados
                                    procedimientos y técnicas para realizar una
                                    actividad o tarea. Se evalúan generalmente mediante
                                    la observación sistemática, la entrevista y videos.
                                    En general, todo registro riguroso de la forma como
                                    una persona lleva a cabo una actividad es una
                                    evidencia del hacer.
                                </p>
                            </td>
                            <td>
                                <p>
                                    Son comportamientos o manifestaciones que evidencian
                                    la presencia o el grado de interiorización de
                                    valores, normas. Estas pruebas pueden ser
                                    indirectas, con frecuencia las evidencias de
                                    producto o del hacer dan cuenta de forma implícita
                                    de las actitudes de base.
                                </p>
                            </td>
                            <td>
                                <p>
                                    Son pruebas en las cuales se presentan productos de
                                    proceso o uno final, dan cuenta de los avances de
                                    los estudiantes en el logro de sus aprendizajes,
                                    vinculados a los criterios de desempeño, dentro de
                                    un marco de significación profesional. Este tipo de
                                    evidencias requiere conocer muy bien los
                                    requerimientos de calidad establecidos para los
                                    productos.
                                </p>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <br>
        </div>
    </div>
</div>
<div class="row no-break break-before break-after">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>10.6. Certificación progresiva</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <table class="table table-responsive table-bordered table-condensed">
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
                    <td>{{utf8_encode($certificacion->requisitos)}}</td>
                    <td>{{utf8_encode($certificacion->denominacioncertificado)}}</td>
                    <td>{{utf8_encode($certificacion->periodoevaluacion)}}</td>
                    <td>{{utf8_encode($certificacion->unidadresponsable)}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

    </div>
</div>