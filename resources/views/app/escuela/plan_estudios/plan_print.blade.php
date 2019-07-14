@extends('print.layout')
@section('content')
    <div class="container identificador"><br><br>
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px;">
                <h2 style="font-weight: 300 !important;font-size:65px">
                    <b>UNIVERSIDAD NACIONAL</b>
                </h2>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <h2 style="font-weight: 300 !important;font-size:65px">
                    <b>"SANTIAGO ANTÚNEZ DE MAYOLO"</b>
                </h2>
            </div>
        </div>
        <br><br><br>
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <img src="{{ public_path() .'/images/ESCUDO_OFICIAL_UNASAM.png'}}"
                     width="420px" height="505px" alt="Unasam">
            </div>
        </div>
        <br><br><br>
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <h3 style="font-weight: 300 !important; font-size:45px">
                    <b>FACULTAD DE {{$escuela->facultad->nombre}}</b>
                </h3>
            </div>
        </div>
        <br><br><br>
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <h3 style="font-weight: 300 !important; font-size:45px">
                    <b>CARRERA PROFESIONAL DE {{$escuela->nombre}}</b>
                </h3>
            </div>
        </div>
        <br><br><br>
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <h4 style="font-weight: 300 !important; font-size:40px">
                    <b>GRADO ACADÉMICO: {{$escuela->nombre_grado}}</b>
                </h4>
            </div>
        </div>
        <br><br>
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px;">
                <h4 style="font-weight: 300 !important;font-size:40px;">
                    <b>TÍTULO PROFESIONAL: {{$escuela->nombre_titulo_varon}}</b>
                </h4>
            </div>
        </div>
        <br><br><br><br>
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <h2 style="font-weight: 300 !important; font-size:50px">
                    <b>ACTUALIZACIÓN DE PLAN DE ESTUDIOS</b>
                    <br><br><br><b>2019</b>
                </h2>
            </div>
        </div>
        <br><br><br>
        <div class="row page">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <h5 style="font-weight: 300 !important;font-size:40px">
                    <b>Huaraz - Perú</b>
                </h5>
            </div>
        </div>
        <br><br>
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <h3 style="font-weight: 300 !important; font-size:45px;">
                    <b>DATOS GENERALES</b>
                </h3>
            </div>
        </div>
        <br><br><br>
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <h4 style="font-weight: 300 !important;font-size:45px;">
                    <b>Nombre de la carrera:</b> <br><br><br>{{$escuela->nombre}}
                </h4>
            </div>
        </div>
        <br><br><br>
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <h4 style="font-weight: 300 !important; font-size:45px;">
                    <b>Grado y título que otorga:</b>
                </h4>
            </div>
        </div>
        <br><br>
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <h4 style="font-weight: 300 !important; font-size:45px;">
                    Grado de {{$escuela->nombre_grado}}
                </h4>
                <br>
                <h4 style="font-weight: 300 !important; font-size:45px;">
                    Título profesional de {{$escuela->nombre_titulo_varon}}
                </h4>
            </div>
        </div>
        <br><br><br><br>
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <h4 style="font-weight: 300 !important; font-size:45px;">
                    <b>Duración:</b> <br><br>{{$escuela->duracion_semestres}} ciclos académicos
                </h4>
            </div>
        </div>
        <br><br><br><br>
        <div class="row page">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <h4 style="font-weight: 300 !important;font-size:45px;">
                    <b>Resoluciones de aprobación:</b>
                    @foreach($plan->resoluciones as $resolucion)
                        <br><br>- {{utf8_encode($resolucion->descripcion)}}
                    @endforeach
                </h4>
            </div>
        </div>
        <div class="row">
            <table class="table table-responsive table-bordered table-condensed"
                   style="font-size: 50px !important;  width: 100%" align="center">
                <thead>
                <tr>
                    <th><h4 align="center" style="font-size: 40px"><b>Aprobado por Resolución de Consejo de
                                Facultad: {{$plan->resolucion_aprobacion}}</b></h4></th>
                </tr>
                </thead>
            </table>
        </div>
        <div class="row page">
            <table class="table table-responsive table-bordered table-condensed"
                   style="width: 100%; font-size: 35px" align="center">
                <thead>
                <tr>
                    <th colspan="5"><h4 align="center" style="font-size: 40px"><b>Control del Documento</b></h4></th>
                </tr>
                <tr>
                    <th class="text-center">Denominación</th>
                    <th colspan="2" class="text-center">{{$plan->denominacion}}</th>
                    <th class="text-center">Código</th>
                    <th class="text-center">{{$plan->codigo}}</th>
                </tr>
                <tr>
                    <th width="15%" class="text-center">Acción</th>
                    <th width="20%" class="text-center">Cargo</th>
                    <th width="20%" class="text-center">Nombre</th>
                    <th width="15%" class="text-center">Fecha</th>
                    <th width="15%%" class="text-center">Firma y sello</th>
                </tr>
                </thead>
                <tbody>
                @foreach($plan->controldocumentos as $control)
                    <tr>
                        <td class="text-center">{{utf8_encode($control->accion)}}</td>
                        <td class="text-center">{{utf8_encode($control->cargo)}}</td>
                        <td class="text-center">{{utf8_encode($control->nombre)}}</td>
                        <td class="text-center">{{$control->fecha}}</td>
                        <td></td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="5" style="height: 8%"><h4 align="center" style="font-size: 40px"><b>Control de
                                cambios</b></h4></td>
                </tr>
                <tr>
                    <td width="15%" class="text-center"><b>Versión</b></td>
                    <td width="20%" class="text-center"><b>Aprobó</b></td>
                    <td width="10%" class="text-center"><b>Fecha de Aprobación</b></td>
                    <td width="15%" class="text-center"><b>Descripción del cambio</b></td>
                    <td width="15%" class="text-center"><b>Instrumento Aprobatorio</b></td>
                </tr>
                @foreach($plan->controlcambios as $cambio)
                    <tr>
                        <td class="text-center">{{$cambio->version}}</td>
                        <td class="text-center">{{utf8_encode($cambio->aprobo)}}</td>
                        <td class="text-center">{{$cambio->fecha_aprobacion}}</td>
                        <td class="text-center">{{utf8_encode($cambio->descripcion)}}</td>
                        <td class="text-center">{{utf8_encode($cambio->instrumento)}}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="row">
            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                <h4 style="font-weight: 300 !important; font-size: 50px">
                    <b>COMISIÓN DE PLAN DE ESTUDIOS ACTUALIZADO DE LA ESCUELA PROFESIONAL DE
                        {{$escuela->nombre}}</b>
                </h4>
                <br>
                <h5 style="font-weight: 300 !important; font-size: 50px">
                    Miembros de la Comisión de Plan de Estudios Actualizado de la Escuela Profesional de
                    {{$escuela->nombre}} de la Universidad Nacional Santiago Antúnez de Mayolo
                </h5>
            </div>
        </div>
        <br><br>
        <div class="row">
            <table class="table table-responsive table-bordered table-condensed"
                   style="width: 100%; font-size: 35px" align="center">
                <thead>
                <tr>
                    <th colspan="4"><h4 align="center" style="font-size: 35px"><b>Miembros de la comisión</b></h4></th>
                </tr>
                <tr>
                    <th width="15%" class="text-center">Cargo</th>
                    <th width="25%" class="text-center">Nombre</th>
                    <th width="25%" class="text-center">Vinculación</th>
                    <th width="15%" class="text-center">Firma</th>
                </tr>
                </thead>
                <tbody>
                @foreach($plan->comisionactualizacion as $comision)
                    <tr>
                        <td class="text-center">{{utf8_encode($comision->cargo)}}</td>
                        <td class="text-center">{{utf8_encode($comision->nombre)}}</td>
                        <td class="text-center">{{utf8_encode($comision->vinculacion)}}</td>
                        <td></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <br><br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>1. Descripción de la carrera</b></p><br>
                <div class="row mar-lft">
                    <p><b>1.1. Datos generales de la carrera</b></p><br>
                    <div class="row mar-lft">
                        <div class="col-xs-5">
                            <p><b>A.</b> Facultad</p>
                        </div>
                        <div class="col-xs-7">
                            <p>: {{$escuela->facultad->nombre}}</p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-5">
                            <p><b>B.</b> Escuela Académico Profesional</p>
                        </div>
                        <div class="col-xs-7">
                            <p>: {{$escuela->nombre}}</p>
                        </div>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-5">
                            <p><b>C.</b> Año de creación</p>
                        </div>
                        <div class="col-xs-6">
                            <p>: {{$plan->creacion}}</p>
                        </div>
                    </div>
                    <br>
                    <div class="col-xs-12">
                        <p><b>1.2. Bases legales</b></p>
                        @foreach($plan->baseslegales as $base)
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>- </b>{{utf8_encode($base->nombre)}}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <br><br>
                    <div class="col-xs-12">
                        <p><b>1.3. Misión y visión de la universidad</b></p><br>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>1.3.1. Nuestra Misión</b></p>
                                <div class="row mar-lft">
                                    <div class="col-xs-12">
                                        <p>{{utf8_encode($plan->misionu->descripcion_mision)}}</p>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="col-xs-12">
                                <p><b>1.3.2. Nuestra Visión</b></p>
                                <div class="row mar-lft">
                                    <div class="col-xs-12">
                                        <p>{{utf8_encode($plan->visionu->descripcion_vision)}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br><br>
                    <div class="col-xs-12">
                        <p><b>1.4. Misión y visión de la facultad</b></p>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>1.4.1. Nuestra Misión</b></p>
                                <div class="row mar-lft">
                                    <div class="col-xs-12">
                                        <p>{{utf8_encode($plan->mision->descripcion_mision)}}</p>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="col-xs-12">
                                <p><b>1.4.2. Nuestra Visión</b></p>
                                <div class="row mar-lft">
                                    <div class="col-xs-12">
                                        <p>{{utf8_encode($plan->vision->descripcion_vision)}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br><br>
                    <div class="col-xs-12">
                        <p><b>1.5. Justificación de la Actualización del Plan de Estudios </b></p>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p>{!! nl2br($plan->justificacion) !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br><br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>2. Diagnóstico de la carrera profesional de {{utf8_encode(strtolower($escuela->nombre))}}</b></p>
                <br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>2.1. Análisis situacional - FODA</b></p><br>
                        <div class="row mar-lft">
                            <div class="row mar-lft">
                                <div class="row mar-lft">
                                    <div class="row mar-lft">
                                        @foreach($plan->diagnosticocarrera as $diagnostico)
                                            <div class="col-xs-12">
                                                <p><b>- {{utf8_encode($diagnostico->titulo)}}</b></p><br>
                                                <table class="table table-responsive table-bordered table-condensed"
                                                       style="border-radius: 50px; !important; width: 100%; font-size: 32px;"
                                                       align="center">
                                                    <tr>
                                                        <td width="50%"><b>FORTALEZAS</b></td>
                                                        <td><b>DEBILIDADES</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td><p>{!! utf8_encode(nl2br($diagnostico->fortalezas)) !!}</p></td>
                                                        <td><p>{!! utf8_encode(nl2br($diagnostico->debilidades)) !!}</p></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>OPORTUNIDADES</b></td>
                                                        <td><b>AMENAZAS</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td><p>{!! utf8_encode(nl2br($diagnostico->oportunidades)) !!}</p></td>
                                                        <td><p>{!! utf8_encode(nl2br($diagnostico->amenazas)) !!}</p></td>
                                                    </tr>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                                <br><br>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>3. Modelo educativo de la universidad</b></p>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>3.1. Exposición del modelo educativo para la UNASAM</b></p>
                        <br>
                        <div class="row mar-lft">
                            <p>Un modelo educativo es una representación de un sistema, sus características y funciones
                                como institución académica, donde intervienen los estudiantes, profesores, directivos y
                                trabajadores que interactúan en el proceso de formación profesional. Todo ello refleja
                                las relaciones que se establecen entre ellos, la comunidad y las estructuras de
                                dirección, buscando alcanzar fines formativos en la sociedad actual.
                            </p>
                            <p>
                                Un modelo educativo es la imagen o representación del conjunto de relaciones que definen
                                el proceso educativo con miras a su mejor entendimiento. Se constituye en un marco
                                referencial teórico-práctico que permite entender implicaciones, alcances, limitaciones
                                y debilidades de un sistema formativo (Tobón, 2008).
                            </p>
                            <p>
                                El modelo de formación por competencias, como nuevo paradigma educativo, tiene una
                                serie de principios en los cuales hay amplio acuerdo, sin dejar de lado que persisten
                                diferencias de interpretación y puesta en escena.
                            </p>
                            <p>
                                Los principios con mayor consenso son:
                            </p>
                            <p><b>Pertinencia.</b>Las instituciones educativas deben generar sus propuestas de
                                formación articulando su visión y filosofía con los retos del contexto y las políticas
                                educativas vigentes.</p>
                            <p><b>Calidad. </b>
                                Los procesos educativos deben asegurar la calidad del aprendizaje en
                                correspondencia con un determinado perfil de formación, considerando la participación
                                de la comunidad.
                            </p>
                            <p><b>Formar competencias.</b>
                                Los maestros y maestras deben orientar sus acciones a formar
                                competencias y no a enseñar contenidos, los cuales deben ser solo medios.
                            </p>
                            <p><b>Papel del docente</b>
                                Los maestros y las maestras deben ser ante todo guías, dinamizadores y
                                mediadores, para que los estudiantes aprendan y refuercen sus competencias. No deben ser
                                solo transmisores de contenidos.
                            </p>
                            <p><b>Generación del cambio.</b>
                                El cambio educativo se genera mediante la reflexión y la
                                formación de directivos, maestras y maestros. No se genera en las políticas ni en las
                                reformas del currículo.
                            </p>
                            <p><b>Esencia de las competencias.</b>
                                Las competencias son actuaciones o desempeños ante
                                actividades y situaciones cotidianas que articulan y movilizan recursos personales y
                                del contexto externo.
                            </p>
                            <p><b>Componentes de una competencia.</b>
                                Lo más acordado es que una competencia se compone de
                                conocimientos, habilidades y actitudes en forma articulada.
                            </p>
                        </div>
                        <br>
                        <div class="row mar-lft">
                            <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                                <img src="{{ public_path() .'/images/ModeloEducativo.png'}}"
                                     width="980px" height="735px" alt="Unasam">
                            </div>
                        </div>
                    </div>
                </div>
                <br><br><br><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>3.2. Fundamentación del modelo educativo</b></p>
                        <br>
                        <div class="row mar-lft">
                            <div class="col-xs-12" style="padding-top-top: 10px">
                                <p><b>El modelo educativo UNASAM se fundamenta en:</b></p>
                                <p><b>1. Nuestra visión: </b>En el 2020 seremos una universidad de calidad, acreditada e
                                    internacionalizada, pertinente a las necesidades de la sociedad.</p>
                                <p><b>2. Nuestra misión: </b>Aunar esfuerzos y recursos para el desarrollo de las
                                    condiciones académicas, institucionales y sociales necesarias para el desarrollo.
                                </p>
                                <p><b>3. Son principios de la Universidad </b>(Art. 6 Estatuto UNASAM, 2015):</p>
                                <div class="row mar-lft">
                                    <p> a. Afirmación de la vida y dignidad humana. <br>
                                        b. Autonomía. <br>
                                        c. Búsqueda y difusión de la verdad. <br>
                                        d. Calidad académica. <br>
                                        e. Creatividad e innovación. <br>
                                        f. Democracia institucional. <br>
                                        g. Espíritu crítico y de investigación. <br>
                                        h. Ética pública y profesional. <br>
                                        i. Interés superior del estudiante. <br>
                                        j. Internacionalización. <br>
                                        k. Libertad de cátedra. <br>
                                        l. Mejoramiento continuo de la calidad académica. <br>
                                        m. Meritocracia. <br>
                                        n. Pertinencia y compromiso con el desarrollo del país. <br>
                                        o. Pertinencia de la enseñanza e investigación con la realidad social. <br>
                                        p. Pluralismo, tolerancia, diálogo intercultural e inclusión. <br>
                                        q. Rechazo a toda forma de violencia, intolerancia y discriminación. <br>
                                    </p>
                                </div>
                                <p><b>4. Son fines de la Universidad</b> (Art. 7 Estatuto UNASAM, 2015):</p>
                                <div class="row mar-lft">
                                    <p>
                                        a. Afirmar y transmitir la diversidad de identidades culturales del país. <br>
                                        b. Colaborar de modo eficaz en la afirmación de la democracia, el estado de
                                        derecho y la inclusión social. <br>
                                        c. Difundir el conocimiento universal en beneficio de la humanidad. <br>
                                        d. Formar profesionales de alta calidad de manera integral y con pleno sentido
                                        de responsabilidad social de acuerdo a las necesidades del país. <br>
                                        e. Formar profesionales libres en una sociedad libre. <br>
                                        f. Realizar y promover la investigación científica, tecnológica y humanística y
                                        la creación intelectual y artística. <br>
                                        g. Servir a la comunidad y al desarrollo integral. <br>
                                        h. Preservar, acrecentar y transmitir de modo permanente la herencia científica,
                                        tecnológica, cultural y artística de la humanidad. <br>
                                        i. Proyectar a la comunidad sus acciones y servicios para promover su cambio y
                                        desarrollo. <br>
                                        j. Promover el desarrollo humano sostenible en el ámbito local, regional,
                                        nacional y mundial. <br>

                                    </p>
                                </div>
                                <p><b>5. Son valores de la Universidad </b> (Art. 8 Estatuto UNASAM, 2015):</p>
                                <div class="row mar-lft">
                                    <p>
                                        a. Equidad. <br>
                                        b. Ética. <br>
                                        c. Igualdad. <br>
                                        d. Honestidad. <br>
                                        e. Justicia. <br>
                                        f. Libertad de pensamiento y opinión. <br>
                                        g. Puntualidad. <br>
                                        h. Respeto. <br>
                                        i. Responsabilidad Social. <br>
                                        j. Tolerancia. <br>
                                        k. Transparencia. <br>
                                        l. Veracidad. <br>
                                    </p>
                                </div>
                                <p><b>6. Principios filosóficos, epistemológicos y psicopedagógicos. </b> Los pilares
                                    que sustentan el modelo educativo UNASAM son:</p>
                                <div class="row mar-lft">
                                    <p><b>a. Los principios filosóficos</b> se sustentan en una formación humanística,
                                        ética, la práctica de valores democráticos, interculturales y el compromiso con
                                        su entorno social y cultural.<br></p>
                                    <p><b>b. Los principios epistemológicos</b> se fundamentan en el dominio profundo de
                                        la disciplina, y la capacidad de generar nuevos conocimientos a través de la
                                        investigación y la difusión y desarrollo de la ciencia; capacidad de generar la
                                        innovación y la atención a la problemática regional y nacional. <br></p>
                                    <p><b>c. Los principios socioeconómicos y culturales</b> permiten tener una clara
                                        comprensión del modelo vigente, caracterizado por la sociedad del conocimiento,
                                        globalizada y virtualizada; que constituyen una totalidad de partes
                                        interdependientes e interrelacionadas (que funcionan armónicamente), a través de
                                        una estructura compleja de grupos e individuos, que se mantiene unida por una
                                        maraña de relaciones sociales. Un sistema de instituciones relacionadas entre sí
                                        y que reaccionan recíprocamente. Puede considerarse como un todo que funciona,
                                        o un sistema que opera. Los distintos componentes constantemente actúan y
                                        reaccionan entre sí, adaptándose por sí mismos o preparándose de distintas
                                        maneras para los cambios o procesos que se producen en otros segmentos (Tobón,
                                        2010). <br></p>
                                    <p><b>d. Los principios psicopedagógicos</b> se basan en el enfoque
                                        socio-constructivista que permita la atención oportuna al estudiante en su
                                        formación profesional, según sus características biopsicosociales, desde una
                                        postura social y comprometida con su entorno cultural, ubicando al estudiante en
                                        el centro del proceso educativo, capaz de auto regular su aprendizaje y de
                                        aprender a aprender a lo largo de la vida. <br></p>
                                </div>
                                <p><b>7. Diseño curricular. </b></p>
                                <p>La universidad determina el diseño curricular de cada carrera, en los niveles de
                                    enseñanza respectivos, de acuerdo a las necesidades nacionales y regionales que
                                    contribuyan al desarrollo del país. Todas las carreras en la etapa de pregrado se
                                    pueden diseñar, según módulos de competencia profesional, de manera tal que al
                                    concluir el estudio de estos módulos se permita obtener un certificado, para
                                    facilitar la incorporación al mercado laboral. Para la obtención del certificado, el
                                    estudiante debe elaborar y sustentar un proyecto que demuestre la competencia
                                    alcanzada.</p>
                                <p>La universidad determina en la estructura curricular el nivel de estudios de
                                    pregrado, la pertinencia y duración de las prácticas preprofesionales, de acuerdo a
                                    sus especialidades. El currículo se debe actualizar cada tres (3) años o cuando sea
                                    conveniente, según los avances científicos y tecnológicos.
                                    El modelo de diseño curricular adoptado será la programación semestral de
                                    componentes curriculares que integren Los estudios generales son obligatorios y los
                                    estudios específicos y de especialidad de pregrado de modo integrado y secuencial;
                                    para lo cual se deben tener claramente definidos los elementos variantes e
                                    invariantes del currículo, tales como la duración semestral de los componentes
                                    curriculares, concepto de crédito, número de créditos por semestre, total de
                                    créditos por carrera, números de créditos por semestre, la flexibilidad curricular,
                                    etc.</p>
                                <p>Las prácticas preprofesionales y el trabajo de fin de carrera profesional,
                                    incluidos en el plan de estudios, están relacionados con el proyecto educativo y
                                    pueden estar vinculadas con la labor de extensión y proyección social.</p>

                                <p><b>8. Currículo por competencias. </b></p>
                                <p>Por las características de nuestro tiempo, se requiere adoptar una concepción
                                    sistémica compleja de la formación por competencias que nos permita entenderla como
                                    un conjunto de procesos complejos de desempeño con idoneidad en determinados
                                    contextos, integrando diferentes saberes (saber ser, saber hacer, saber conocer y
                                    saber convivir), para realizar actividades y/o resolver problemas con sentido de
                                    reto, motivación, flexibilidad, creatividad, comprensión y emprendimiento, dentro de
                                    una perspectiva de procesamiento meta cognitivo, mejoramiento continuo y compromiso
                                    ético, con la meta de contribuir al desarrollo personal, la construcción y
                                    afianzamiento del tejido social, la búsqueda continua del desarrollo
                                    económico-empresarial sostenible, y el cuidado y protección del ambiente y de las
                                    especies vivas (Tobón, 2012).</p>
                                <p>La implementación de la formación por competencias demanda una transformación
                                    radical, pero paulatina; puesto que todo paradigma educativo, implica cambios en la
                                    manera de hacer docencia, la organización del sistema educativo, en la reflexión
                                    pedagógica y sobre todo de los esquemas de formación tan arraigados por la
                                    tradición.</p>
                                <p>El desarrollo de las competencias, al requerir de aprendizajes significativos,
                                    implica a los docentes abordar los procesos cognitivos e intelectivos de manera
                                    individual dentro del proceso de formación del estudiante, sin ello no se podrían
                                    lograr los niveles de comprensión que el estudiante necesita de los procesos que se
                                    dan dentro del aprendizaje.
                                </p>
                                <p><b>9. Estudios generales de pregrado. </b></p>
                                <p>Son los estudios que proporcionan la formación básica e integral de los estudiantes,
                                    en orden de formación humana y académica, ética de investigación y responsabilidad
                                    social, de tal modo que preparen para su desenvolvimiento consciente y responsable
                                    en la vida social y los cualifiquen para seguir estudios de especialidad académicos
                                    o profesionales. Los es-tudios generales tienen una duración no menor de 35
                                    créditos. </p>
                                <p><b>10. Estudios específicos y de especialidad de pregrado. </b></p>
                                <p>Son los estudios que proporcionan los conocimientos propios de la profesión y
                                    especialidad correspondiente. El periodo de estudios debe tener una duración no
                                    menor de ciento sesenta y cinco (165) créditos. Las asignaturas deben ser dictadas
                                    por docentes de la especialidad. </p>
                                <p><b>11. Competencias genéricas. </b></p>
                                <p>Las competencias genéricas son los saberes que engloban desempeños referidos
                                    principalmente a la interacción humana, figuran en el modelo educativo de la UNASAM
                                    y pretenden ser ajustadas a las necesidades de un mundo globalizado, competitivo,
                                    dinámico y altamente informatizado. Son comunes a todas las carreras ofertadas por
                                    la universidad. Orientan la construcción de las unidades de competencia y los
                                    módulos o asignaturas de estudios general del pregrado.</p>
                                <p>Las competencias genéricas se dividen en:</p>
                                <div class="row mar-lft">
                                    <p><b>• Competencias instrumentales,</b> de orden metodológico o de procedimiento,
                                        tales
                                        como
                                        la capacidad de análisis y síntesis, de organización y planificación, y de
                                        gestión
                                        de información.</p>
                                    <p><b>• Competencias personales,</b> tales como la capacidad para el trabajo en
                                        equipo, la
                                        habilidad para el manejo de las relaciones interpersonales y el compromiso
                                        ético.</p>
                                    <p><b> • Competencias sistémicas</b>, que se manifiestan en el aprendizaje autónomo,
                                        la
                                        adaptación a nuevas situaciones, la creatividad y el liderazgo, entre
                                        otras.</p>
                                </div>
                                <p><b>12. Competencias específicas. </b></p>
                                <p>Las competencias específicas son el conjunto de capacidades expresadas como
                                    desempeños propios de cada profesión; en aquellos aspectos aplicativos en los que
                                    son predominantes, están conformadas por el conjunto de conocimientos, habilidades,
                                    destrezas, actitudes y valores propios de su disciplina, objeto de estudio y campo
                                    de acción. A través de las unidades de competencia orientan la construcción de los
                                    estudios específicos y de especialidad del pregrado. </p>
                                <p><b>13. Perfil del estudiante. </b></p>
                                <p>El perfil del estudiante es un documento público que explicita las competencias y
                                    capacidades que demostrarán los estudiantes antes o al culminar su formación
                                    académica en la carrera, para el cual la universidad asume el compromiso de
                                    formación o identifica los requerimientos, y se constituye en el eje fundamental de
                                    elaboración y actualización de los planes de estudio. Deben diseñarse los perfiles
                                    del ingresante y del egresado. </p>
                                <p><b>14. Perfil de ingreso. </b></p>
                                <p>Descripción de las características necesarias (competencias, habilidades, cualidades,
                                    valores) que orientan la admisión a un programa. </p>
                                <p><b>15. Perfil de egreso. </b></p>
                                <p>Características (competencias, habilidades, cualidades, valores) que deben lograr los
                                    estudiantes como resultado de la conclusión del proceso de formación profesional.
                                    El perfil de egreso lo conforman las competencias genéricas y específicas. </p>
                                <p><b>16. Perfil profesional. </b></p>
                                <p>Describen las características del logro de los objetivos educacionales de la carrera
                                    alcanzados después de haber egresado y responden a las necesidades del ejercicio de
                                    la profesión como parte de su desempeño profesional. </p>
                                <p><b>17. Perfil del docente. </b></p>
                                <p>El perfil del docente requiere definir cuáles son los desempeños profesionales,
                                    laborales y académicos que debe ostentar el académico que aspira a hacer docencia
                                    universitaria en una determinada carrera. Estas características son indispensables
                                    para acceder a la cátedra universitaria y deben comprender un conjunto de
                                    competencias acordes a las necesidades del modelo educativo, la formación académica
                                    del más alto nivel en la carrera, formación didáctica, la actualización científico
                                    técnica, el dominio de las NTICs, etc. </p>
                                <p><b>18. Plan de estudios. </b></p>
                                <p>Conjunto de asignaturas ordenadas por criterios de secuencialidad y complejidad que
                                    constituyen la propuesta de formación del currículo. Constituye el proceso de
                                    formalización de una serie de decisiones curriculares de organización de sus
                                    componentes (asignaturas, cursos, talleres, seminarios, etc.) adoptadas en el
                                    momento determinado en función de una serie de criterios claramente establecidos.
                                    Los perfiles son la fuente de construcción del plan de estudios. Luego, debe
                                    establecerse el número de componentes curriculares de estudios generales y de
                                    formación específicas y de especialidad a lo largo de la formación profesional, la
                                    incorporación de componentes curriculares que desarrollen e integren las acciones
                                    de investigación y responsabilidad social, etc. </p>
                                <p>
                                    El plan de estudios proporciona una sólida base científica y humanista, con sentido
                                    de responsabilidad social, y se desarrolla en las siguientes áreas: estudios
                                    generales, estudios específicos y de especialidad.
                                </p>
                                <p><b>19. Flexibilidad curricular. </b></p>
                                <p>El concepto de flexibilidad curricular debe romper con la tradición del currículo
                                    rígido e invariante para dar paso a la integración por un lado de la posibilidad de
                                    evaluar anualmente los perfiles, planes de estudio y las sumillas e incorporar
                                    actualizaciones producto de las investigaciones, y por otro lado la presencia de
                                    determinado número de créditos de los componentes curriculares electivos, capaces de
                                    desarrollarlos dentro de la carrera o en otras carreras o universidades,
                                    posibilitando la movilidad académica de los estudiantes. </p>
                                <p>
                                    El plan de estudios permite que el estudiante elija un determinado número de
                                    asignaturas electivas y de otros planes de estudio de carreras profesionales afines
                                    de la institución o de otras universidades.
                                </p>
                                <p><b>20. La interdisciplinariedad en la UNASAM. </b></p>
                                <p>Se aspira a que los conocimientos, y las investigaciones conduzcan a la integración o
                                    creación de estructuras, infraestructuras y mecanismos comunes a las distintas
                                    disciplinas y profesiones; posibilitando la integración y compatibilidad
                                    metodológica. Los enfoques interdisciplinarios son necesarios para el desarrollo
                                    científico e intelectual, la coherencia entre el saber y la atención a los
                                    problemas tratados por más de una disciplina y la atención a los problemas que
                                    aquejan a las comunidades humanas desde enfoques pluri, trans y multidisciplinarios
                                    de modo complementario y manteniendo su relativa autonomía. Se debe entender que
                                    constituyendo una característica básica la formación profesional como disciplinar,
                                    la interdisciplinariedad debe iniciarse en el pregrado y profundizarse en el Post
                                    Grado. </p>
                                <p><b>21. Lineamientos metodológicos. </b></p>
                                <p>El proceso de enseñanza y aprendizaje se fundamenta en el paradigma socio
                                    constructivista; que concibe a la enseñanza como un proceso de interacciones
                                    comunicativas entre el estudiante, el objeto de estudio y el docente quienes
                                    interactúan constructivamente, donde el docente es un mediador efectivo y
                                    problematizador del estudiante. El aprendizaje entendido como un proceso sináptico
                                    producido por el estudiante en su interacción con su objeto de estudio o sus
                                    compañeros, mediado por el docente como facilitador, problematizador de procesos
                                    cognitivos y meta cognitivos. Los procesos de enseñanza y aprendizaje cuestionan
                                    los modelos conductistas, frontales, expositivos, reproductivos; para asumir una
                                    enseñanza y aprendizaje como procesos de investigación, acción y reflexión
                                    permanente entre el aprendiz y su objeto de estudio. Con la finalidad de formar
                                    aprendices estratégicos, es decir, formar aprendices autónomos, críticos y capaces
                                    de aprender a aprender permanentemente (Huerta, 2015). </p>
                                <p>
                                    En la UNASAM se pone en práctica una diversidad de métodos de enseñanza, todas ellas
                                    centradas en el aprendizaje, capaces de promover la investigación, la transformación
                                    de la información en conocimiento, la producción de nuevos conocimientos, la
                                    generación de tecnologías, incluyendo las NTICs, cuestionando los métodos de
                                    enseñanza expositiva, reproductiva y mecanicista.
                                </p>
                                <p><b>22. Lineamientos para la investigación. </b></p>
                                <p>La investigación es la razón de ser de la universidad, por lo tanto, la formación
                                    profesional debe privilegiar la actividad de investigación en múltiples formas.
                                    Desde esta perspectiva se debe potenciar y practicar la investigación formativa,
                                    incorporando a los estudiantes en diferentes procesos y etapas y estrategias de
                                    investigación en cada uno de los componentes curriculares; así como la
                                    investigación de fin de carrera. </p>
                                <p>
                                    De la misma forma fomentar en los docentes el desarrollo de la investigación
                                    disciplinar como interdisciplinaria, como investigación formativa y de fin de
                                    carrera, involucrando a los estudiantes en este proceso a través de las Unidades de
                                    Investigación de cada Facultad y la Oficina General de Investigación y Cooperación
                                    Técnica de la UNASAM.
                                </p>
                                <p>
                                    El desarrollo tecnológico, corresponde a la generación de conocimientos científicos
                                    y tecnológicos traducidos en la aplicación del conocimiento científico a las
                                    necesidades local, regional, o nacional; se demuestran en la generación de patentes
                                    y generación de la propiedad intelectual.
                                </p>
                                <p>
                                    La innovación corresponde al proceso de generación de la transferencia tecnológica y
                                    propiamente a la posibilidad de usufructo individual o colectivo de los resultados
                                    de la investigación y desarrollo. Se evidencia en mejoramiento de las condiciones de
                                    vida gracias al desarrollo de la ciencia y la tecnología.
                                </p>
                                <p><b>23. Lineamientos de responsabilidad social universitaria. </b></p>
                                <p>La responsabilidad social universitaria es la gestión ética y eficaz del impacto
                                    generado por la universidad en la sociedad debido al ejercicio de sus funciones:
                                    académica, de investigación y de servicios de extensión y participación en el
                                    desarrollo nacional en sus diferentes niveles y dimensiones; incluye la gestión del
                                    impacto producido por las relaciones entre los miembros de la comunidad
                                    universitaria, sobre el ambiente, y sobre otras organizaciones públicas y privadas
                                    que se constituyen en partes interesadas. </p>
                                <p>
                                    La responsabilidad social universitaria es fundamento de la vida universitaria,
                                    contribuye al desarrollo sostenible y al bienestar de la sociedad. Compromete a toda
                                    la comunidad universitaria.
                                </p>
                                <p>
                                    Cada universidad promueve la implementación de la responsabilidad social y reconoce
                                    los esfuerzos de las instancias y los miembros de la comunidad universitaria para
                                    este propósito; teniendo un mínimo de inversión de 2% de su presupuesto en esta
                                    materia y establecen los mecanismos que incentiven su desarrollo mediante proyectos
                                    de responsabilidad social, la creación de fondos concursables para estos efectos.
                                    El proceso de acreditación universitaria hace suyo el enfoque de responsabilidad
                                    social y lo concretiza en los estándares de acreditación, en las dimensiones
                                    académicas, de investigación, de participación el desarrollo social y servicios de
                                    extensión, ambiental e institucional, respectivamente (Art. 123 y 124 Ley 30220)
                                </p>
                                <p><b>24. Tutoría. </b></p>
                                <p>La tutoría es entendida como un espacio de interrelación comunicativa entre el
                                    docente y los estudiantes, en el cual se desarrolla un proceso de permanente
                                    acompañamiento, guía y orientación académica que permite al estudiante enfrentar con
                                    éxito sus dificultades y retos académicos. Este proceso debe implicar implementar
                                    una Unidad de Tutoría en cada facultad y una Oficina General de Tutoría
                                    Universitaria, a cargo de docentes y/o especialistas. </p>
                                <p><b>25. Evaluación. </b></p>
                                <p>La evaluación autentica es el sustento de la evaluación de desempeños; es un proceso
                                    integral, sistemático que tiene propósitos diagnósticos, formativo y sumativo de
                                    todos los componentes del sistema educativo y no únicamente de los aprendizajes. La
                                    evaluación de los aprendizajes es un proceso, a través del cual se observa, recoge y
                                    analiza información relevante, respecto del proceso de aprendizaje de los
                                    estudiantes, con la finalidad de reflexionar, emitir juicios de valor y tomar
                                    decisiones pertinentes y oportunas para optimizarlo. La escala de calificación para
                                    la evaluación de los aprendizajes será de 0 a 20, considerando a 11 como nota
                                    aprobatoria. </p>
                                <p><b>26. Mejora continua. </b></p>
                                <p>Los sistemas de gestión de calidad priorizan el proceso de autoevaluación como un eje
                                    de identificación de fortalezas y debilidades, los cuales servirán de base para
                                    desarrollar la metodología del enfoque de procesos: planificar, hacer, verificar y
                                    actuar y el enfoque sistémico: entrada proceso y salida con el respectivo proceso
                                    de realimentación; con los cuales se asume que la formación profesional debe ser
                                    evaluada permanentemente para mejorar la calidad del servicio educativo. </p>
                                <p><b>27. Gestión y recursos. </b></p>
                                <div class="row mar-lft">
                                    <p>Constituyen dos componentes distintos y a la vez complementarios.</p>
                                    <p><b>a. La gestión</b> universitaria garantiza una adecuada previsión,
                                        implementación y
                                        control de sistemas, procesos y recursos conducentes a optimizar la formación
                                        profesional, la investigación y la extensión universitaria y proyección
                                        social.</p>
                                    <p><b>b. Los recursos</b> constituyen los bienes y servicios, materiales, los
                                        recursos económicos ordinarios y extraordinarios, así como los recursos humanos,
                                        los
                                        cuales proporcionan la sostenibilidad del sistema universitario.</p>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>3.3. Fundamentación de la carrera profesional</b></p>
                                <div class="row mar-lft">
                                    <div class="col-xs-12" style="padding-top-top: 10px">
                                        <p>{!! nl2br($plan->fundamentacion_carrera) !!}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>3.4. Objetivos educacionales de la formación profesional</b></p><br>
                                @foreach($plan->objetivos as $objetivo)
                                    <div class="row mar-lft">
                                        <div class="row mar-lft">
                                            <div class="col-xs-12" style="padding-top-top: 10px">
                                                <p>- {{utf8_encode($objetivo->descripcion)}}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <br>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>3.5. Perfil del ingresante</b></p><br>
                                <div class="row mar-lft">
                                    <div class="col-xs-12" style="padding-top-top: 10px">
                                        <p><b>3.5.1. Competencias académicas</b></p><br>
                                        @foreach($plan->competenciasacademicas as $compe)
                                            <div class="row mar-lft">
                                                <p><b>- </b>{{utf8_encode($compe->descripcion)}}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <br>
                                <div class="row mar-lft">
                                    <div class="col-xs-12" style="padding-top-top: 10px">
                                        <p><b>3.5.2. Requisitos de postulación e ingreso</b></p>
                                        <div class="row mar-lft">
                                            <p>{!!  nl2br($plan->requisitos_ingreso) !!}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>4. Perfil del egresado</b></p>
                <div class="row mar-lft">
                    <div class="row mar-lft">
                        <div class="col-xs-12">
                            <p><b>4.1. Competencias genéricas</b></p>
                            @foreach($plan->modelo_educativo->competenciasgenericas as $genericas)
                                <br>
                                <div class="row mar-lft">
                                    <div class="row mar-lft">
                                        <div class="row mar-lft">
                                            <div class="col-xs-12">
                                                <p><b>- </b>{{utf8_encode($genericas->descripcion)}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <br>
                        <div class="col-xs-12">
                            <p><b>4.2. Competencias específicas</b></p>
                            @foreach($plan->areasdesempenio as $area)
                                @foreach($area->competenciasespecificas as $especifica)
                                    <br>
                                    <div class="row mar-lft">
                                        <div class="row mar-lft">
                                            <div class="row mar-lft">
                                                <p><b>- </b>{{utf8_encode($especifica->descripcion)}}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>5. Área de formación general</b></p>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p>Mapa de competencias genéricas</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mar-lft page">
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed"
                       style="width: 100%; font-size: 30px !important;">
                    <thead>
                    <tr>
                        <th>Competencias genéricas</th>
                        <th>Unidades de competencia</th>
                        <th>Asignaturas</th>
                        <th width="38%">Capacidades</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($plan->modelo_educativo->competenciasgenericas as $num=>$generica)
                        @foreach($generica->unidadescompetenciasgenericas as $key=>$unigenerica)
                            @if($key==0)
                                <tr>
                                    <td rowspan="{{count($generica->unidadescompetenciasgenericas)}}">
                                        <b>CG{{$num+1}}. </b>{{utf8_encode($generica->descripcion)}}</td>
                                    @if($plan->escuela_id==(int)($unigenerica->escuela_id))
                                        <td><b>{{$unigenerica->codigo}}
                                                .</b> {{utf8_encode($unigenerica->descripcion)}}</td>
                                        <td>@foreach($unigenerica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $numc=>$curso)
                                                {{$curso->Nombre}}
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach($unigenerica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $curso)
                                                @foreach($curso->capacidades as $cap=>$capacidad)
                                                    <p><b>{{$cap+1}}. </b>{{utf8_encode($capacidad->nombre)}}</p> <br>
                                                @endforeach
                                            @endforeach
                                        </td>
                                    @endif
                                </tr>
                            @else
                                <tr>
                                    @if($plan->escuela_id==(int)($unigenerica->escuela_id))
                                        <td><b>{{$unigenerica->codigo}}
                                                .</b> {{utf8_encode($unigenerica->descripcion)}}</td>
                                        <td>@foreach($unigenerica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $numc=>$curso)
                                                {{$curso->Nombre}}
                                            @endforeach</td>
                                        <td>
                                            @foreach($unigenerica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $curso)
                                                @foreach($curso->capacidades as $cap=>$capacidad)
                                                    <p><b>{{$cap+1}}. </b>{{utf8_encode($capacidad->nombre)}} <br></p>
                                                @endforeach
                                            @endforeach
                                        </td>
                                    @endif
                                </tr>
                            @endif
                        @endforeach
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>6. Área de formación específica y especializada</b></p>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p>Mapa de competencias específicas</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mar-lft page">
            <div class="col-xs-12"><br>
                @foreach($plan->areasdesempenio as $area)
                    <br>
                    <div class="col-xs-12" style="padding-top-top: 10px">
                        <p align="center"><b>{{utf8_encode($area->descripcion)}}</b></p>
                    </div>
                    <table class="table table-responsive table-bordered table-condensed"
                           style="font-size: 30px; width: 100% !important;">
                        <thead>
                        <tr>
                            <th>Competencias específicas</th>
                            <th>Unidades de competencia</th>
                            <th>Asignaturas</th>
                            <th width="38%">Capacidades</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($area->competenciasespecificas as $especifica)
                            @foreach($especifica->unidadescompetenciasespecificas as $key=>$uniespecifica)
                                @if($key==0)
                                    <tr>
                                        <td rowspan="{{count($especifica->unidadescompetenciasespecificas)}}">{{utf8_encode($especifica->descripcion)}}</td>
                                        <td><b>{{$uniespecifica->codigo}}
                                                .</b> {{utf8_encode($uniespecifica->descripcion)}}</td>
                                        <td>@foreach($uniespecifica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $numc=>$curso)
                                                {{$curso->Nombre}}
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach($uniespecifica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $curso)
                                                @foreach($curso->capacidades as $cap=>$capacidad)
                                                   <p><b>{{$cap+1}}. </b>{{utf8_encode($capacidad->nombre)}} <br></p>
                                                @endforeach
                                            @endforeach
                                        </td>
                                    </tr>
                                @else
                                    <tr>
                                        <td><b>{{$uniespecifica->codigo}}
                                                .</b> {{utf8_encode($uniespecifica->descripcion)}}</td>
                                        <td>@foreach($uniespecifica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $numc=>$curso)
                                                {{$curso->Nombre}}
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach($uniespecifica->curso->whereLoose('Escuela',$escuela->escuela_id)->whereLoose('Curricula',$curricula->Curricula) as $curso)
                                                @foreach($curso->capacidades as $cap=>$capacidad)
                                                   <p><b>{{$cap+1}}. </b>{{utf8_encode($capacidad->nombre)}} <br></p>
                                                @endforeach
                                            @endforeach
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        @endforeach
                        </tbody>
                    </table>
                @endforeach
            </div>
        </div>
        <br><br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>7. Plan de estudios</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>7.1. Distribución de asignaturas según áreas formativas</b></p><br>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>7.1.1. Asignaturas de formación general</b></p><br>
                                <table class="table table-responsive table-bordered table-condensed"
                                       style="font-size: 35px; width: 100%; !important;">
                                    <thead>
                                    <tr align="center">
                                        <th width="20%">Código</th>
                                        <th width="60%">Asignatura</th>
                                        <th width="20%">Créditos</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id','1') as $curso)
                                        <tr align="center">
                                            <td>{{$curso->Curso}}</td>
                                            <td>{{$curso->Nombre}}</td>
                                            <td>{{$curso->NumeroCreditos}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <br>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>7.1.2. Asignaturas de formación específicos</b></p><br>
                                <table class="table table-responsive table-bordered table-condensed"
                                       style="font-size: 35px; width: 100%; !important;">
                                    <thead>
                                    <tr align="center">
                                        <th width="20%">Código</th>
                                        <th width="60%">Asignatura</th>
                                        <th width="20%">Créditos</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id','2') as $curso)
                                        <tr align="center">
                                            <td>{{$curso->Curso}}</td>
                                            <td>{{$curso->Nombre}}</td>
                                            <td>{{$curso->NumeroCreditos}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <br>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>7.1.3. Asignaturas de formación especializada</b></p><br>
                                <table class="table table-responsive table-bordered table-condensed"
                                       style="font-size: 35px; width: 100%; !important;">
                                    <thead>
                                    <tr align="center">
                                        <th width="20%">Código</th>
                                        <th width="60%">Asignatura</th>
                                        <th width="20%">Créditos</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($plan->cursos->whereLoose('TipoCurso','O')->whereLoose('curso_area_formativa_id','3') as $curso)
                                        <tr align="center">
                                            <td>{{$curso->Curso}}</td>
                                            <td>{{$curso->Nombre}}</td>
                                            <td>{{$curso->NumeroCreditos}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <br>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>7.1.4. Asignaturas electivas de formación especifica</b></p><br>
                                <table class="table table-responsive table-bordered table-condensed"
                                       style="font-size: 35px; width: 100%; !important;">
                                    <thead>
                                    <tr align="center">
                                        <th width="20%">Código</th>
                                        <th width="60%">Asignatura</th>
                                        <th width="20%">Créditos</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($plan->cursos->whereLoose('TipoCurso','E')->whereLoose('curso_area_formativa_id','2') as $curso)
                                        <tr align="center">
                                            <td>{{$curso->Curso}}</td>
                                            <td>{{$curso->Nombre}}</td>
                                            <td>{{$curso->NumeroCreditos}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <br>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>7.1.5. Asignaturas electivas de formación especializada</b></p><br>
                                <table class="table table-responsive table-bordered table-condensed"
                                       style="font-size: 35px; width: 100%; !important;">
                                    <thead>
                                    <tr align="center">
                                        <th width="20%">Código</th>
                                        <th width="60%">Asignatura</th>
                                        <th width="20%">Créditos</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($plan->cursos->whereLoose('TipoCurso','E')->whereLoose('curso_area_formativa_id','3') as $curso)
                                        <tr align="center">
                                            <td>{{$curso->Curso}}</td>
                                            <td>{{$curso->Nombre}}</td>
                                            <td>{{$curso->NumeroCreditos}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <br><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>7.2. Organización del Plan de Estudios por áreas formativas</b></p><br>
                        <div class="row">
                            <table class="table table-bordered table-condensed" align="left"
                                   style="font-size: 20px; width: 100%; height: 2200px">
                                <thead>
                                <tr class="bg-gray">
                                    <th width="10%" rowspan="2"
                                        style="vertical-align: middle!important;">
                                        <div class="rotate">Código</div>
                                    </th>
                                    <th width="10%" rowspan="2"
                                        style="vertical-align: middle!important;">
                                        Asignatura
                                    </th>
                                    <th width="2%" rowspan="2"
                                        style="vertical-align: middle!important;">
                                        <div class="rotate" style="position: relative; width: 50px !important;">Créditos</div>
                                    </th>
                                    <th rowspan="2"
                                        style="height: 150px; vertical-align: middle!important;">
                                        <div class="rotate" style="position: relative;">Tipo</div>
                                    </th>
                                    <th width="20%" colspan="4">Horas</th>
                                    <th width="15%" colspan="3">Áreas de formación</th>
                                    <th width="20%" colspan="4">Componente</th>
                                    <th width="15%" rowspan="2"
                                        style="vertical-align: middle!important;">
                                        <div class="rotate" style="position: relative;">Requisito</div>
                                    </th>
                                </tr>
                                <tr class="bg-gray">
                                    <th style="vertical-align: middle!important;">
                                        <div class="rotate" style="vertical-align: middle; !important;">
                                            Teoría
                                        </div>
                                    </th>
                                    <th style="vertical-align: middle!important;">
                                        <div class="rotate" style="vertical-align: middle; !important;">
                                            Práctica
                                        </div>
                                    </th>
                                    <th style="vertical-align: middle!important;">
                                        <div class="rotate" style="vertical-align: middle; !important;">
                                            Virtual
                                        </div>
                                    </th>
                                    <th style="vertical-align: middle!important;">
                                        <div class="rotate"  style="width: 55px !important;">
                                            Total Horas
                                        </div>
                                    </th>
                                    <th style="vertical-align: middle!important;">
                                        <div class="rotate" style="width: 50px !important;">General</div>
                                    </th>
                                    <th style="vertical-align: middle!important;">
                                        <div class="rotate">Específico</div>
                                    </th>
                                    <th style="vertical-align: middle!important;">
                                        <div class="rotate" style="width: 93px !important;">Especialidad</div>
                                    </th>
                                    <th style="vertical-align: middle !important;">
                                        <div class="rotate">Investigación</div>
                                    </th>
                                    <th style="vertical-align: middle !important;">
                                        <div class="rotate">Ciudadanía</div>
                                    </th>
                                    <th style="height: 150px; vertical-align: middle !important;">
                                        <div class="rotate" style="width: 139px !important;">Responsabilidad social</div>
                                    </th>
                                    <th style="vertical-align: middle !important;">
                                        <div class="rotate"  style="width: 115px !important;">Experiencia preprofesional</div>
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($ciclo as $c)
                                    <tr align="center">
                                        <td colspan="16"><b>{{$c->Ciclo}} Ciclo</b></td>
                                    </tr>
                                    @foreach($plan->cursos->whereLoose('Ciclo',$c->Ciclo) as $curso)
                                        <tr align="center">
                                            <td>{{$curso->Curso}}</td>
                                            <td>{{$curso->Nombre}}</td>
                                            <td>{{$curso->NumeroCreditos}}</td>
                                            <td>{{$curso->TipoCurso}}</td>
                                            <td>{{$curso->HorasTeoria}}</td>
                                            <td>{{$curso->HorasPractica}}</td>
                                            <td>0</td>
                                            <td>{{$curso->HorasReales}}</td>
                                            @if($curso->curso_area_formativa_id)
                                                @if($curso->area_formativa->id=='1')
                                                    <td>X</td>
                                                    <td></td>
                                                    <td></td>
                                                @endif
                                                @if($curso->area_formativa->id=='2')
                                                    <td></td>
                                                    <td>X</td>
                                                    <td></td>
                                                @endif
                                                @if($curso->area_formativa->id=='3')
                                                    <td></td>
                                                    <td></td>
                                                    <td>X</td>
                                                @endif
                                            @else
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            @endif
                                            <td>{{$curso->investigacion?'X':''}}</td>
                                            <td>{{$curso->ciudadania?'X':''}}</td>
                                            <td>{{$curso->responsabilidad?'X':''}}</td>
                                            <td>{{$curso->experienciapre?'X':''}}</td>
                                            <td>
                                                @foreach($curso->prerequisitos as $requi)
                                                    - {{$requi->CursoPre}}<br>
                                                @endforeach
                                            </td>

                                        </tr>
                                    @endforeach
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row mar-lft">
                    <p><b>7.3. Resumen de créditos por área formativa</b></p><br>
                    <div class="row">
                        <table class="table table-bordered table-condensed"
                               style="font-size: 35px; width: 100%">
                            <thead>
                            <tr>
                                <th style="height: 100px; width: 50px; vertical-align: middle!important;"
                                    rowspan="6">
                                    <div class="rotate">Asignaturas por Ciclo</div>
                                </th>
                                <th style="height: 250px; width: 50px; vertical-align: middle!important;">
                                    <div class="rotate">Ciclo</div>
                                </th>
                                <th style="height: 250px; width: 50px; vertical-align: middle!important;">
                                    <div class="rotate">Formación General</div>
                                </th>
                                <th style="height: 250px; width: 50px; vertical-align: middle!important;">
                                    <div class="rotate">Formación Específica</div>
                                </th>
                                <th style="height: 250px; width: 50px; vertical-align: middle!important;">
                                    <div class="rotate">Formación Especializada</div>
                                </th>
                                <th style="height: 250px; width: 50px; vertical-align: middle!important;">
                                    <div class="rotate">Electivo Específico</div>
                                </th>
                                <th style="height: 250px; width: 50px; vertical-align: middle!important;">
                                    <div class="rotate">Electivo Especialidad</div>
                                </th>
                                <th style="height: 100px; width: 50px; vertical-align: middle!important;">
                                    <div class="rotate">Total</div>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($ciclo as $ci)
                                <tr align="center">
                                    <td></td>
                                    <td>{{$ci->Ciclo}}</td>
                                    <td>
                                        {{$plan->cursos->whereLoose('Ciclo',$ci->Ciclo)->whereLoose('curso_area_formativa_id','1')->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}}
                                    </td>
                                    <td>
                                        {{$plan->cursos->whereLoose('Ciclo',$ci->Ciclo)->whereLoose('curso_area_formativa_id','2')->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}}
                                    </td>
                                    <td>
                                        {{$plan->cursos->whereLoose('Ciclo',$ci->Ciclo)->whereLoose('curso_area_formativa_id','3')->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}}
                                    </td>
                                    <td>
                                        {{$plan->cursos->whereLoose('Ciclo',$ci->Ciclo)->whereLoose('curso_area_formativa_id','2')->whereLoose('TipoCurso','E')->sum('NumeroCreditos')}}
                                    </td>
                                    <td>
                                        {{$plan->cursos->whereLoose('Ciclo',$ci->Ciclo)->whereLoose('curso_area_formativa_id','3')->whereLoose('TipoCurso','E')->sum('NumeroCreditos')}}
                                    </td>
                                    <td>
                                        {{$plan->cursos->whereLoose('Ciclo',$ci->Ciclo)->sum('NumeroCreditos')}}
                                    </td>
                                </tr>
                            @endforeach
                            <tr align="center">
                                <td></td>
                                <td>Total</td>
                                <td>
                                    {{$plan->cursos->whereLoose('curso_area_formativa_id','1')->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}}
                                </td>
                                <td>
                                    {{$plan->cursos->whereLoose('curso_area_formativa_id','2')->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}}
                                </td>
                                <td>
                                    {{$plan->cursos->whereLoose('curso_area_formativa_id','3')->whereLoose('TipoCurso','O')->sum('NumeroCreditos')}}
                                </td>
                                <td>
                                    {{$plan->cursos->whereLoose('curso_area_formativa_id','2')->whereLoose('TipoCurso','E')->sum('NumeroCreditos')}}
                                </td>
                                <td>
                                    {{$plan->cursos->whereLoose('curso_area_formativa_id','3')->whereLoose('TipoCurso','E')->sum('NumeroCreditos')}}
                                </td>
                                <td>
                                    {{$plan->cursos->sum('NumeroCreditos')}}
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <br>
                <div class="row mar-lft">
                    <p><b>7.4. Tabla de equivalencias</b></p>
                    <div class="row"><br>
                        <table class="table table-bordered table-condensed" style="font-size: 20px; width: 100%">
                            @if($cursos->count()>0)
                                <thead>
                                <tr class="bg-gray">
                                    <th colspan="3" class="text-center">Currículo actual (Actualizado)</th>
                                    <th></th>
                                    <th colspan="3">Currículo anterior (Adecuado)</th>
                                </tr>
                                <tr class="bg-gray">
                                    <th class="leftText" style='width:60px'>Código</th>
                                    <th class='leftText'>Curso</th>
                                    <th style='width:30px'>Cred</th>
                                    <th style='width:10px'>></th>
                                    <th class="leftText" style='width:70px'>Código</th>
                                    <th class='leftText'>Curso</th>
                                    <th style='width:30px'>Cred</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($cursos as $k=>$curso)
                                    <tr>
                                        <td style="white-space: nowrap">{{$curso->curricula.' '.$curso->cursito}}</td>
                                        <td>{{$curso->nombre}}</td>
                                        <td class="text-right">{{$curso->numerocreditos}}</td>
                                        <td class="centerText"> ></td>
                                        <td style="white-space: nowrap">{{$curso->curriculaequivalente.' '.$curso->cursitoequivalente}}</td>
                                        <td>{{$curso->nombrecurso}}</td>
                                        <td class="text-center">{{$curso->numerocreditosequivalentes}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            @else
                                <div class="alert alert-info">
                                    No hay cursos en esta currícula que sean equivalencias
                                </div>
                            @endif

                        </table>
                    </div>
                </div>
                <br>
                {{-- MALLA CURRICULAR --}}
                <div class="row page">
                    <div class="col-xs-12">
                        <p><b>7.5. Malla curricular</b></p><br>
                        <div class="row">
                            <div class="col-xs-12 text-center">
                                <img src="{{ public_path() .'/res/mallas/' .$escuela->id. '.png'}}" alt=""
                                     style="height: 2000px">
                            </div>
                        </div>
                    </div>
                </div>
                {{--FIN MALLA CURRICULAR--}}
                <br>
                <div class="row mar-lft">
                    <p><b>7.6. Sumillas de las asignaturas</b></p>
                    @foreach($ciclo as $c)
                        @foreach($plan->cursos->whereLoose('Ciclo',$c->Ciclo) as $curso)
                            <br><br>
                            <div class="row">
                                <div class="col-xs-12 text-center" style="padding-top-top: 10px">
                                    <h3 style="font-weight: 300; font-size: 35px !important;">
                                        <b>SUMILLA DE {{$curso->Nombre}}</b>
                                    </h3>
                                </div>
                            </div><br>
                            <div class="row mar-lft">
                                <div class="row" style="margin-top: 20px">
                                    <div class="col-xs-12">
                                        <p><b>I. DATOS GENERALES</b></p>
                                    </div>
                                </div>
                                <br>
                                <div class="row mar-lft">
                                    <div class="col-xs-4">
                                        <p>NOMBRE DEL CURSO:</p>
                                    </div>
                                    <div class="col-xs-6">
                                        <p>{{$curso->Nombre}}</p>
                                    </div>
                                </div>
                                <div class="row mar-lft">
                                    <div class="col-xs-4">
                                        <p>CÓDIGO:</p>
                                    </div>
                                    <div class="col-xs-6">
                                        <p>{{$curso->Curso}}</p>
                                    </div>
                                </div>
                                <div class="row mar-lft">
                                    <div class="col-xs-4">
                                        <p>N° DE CRÉDITOS:</p>
                                    </div>
                                    <div class="col-xs-6">
                                        <p>{{$curso->NumeroCreditos}}</p>
                                    </div>
                                </div>
                                <div class="row mar-lft">
                                    <div class="col-xs-4">
                                        <p>N° DE HORAS:</p>
                                    </div>
                                    <div class="col-xs-6">
                                        <p>Teóricas: {{$curso->HorasTeoria}} /
                                            Prácticas: {{$curso->HorasPractica}},
                                            Total: {{$curso->HorasReales}}</p>
                                    </div>
                                </div>
                                <div class="row mar-lft">
                                    <div class="col-xs-4">
                                        <p>ÁREA CURRICULAR:</p>
                                    </div>
                                    <div class="col-xs-6">
                                        <p>{{$curso->area_formativa?utf8_encode($curso->area_formativa->nombre):''}}</p>
                                    </div>
                                </div>
                                <div class="row mar-lft">
                                    <div class="col-xs-4">
                                        <p>CICLO:</p>
                                    </div>
                                    <div class="col-xs-6">
                                        <p>{{$curso->Ciclo}}</p>
                                    </div>
                                </div>
                                <div class="row mar-lft">
                                    <div class="col-xs-4">
                                        <p>REQUISITO(S):</p>
                                    </div>
                                    <div class="col-xs-6">
                                        <p> {{implode($curso->prerequisitos->pluck('CursoPre')->toArray(), ', ')}}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="row" style="margin-top: 20px">
                                    <div class="col-xs-12">
                                        <p><b>II. RESUMEN</b></p>
                                    </div>
                                </div>
                                <div class="row mar-lft">
                                    <div class="row" style="margin-top: 20px">
                                        <div class="col-xs-12">
                                            <p>{{$curso->resumen?utf8_encode($curso->resumen):''}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div><br>
                            <div class="row mar-lft">
                                <div class="row" style="margin-top: 20px">
                                    <div class="col-xs-12">
                                        <p><b>III. RELACIÓN CON EL PERFIL DEL EGRESADO</b></p>
                                    </div>
                                </div>
                                <br>
                                <div class="row mar-lft">
                                    <div class="col-xs-12">
                                        <p><b>3.1. Competencia {{$curso->unidadescompetencias?($curso->unidadescompetencias->competencia_type=='App\Models\Sga\CompetenciaGenerica'?'Genérica':'Específica'):''}}</b></p>
                                    </div>
                                    <div class="row mar-lft">
                                        <div class="col-xs-12">
                                            <p>{{$curso->competencia?utf8_encode($curso->competencia->descripcion):''}} </p>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row mar-lft">
                                    <div class="col-xs-12">
                                        <p><b>3.2. Unidad de Competencia</b></p>
                                    </div>
                                    <div class="row mar-lft">
                                        <div class="col-xs-12">
                                            <p>
                                                <b>{{$curso->unidadescompetencias?$curso->unidadescompetencias->codigo:''}}
                                                    .</b> {{$curso->unidadescompetencias?utf8_encode($curso->unidadescompetencias->descripcion):''}}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div><br>
                            <div class="row mar-lft">
                                <div class="row" style="margin-top: 20px">
                                    <div class="col-xs-12">
                                        <p><b>IV. CAPACIDADES</b></p>
                                    </div>
                                </div>
                                <div class="row mar-lft">
                                    <div class="col-xs-12">
                                        @foreach($curso->capacidades as $capacidad)
                                            <p><b>-</b> {{utf8_encode($capacidad->nombre)}} <br></p>
                                        @endforeach
                                    </div>
                                </div>
                            </div><br>
                            <div class="row mar-lft">
                                <div class="row" style="margin-top: 20px">
                                    <div class="col-xs-12">
                                        <p><b>V. PROBLEMAS QUE RESUELVEN</b></p>
                                    </div>
                                </div>
                                <div class="row page mar-lft">
                                    <div class="col-xs-12">
                                        @foreach($curso->problemas as $problema)
                                            <p><b>-</b> {{utf8_encode($problema->descripcion)}} <br></p>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>
        <br><br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>8. Perfil docente</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <div class="row mar-lft">
                            @foreach($plan->perfildocente as $perfil)
                                <p><b>- </b> {{utf8_encode($perfil->descripcion)}}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br><br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>9. Diseño del silabo</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <div class="row mar-lft">
                            <div class="row">
                                <div class="col-xs-12 text-center">
                                    <p><b>SÍLABO DE </b></p>
                                </div>
                            </div>
                            {{--I. Identificación--}}
                            <div class="row" style="margin-top: 20px">
                                <div class="col-xs-12">
                                    <p><b>I. IDENTIFICACIÓN</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-3">
                                    <p><b>1.1. Facultad:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.2. Escuela Profesional:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.3. Carrera Profesional:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-5">
                                    <p><b>1.4. Semestre Académico:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.5. Ciclo Académico:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.6. Código del curso:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.7. Créditos:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.8. Requisitos:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.9. Extensión horaria:</b></p>
                                </div>
                                <div class="col-xs-6">
                                    <p><b>Teoría:</b></p>
                                    <p><b>Practica:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.10. Duración:</b></p>
                                </div>
                                <div class="col-xs-8">
                                    <p><b>Fecha de inicio:</b></p>
                                    <p><b>Fecha de término:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-4">
                                    <p><b>1.11. Docente:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-3">
                                    <p><b>1.12. Condición:</b></p>
                                </div>
                                <div class="col-xs-9">
                                    <p><b>Categoría:</b></p>
                                    <p><b>Dedicación:</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-3">
                                    <p><b>1.13. Email:</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-xs-12">
                                    <p><b>II. SUMILLA</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>2.1. Resumen</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>2.2. Relación con el perfil del egresado</b></p>
                                </div>
                                <div class="mar-lft">
                                    <div class="mar-lft">
                                        <div class="col-xs-12 mar-lft">
                                            <p><b>2.2.1. Competencia genérica o específica</b></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="mar-lft">
                                    <div class="mar-lft">
                                        <div class="col-xs-12 mar-lft">
                                            <p><b>2.2.2. Unidad de competencia</b></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>2.3. Capacidades</b></p>
                                </div>
                            </div>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>2.4. Problemas</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-xs-12">
                                    <p><b>III. PROGRAMACIÓN Y EVALUACIÓN</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>3.1. Programación de contenidos y actividades</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <table class="table table-responsive table-bordered table-condensed"
                                           style="font-size: 35px; width: 100% !important;">
                                        <thead>
                                        <tr>
                                            <th colspan="6" class="text-center"><b>Unidad Didáctica
                                                    1:</b>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th rowspan="2" class="text-center">Semana</th>
                                            <th colspan="3" class="text-center">Contenidos</th>
                                            <th rowspan="2" class="text-center">Actividades</th>
                                            <th rowspan="2" class="text-center">Recurso(s)</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center">Saber</th>
                                            <th class="text-center">Saber hacer</th>
                                            <th class="text-center">Saber ser</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @for($i=0;$i<4;$i++)
                                            <tr align="center">
                                                <td>{{$i+1}}</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                        @endfor
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <br>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <table class="table table-responsive table-bordered table-condensed"
                                           style="font-size: 35px; width: 100% !important;">
                                        <thead>
                                        <tr>
                                            <th colspan="6" class="text-center"><b>Unidad Didáctica
                                                    2:</b>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th rowspan="2" class="text-center">Semana</th>
                                            <th colspan="3" class="text-center">Contenidos</th>
                                            <th rowspan="2" class="text-center">Actividades</th>
                                            <th rowspan="2" class="text-center">Recurso(s)</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center">Saber</th>
                                            <th class="text-center">Saber hacer</th>
                                            <th class="text-center">Saber ser</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @for($i=0;$i<4;$i++)
                                            <tr align="center">
                                                <td>{{$i+1}}</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                        @endfor
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <br>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>3.2. Procedimientos de evaluación</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <table class="table table-responsive table-bordered table-condensed"
                                           style="font-size: 35px; width: 85% !important;">
                                        <thead>
                                        <tr>
                                            <th>Unidad didáctica</th>
                                            <th>Indicadores de evaluación</th>
                                            <th>Instrumentos</th>
                                            <th>Procedimientos</th>
                                            <th>Evidencia o producto</th>
                                            <th>Peso</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td></td>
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
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>3.3. Sistema de evaluación</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-xs-12">
                                    <p><b>IV. INVESTIGACIÓN FORMATIVA</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-xs-12">
                                    <p><b>V. RESPONSABILIDAD SOCIAL</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-xs-12">
                                    <p><b>VI. CONSEJERÍA/ORIENTACIÓN</b></p>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-xs-12">
                                    <p><b>VII. REFERENCIAS BIBLIOGRÁFICAS</b></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br><br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>10. Implementación del currículo</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>10.1. Lineamientos metodológicos de enseñanza y aprendizaje</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="col-xs-12">
                            <p>{!! nl2br($plan->vinculo_ense_apren)!!}</p><br>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>10.2. Sistema de Investigación Formativa</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>10.2.1. Líneas de investigación</b></p><br>
                            </div>
                            @foreach($plan->lineasinvestigacion as $linea)
                                <br>
                                <div class="row mar-lft">
                                    <div class="row mar-lft">
                                        <div class="row mar-lft">
                                            <div class="row mar-lft">
                                                <div class="col-xs-12">
                                                    <p><b>{{utf8_encode($linea->linea)}}</b></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="row mar-lft">
                                        <div class="row mar-lft">
                                            <div class="row mar-lft">
                                                <div class="col-xs-12">
                                                    <p><b>A. Definición</b></p>
                                                </div>
                                                <div class="row mar-lft">
                                                    <div class="col-xs-12">
                                                        <p>{{utf8_encode($linea->definicion)}}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="row mar-lft">
                                        <div class="row mar-lft">
                                            <div class="row mar-lft">
                                                <div class="col-xs-12">
                                                    <p><b>B. Objetivo(s)</b></p>
                                                </div>
                                                <div class="row mar-lft">
                                                    <div class="col-xs-12">
                                                        <p>{!! utf8_encode(nl2br($linea->objetivos))!!}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <br>
                    <div class="row mar-lft">
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>10.2.2. Vínculo del proceso de enseñanza-aprendizaje con la
                                        investigación formativa</b></p><br>
                            </div>
                            <div class="row mar-lft">
                                <div class="mar-lft">
                                    <div class="mar-lft">
                                        <div class="mar-lft">
                                            <div class="mar-lft">
                                                <div class="mar-lft">
                                                    <p>{!! nl2br($plan->vinculo_ense_apren)!!}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>10.3. Prácticas preprofesionales</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="mar-lft">
                            <div class="mar-lft">
                                <div class="mar-lft">
                                    <div class="mar-lft">
                                        <div class="mar-lft">
                                            <p>{!! nl2br($plan->practicas_pre)!!}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>10.4. Vínculo del proceso formativo con la responsabilidad social</b>
                        </p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="mar-lft">
                            <div class="mar-lft">
                                <div class="mar-lft">
                                    <div class="mar-lft">
                                        <div class="mar-lft">
                                            <p>{!! nl2br($plan->vinculo_formativo)!!}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>10.5. Sistema de evaluación</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="mar-lft">
                            <div class="mar-lft">
                                <div class="mar-lft">
                                    <div class="mar-lft">
                                        <div class="mar-lft">
                                            <p>La implementación del sistema de valuación por
                                                competencias implica adoptar las bases teóricas y
                                                metodológicas de la evaluación auténtica, basada en los
                                                siguientes aspectos:</p>
                                            <p><b>• Evaluación auténtica.</b></p>
                                            <div class="row mar-lft">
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
                                            <div class="row mar-lft">
                                                <p>
                                                    Son criterios que dan cuenta de la idoneidad con la
                                                    cual se llevar a cabo la unidad de competencia y de
                                                    manera específica cada elemento de competencia. Se
                                                    sugiere que cada indicador se acompañe de niveles de
                                                    logro para orientar la formación y evaluación del
                                                    desempeño de manera progresiva. </p>
                                            </div>
                                            <p><b>• Niveles de logro de aprendizaje</b></p>
                                            <div class="row mar-lft">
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

                                                <div class="row mar-lft">
                                                    <p><b>- Nivel básico.</b>
                                                        Cimiento sobre el cual se
                                                        construirán los demás conocimientos, habilidades
                                                        y actitudes. En este nivel se espera que los
                                                        alumnos se familiaricen con los aprendizajes,
                                                        aunque todavía no se apliquen sistemáticamente o
                                                        se apliquen en entornos diseñados para logros
                                                        sencillos. </p>
                                                </div>
                                                <div class="row mar-lft">
                                                    <p><b>- Nivel intermedio.</b>
                                                        Estadio en el que se
                                                        consolidan los aprendizajes del nivel básico,
                                                        aplicándolos sistemáticamente en contextos más
                                                        complejos, menos controlados, pero aún con
                                                        asistencia del profesor. </p>
                                                </div>
                                                <div class="row mar-lft">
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
                                            <div class="row mar-lft">
                                                <p>
                                                    Son las técnicas e instrumentos
                                                    orientados a la evaluación de desempeños que pueden organizarse por
                                                    tipo de procedimiento o tipos de saberes. Los principales
                                                    instrumentos son: </p>
                                            </div>
                                            <br>
                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <table class="table table-responsive table-bordered table-condensed"
                                                           style="font-size: 35px; width: 100% !important;">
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
                                            <div class="row mar-lft">
                                                <p>
                                                    Son las pruebas más importantes que debe
                                                    presentar el estudiante para demostrar el dominio de la unidad de
                                                    competencia y cada uno de sus elementos. Las evidencias son de
                                                    cuatro tipos: evidencias de conocimiento, evidencias de actitud,
                                                    evidencia de hacer y evidencias de productos (se indican productos
                                                    concretos a presentar). </p>
                                            </div>
                                            <br>
                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <table class="table table-responsive table-bordered table-condensed"
                                                           style="font-size: 32px; width: 100% !important;">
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
                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <p><b>Ejemplos de evidencias</b></p>
                                                    <table class="table table-responsive table-bordered table-condensed"
                                                           style="font-size: 32px; width: 100% !important;">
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
                                                            <td><p>Textos escritos: ensayo, cuestionarios resueltos,
                                                                    análisis de casos, Informes,
                                                                    Organizadores de conocimiento: mapas conceptuales,
                                                                    mapas mentales, heurísticos V, cuadros de doble
                                                                    entrada.
                                                                </p>
                                                            </td>
                                                            <td>
                                                                <p>
                                                                    Manipular instrumental, herramientas, aparatos o
                                                                    materiales de laboratorio o taller.
                                                                    Tocar instrumentos musicales.
                                                                    Practicar técnicas deportivas, recreativas o
                                                                    competitivas.
                                                                    Elaborar trabajos manuales o plásticos.
                                                                    Exponer ideas o temas en forma oral.
                                                                    Resolver problemas.
                                                                    Dar masajes.
                                                                </p>
                                                            </td>
                                                            <td>
                                                                <p>
                                                                    Registro de participación en clase con preguntas y
                                                                    comentarios.
                                                                    Documentos escritos sobre las reflexiones cotidianas
                                                                    en torno a la motivación por el aprendizaje.
                                                                    Documentos escritos con el análisis en el cambio
                                                                    actitudinal.
                                                                    Diario de clase.
                                                                    Fichas de meta cognición
                                                                </p>
                                                            </td>
                                                            <td>
                                                                <p>
                                                                    Portafolios.
                                                                    Reporte de experimentos.
                                                                    Proyectos.
                                                                    Resolución de casos.
                                                                    Creaciones artísticas, plásticas, musicales,
                                                                    literarias.
                                                                    Elaboración de perfiles.
                                                                    Diseño de sesiones de aprendizaje.
                                                                    Maquetas.
                                                                </p>
                                                            </td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <br>
                                            <p><b>• Proceso de evaluación.</b></p>
                                            <div class="row mar-lft">
                                                <p>
                                                    Es la descripción de los recursos y las tareas y actividades que
                                                    debe desarrollar el participante para lograr culminar con éxito el
                                                    desarrollo de la evidencia del saber hacer o actitud o la evidencia
                                                    de producto.
                                                    Los procesos de evaluación deben considerar como mínimo: los
                                                    indicadores de evaluación, los instrumentos, los procedimientos y
                                                    las evidencias.
                                                </p>
                                            </div>
                                            <br>
                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <table class="table table-responsive table-bordered table-condensed"
                                                           style="font-size: 32px; width: 100% !important;">
                                                        <thead>
                                                        <tr class="bg-gray">
                                                            <th class="text-center"><b>Indicadores de evaluación</b>
                                                            </th>
                                                            <th class="text-center"><b>Instrumentos</b></th>
                                                            <th class="text-center"><b>Procedimientos</b></th>
                                                            <th class="text-center"><b>Evidencia o producto</b></th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <tr>
                                                            <td><p>
                                                                    Son criterios que dan cuenta de la idoneidad con la
                                                                    cual se llevar a cabo la unidad de competencia y de
                                                                    manera específica cada elemento de competencia. Se
                                                                    sugiere que cada indicador se acompañe de niveles de
                                                                    logro para orientar la formación y evaluación del
                                                                    desempeño de manera progresiva.
                                                                    Son criterios que dan cuenta de la idoneidad con la
                                                                    cual se llevan a cabo la unidad de competencia y de
                                                                    manera específica cada elemento de competencia.

                                                                </p></td>
                                                            <td>
                                                                <p>Guía de observación
                                                                    Mapas conceptuales
                                                                    Escala de actitud
                                                                    Prueba mixta
                                                                    Prueba tipo ensayo
                                                                    Prueba objetiva
                                                                    Cuestionario
                                                                    Rúbrica de evaluación
                                                                    Registro anecdótico
                                                                    Lista de cotejo
                                                                    Guía de evaluación de proyectos
                                                                    Guía de observación
                                                                    Exposiciones orales
                                                                    Escala de estimación
                                                                    Coevaluación
                                                                    Autoevaluación
                                                                </p>
                                                            </td>
                                                            <td>
                                                                <p>Es la descripción de los recursos y las tareas y
                                                                    actividades que debe desarrollar el participante
                                                                    para lograr culminar con éxito el desarrollo de la
                                                                    evidencia del saber hacer o actitud o la evidencia
                                                                    de producto.</p>
                                                            </td>
                                                            <td><p>
                                                                    Son las pruebas más importantes que debe presentar
                                                                    el estudiante para demostrar el dominio de la unidad
                                                                    de competencia y cada uno de sus elementos. Las
                                                                    evidencias son de cuatro tipos:
                                                                    Evidencias del saber
                                                                    Evidencias del ser
                                                                    Evidencias del hacer
                                                                    Evidencias de productos
                                                                </p></td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <p><b>Ejemplo de procedimientos de evaluación:</b></p>
                                                    <table class="table table-responsive table-bordered table-condensed"
                                                           style="font-size: 35px; width: 100% !important;">
                                                        <thead>
                                                        <tr class="bg-gray">
                                                            <th class="text-center"><b>Indicadores de evaluación</b>
                                                            </th>
                                                            <th class="text-center"><b>Instrumentos</b></th>
                                                            <th class="text-center"><b>Procedimientos</b></th>
                                                            <th class="text-center"><b>Evidencia o producto</b></th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <tr>
                                                            <td><p>
                                                                    Identifica los criterios para delimitar la realidad
                                                                    problemática
                                                                    Formula el problema de investigación.
                                                                </p></td>
                                                            <td>
                                                                <p>Rúbrica</p>
                                                            </td>
                                                            <td>
                                                                <p>Leer en forma comprensiva (Hernández et al. 2014 Pp.
                                                                    34-42)
                                                                    Elabora un glosario (mínimo 10 conceptos).
                                                                    Elabora un mapa conceptual.
                                                                    Plantean el problema de investigación (2 páginas).
                                                                    Formulan los problemas en términos de pregunta.
                                                                    Presentar en documento y sustentarlo.
                                                                </p>
                                                            </td>
                                                            <td><p>Problema de investigación formulado.</p></td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>11. Graduación y titulación</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>11.1. Evaluación de fin de carrera</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="row mar-lft">
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p>{!! nl2br($plan->eval_fin_carrera) !!}</p><br>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>11.2. Requisitos de egreso</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="row mar-lft">
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p>{!! nl2br($plan->requisitos_egreso) !!}</p><br>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>11.3. Requisitos para obtener el grado de bachiller</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="row mar-lft">
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p>{!! nl2br($plan->requisitos_bachiller) !!}</p><br>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>11.4. Requisitos para la titulación</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="row mar-lft">
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p>{!! nl2br($plan->requisitos_titulo) !!}</p><br>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>12. Recursos</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>12.1. Recursos humanos</b></p><br>
                    </div>
                    <div class="row mar-lft">
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>12.1.1. Personal directivo</b></p><br>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <table class="table table-responsive table-bordered table-condensed"
                               style="font-size: 32px; width: 100% !important;">
                            <thead>
                            <tr class="bg-gray">
                                <th class="text-center"><b>Cargo</b>
                                </th>
                                <th class="text-center"><b>Nombres y Apellidos</b></th>
                                <th class="text-center"><b>Último Grado</b></th>
                                <th class="text-center"><b>Condición en el cargo</b></th>
                                <th width="25%" class="text-center"><b>Período de vigencia</b></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($plan->personaldirectivo as $personal)
                                <tr>
                                    <td>{{utf8_encode($personal->cargo)}}</td>
                                    <td>{{utf8_encode($personal->nombre_completo)}}</td>
                                    <td>{{$personal->ultimo_grado}}</td>
                                    <td>{{$personal->condicion_cargo}}</td>
                                    <td>F.I.: {{$personal->fecha_inicio}}<br>
                                        F.T.: {{$personal->fecha_termino}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <br>
                <div class="row mar-lft">
                    <div class="row mar-lft">
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>12.1.2. Plana docente</b></p><br>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row mar-lft">
                    <div class="row mar-lft">
                        <p><b>Docentes nombrados</b></p>
                    </div>
                    <div class="col-xs-12">
                        <table class="table table-responsive table-bordered table-condensed"
                               style="font-size: 32px; width: 100% !important;">
                            <thead>
                            <tr class="bg-gray">
                                <th class="text-center"><b>N°</b></th>
                                <th class="text-center"><b>Nombres y Apellidos</b></th>
                                <th class="text-center"><b>Grado Académico</b></th>
                                <th class="text-center"><b>Título profesional</b></th>
                                <th width="25%" class="text-center"><b>Especialidad</b></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($plan->nombrados as $key=>$nombrado)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>{{utf8_encode($nombrado->NombreCompleto)}}</td>
                                    <td>{{$nombrado->grado->Descripcion}}</td>
                                    <td>{{utf8_encode($nombrado->pivot->titulo)}}</td>
                                    <td>{{utf8_encode($nombrado->pivot->especialidad)}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <br>
                <div class="row mar-lft">
                    <div class="row mar-lft">
                        <p><b>Docentes contratados</b></p>
                    </div>
                    <div class="col-xs-12">
                        <table class="table table-responsive table-bordered table-condensed"
                               style="font-size: 35px; width: 100% !important;">
                            <thead>
                            <tr class="bg-gray">
                                <th class="text-center"><b>N°</b></th>
                                <th class="text-center"><b>Nombres y Apellidos</b></th>
                                <th class="text-center"><b>Grado Académico</b></th>
                                <th class="text-center"><b>Título profesional</b></th>
                                <th width="25%" class="text-center"><b>Especialidad</b></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($plan->contratados as $key=>$contratados)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>{{utf8_encode($contratados->NombreCompleto)}}</td>
                                    <td>{{$contratados->grado->Descripcion}}</td>
                                    <td>{{utf8_encode($contratados->pivot->titulo)}}</td>
                                    <td>{{utf8_encode($contratados->pivot->especialidad)}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>12.2. Infraestructura y equipamiento</b></p><br>
                    </div>
                    @foreach($plan->tipo_ambiente as $key=>$ambiente)
                        <div class="row mar-lft">
                            <div class="row mar-lft">
                                <div class="col-xs-12">
                                    <p><b>12.2.{{$key+1}}. {{utf8_encode($ambiente->descripcion)}}</b></p><br>
                                </div>
                            </div>
                        </div>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <table class="table table-responsive table-bordered table-condensed"
                                       style="font-size: 35px; width: 100%; !important;">
                                    <thead>
                                    <tr class="bg-gray">
                                        <th class="text-center"><b>Cantidad</b></th>
                                        <th class="text-center"><b>Capacidad</b></th>
                                        <th class="text-center"><b>Mobiliario</b></th>
                                        <th class="text-center"><b>Equipamiento</b></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($ambiente->infraestructura as $infra)
                                        <tr>
                                            <td>{{$infra->cantidad}}</td>
                                            <td>{{$infra->capacidad}}</td>
                                            <td>@foreach($infra->mobiliario as $mobi)
                                                    - {{utf8_encode($mobi->descripcion)}}<br>
                                                @endforeach</td>
                                            <td>
                                                @foreach($infra->equipamiento as $equi)
                                                    - {{utf8_encode($equi->descripcion)}}<br>
                                                @endforeach
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <br>
                            </div>
                        </div>
                    @endforeach
                    <div class="row mar-lft">
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <p><b>12.2.{{count($plan->tipo_ambiente)+1}}. Medios y recursos didácticos</b></p><br>
                            </div>
                        </div>
                        <div class="row mar-lft">
                            <div class="col-xs-12">
                                <table class="table table-responsive table-bordered table-condensed"
                                       style="font-size: 35px; width:100% !important;">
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
                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>13. Plan de implementación.</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>13.1. Implementación de la Certificación progresiva</b></p><br>
                    </div>
                </div>
                <div class="row mar-lft">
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
        <br>
        <div class="row mar-lft">
            <div class="col-xs-12">
                <p><b>14. Evaluación del currículo</b></p><br>
                <div class="row mar-lft">
                    <div class="col-xs-12">
                        <p><b>14.1. Evaluación de la coherencia de las competencias genéricas y especificas con el plan
                                de estudios </b></p><br>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mar-lft">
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
                            <th colspan="{{count($area->competenciasespecificas)}}">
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
                    @foreach($ciclo as $c)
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
        <div class="row mar-lft">
            <div class="row mar-lft">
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
        <div class="row mar-lft">
            <div class="row mar-lft">
                <div class="col-xs-12">
                    <p><b>14.3. Evaluación de las sumillas: Rúbrica para evaluar las sumillas </b></p><br>
                </div>
                <div class="row mar-lft">
                    <div class="row mar-lft">
                        <div class="row mar-lft">
                            <div class="row mar-lft">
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
            <div class="row mar-lft">
                <div class="row mar-lft">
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
        <div class="row mar-lft">
            <div class="row mar-lft">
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
            <div class="row mar-lft">
                <div class="row mar-lft">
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
    </div>

@endsection
@section('js')
    <script type="text/x-mathjax-config">
        MathJax.Hub.Config({
            tex2jax: {inlineMath: [["$","$"],["\\(","\\)"]]}
        });










    </script>
    <script src="{{public_path()}}/MathJax.js?config=TeX-AMS-MML_HTMLorMML"></script>
@endsection
@section('css')
    <style>
        p, li {
            text-align: justify !important;
        }

        body {
            font-size: 35px;
        }

        .MathJax {
            font-size: 35px !important;
        }

        /* .row, thead {
             page-break-inside: avoid !important;
         }*/

        .rotate {

            /* Safari */
            -webkit-transform: rotate(-90deg);

            /* Firefox */
            -moz-transform: rotate(-90deg);

            /* IE */
            -ms-transform: rotate(-90deg);

            /* Opera */
            -o-transform: rotate(-90deg);

            /* Internet Explorer */
            filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);

        }

        .page {
            page-break-after: always;
            page-break-inside: avoid;
        }

        .identificador {
            width: 82%;
            margin-right: auto;
        }

    </style>
@endsection