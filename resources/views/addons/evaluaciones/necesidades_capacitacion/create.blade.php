@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h2 class="page-header text-overflow">Encuesta</h2>
    <p class="text-light">NECESIDADES DE CAPACITACIÓN</p>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">FORMATO DE DETECCIÓN DE NECESIDADES DE CAPACITACIÓN</h3>
                </div>
                    <div class="panel-body" id="panel" data-target="#panel">
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-thin text-lg">
                                    INSTRUCCIONES
                                </p>
                                <p>
                                    Este formato es para uso del jefe inmediato y le permitirá determinar los
                                    requerimientos de
                                    capacitación del personal a su cargo. Se utilizará un
                                    formato por cada encuestado. Se recomienda llenarlo en forma conjunta Director de
                                    Departamento.
                                    En caso de que tenga claros los requerimientos de capacitación del encuestado, puede
                                    omitir
                                    la sección 2 del formato y utilizar sólo las partes
                                    1y 3, donde podrá especiﬁcar los cursos que solicita para esta persona.
                                </p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-thin text-lg">
                                    Parte I: DESCRIPCIÓN DE FUNCIONES
                                </p>
                                <p>
                                    Enumere las principales tareas o funciones que desempeña el encuestado.
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-primary" @click="agregarFuncion">Agregar función
                                </button>
                            </div>
                        </div>
                        <div class="row mar-top">
                            <div class="col-md-8">
                                <div class="input-group mar-btm" v-for="funcion in necesidad.funciones">
                                    <input type="text" v-model="funcion.nombre" class="form-control">
                                    <span class="input-group-btn">
                                        <button class="btn btn-danger btn-icon"
                                                @click="necesidad.funciones.$remove(funcion)" type="button">
                                            <i class="fa fa-remove"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-thin text-lg">
                                    PARTE II: EVALUACIÓN DE COMPETENCIAS
                                </p>
                                <p>
                                    Analice la descripción de cada competencia y marque con una X el nivel de desempeño
                                    que tiene el colaborador; sea objetivo en sus apreciaciones, ya que el desempeño
                                    bueno, regular o deﬁciente del trabajador en alguna(s) de las competencias se
                                    convierte en un área de oportunidad para la capacitación. </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered table-condensed">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">N°</th>
                                        <th rowspan="2">Competencias</th>
                                        <th colspan="5">Nivel de desempeño</th>
                                    </tr>
                                    <tr>
                                        <th width="10%">No aplica</th>
                                        <th width="10%">Deficiente</th>
                                        <th width="10%">Regular</th>
                                        <th width="10%">Bueno</th>
                                        <th width="10%">Excelente</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><b>Conocimiento: </b>Capacidad para aplicar y utilizar de manera efectiva el
                                            conocimiento de técnicas, herramientas, metodologías e instrumentos
                                            adquiridos a través del estudio y experiencia.
                                        </td>
                                        <td class="text-center" v-for="i in 5">
                                            <input type="radio" name="conocimiento" :value="i" :id="'conocimiento'+i" class="magic-radio"
                                                   v-model="necesidad.conocimiento">
                                            <label :for="'conocimiento'+i" style="vertical-align: top"></label>

                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><b>Calidad: </b>Capacidad para realizar su trabajo sin errores en tiempo y
                                            forma.
                                        </td>
                                        <td class="text-center" v-for="i in 5">
                                            <input type="radio" name="calidad" :value="i" :id="'calidad'+i" class="magic-radio"
                                                   v-model="necesidad.calidad">
                                            <label :for="'calidad'+i" style="vertical-align: top"></label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><b>Motivación para el logro: </b>Capacidad para trabajar bien
                                            buscando alcanzar un estándar de excelencia; vencer obstáculos, aceptar
                                            riesgos calculados y lograr metas establecidas por el área.
                                        </td>
                                        <td class="text-center" v-for="i in 5">
                                            <input type="radio" name="motivacion" :value="i" :id="'motivacion'+i" class="magic-radio"
                                                   v-model="necesidad.motivacion">
                                            <label :for="'motivacion'+i" style="vertical-align: top"></label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><b>Orientación al servicio del cliente: </b>
                                            Capacidad para prestar servicio a sus clientes internos y externos en forma
                                            amable, diligente, oportuna y eficiente.
                                        </td>
                                        <td class="text-center" v-for="i in 5">
                                            <input type="radio" name="orientacion" :value="i" :id="'orientacion'+i" class="magic-radio"
                                                   v-model="necesidad.orientacion">
                                            <label :for="'orientacion'+i" style="vertical-align: top"></label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><b>Establecimiento de Relaciones: </b>
                                            Capacidad de establecer relaciones, crear y mantener contacto cordial con
                                            las personas con las que trabaja.
                                        </td>
                                        <td class="text-center" v-for="i in 5">
                                            <input type="radio" name="establecimiento" :value="i" :id="'establecimiento'+i" class="magic-radio"
                                                   v-model="necesidad.establecimiento">
                                            <label :for="'establecimiento'+i" style="vertical-align: top"></label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><b>Trabajo en Equipo: </b>Capacidad de trabajar colaborando en grupos
                                            multidisciplinarios, ser capaz de entender y comprender a los demás,
                                            aportando y aceptando ideas de otros que conlleven a la consecusión de metas
                                            y objetivos comunes.
                                        </td>
                                        <td class="text-center" v-for="i in 5">
                                            <input type="radio" name="trabajo" :value="i" :id="'trabajo'+i" class="magic-radio"
                                                   v-model="necesidad.trabajo">
                                            <label :for="'trabajo'+i" style="vertical-align: top"></label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td><b>Pensamiento Analítico: </b>Capacidad de comprender las
                                            situaciones y resolver los problemas separando sus partes y meditando sobre
                                            ellas de forma lógica y sistemática
                                        </td>
                                        <td class="text-center" v-for="i in 5">
                                            <input type="radio" name="pensamiento" :value="i" :id="'pensamiento'+i" class="magic-radio"
                                                   v-model="necesidad.pensamiento">
                                            <label :for="'pensamiento'+i" style="vertical-align: top"></label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td><b>Dirección de personas: </b>Capacidad de confiar a
                                            los demás lo que es necesario hacer y lograr que se realice, teniendo
                                            siempre en mente el cumplimiento de los objetivos y metas del área de
                                            trabajo.
                                        </td>
                                        <td class="text-center" v-for="i in 5">
                                            <input type="radio" name="personas" :value="i" :id="'personas'+i" class="magic-radio"
                                                   v-model="necesidad.personas">
                                            <label :for="'personas'+i" style="vertical-align: top"></label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td><b>Toma de Decisiones: </b>Capacidad para elegir la
                                            acción más adecuada de entre varias opciones, que contribuyan al logro de
                                            metas y/o solución de problemas de su área de trabajo.
                                        </td>
                                        <td class="text-center" v-for="i in 5">
                                            <input type="radio" name="decisiones" :value="i" :id="'decisiones'+i" class="magic-radio"
                                                   v-model="necesidad.decisiones">
                                            <label :for="'decisiones'+i" style="vertical-align: top"></label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td><b>Delegar responsabilidades: </b>Capacidad de confiar
                                            en las habilidades y conocimientos de los colaboradores, asignando
                                            responsabilidades necesarias para el cumplimiento de las actividades y
                                            objetivos de desempeño del cargo.
                                        </td>
                                        <td class="text-center" v-for="i in 5">
                                            <input type="radio" name="responsabilidades" :value="i" :id="'responsabilidades'+i" class="magic-radio"
                                                   v-model="necesidad.responsabilidades">
                                            <label :for="'responsabilidades'+i" style="vertical-align: top"></label>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-thin text-lg">
                                    PARTE III. CURSOS ESPECÍFICOS REQUERIDOS
                                </p>
                                <p>Al momento de solicitar cursos, considere lo siguiente: </p>
                                <ul>
                                    <li>Los cursos deben permitirle al encuestado fortalecer sus conocimientos,
                                        habilidades y actitudes en beneﬁcio del área laboral
                                    </li>
                                    <li>
                                        Deben ser acordes a las actividades que desarrolla.
                                    </li>
                                    <li>Deben estimular su desarrollo personal.
                                    </li>
                                    <li>Deben ser prioritarios y el trabajador debe poder asistir, independientemente
                                        del horario en que se programen.
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-primary" @click="agregarCurso">Agregar curso
                                </button>
                            </div>
                        </div>
                        <div class="row mar-top">
                            <div class="col-md-12">
                                <table class="table table-bordered table-condensed">
                                    <thead>
                                    <tr>
                                        <th width="35%" rowspan="2">Curso requerido</th>
                                        <th colspan="3">Prioridad</th>
                                        <th width="35%" rowspan="2">Justificación</th>
                                        <th width="5%" rowspan="2"></th>
                                    </tr>
                                    <tr>
                                        <th>Baja</th>
                                        <th>Media</th>
                                        <th>Alta</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(index,curso) in necesidad.cursos">
                                        <td>
                                            <input type="text" class="form-control" v-model="curso.nombre">
                                        </td>

                                        <td class="text-center" v-for="i in 3">
                                            <input type="radio" :name="'curso'+index" :id="'curso'+index+'id'+i"
                                                   class="magic-radio" :value="i+1"
                                                   v-model="curso.prioridad">
                                            <label :for="'curso'+index+'id'+i" style="vertical-align: top"></label>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" v-model="curso.justificacion">
                                        </td>
                                        <td>
                                            <button class="btn btn-danger btn-icon fa fa-remove" @click="necesidad.cursos.$remove(curso)"></button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <p>Comentarios adicionales</p>
                                <textarea name="comentarios" id="comentarios" rows="5" class="form-control"
                                          v-model="necesidad.comentarios"></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-thin">La presente solicitud tiene por objetivo identificar las
                                    necesidades de capacitación
                                    de los encuestados, sin embargo, no compromete a la entidad a proporcionar la
                                    capacitación aquí mencionada; la programación de cualquier curso estará sujeta al
                                    proceso de aprobación de RR HH y las otras áreas correspondientes.</p>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" @click="guardarNecesidad" class="btn btn-bordered-primary btn-hover-primary pull-right">
                                    <i class="ti-save"></i> Guardar mi respuesta
                                </button>
                            </div>
                        </div>
                    </div>
            </div>
        </div>

    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        td, th {
            vertical-align: middle !important;
        }

        .breadcrumb {
            padding: 0;
            margin: 0;
        }

        input.labelauty + label {
            display: block !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            ready: function(){
                this.cargarNecesidad();
              $("#panel").niftyOverlay();
            },
            data: {
                necesidad: {
                    conocimiento: 0,
                    calidad: 0,
                    motivacion: 0,
                    orientacion: 0,
                    establecimiento: 0,
                    trabajo: 0,
                    pensamiento: 0,
                    personas: 0,
                    decisiones: 0,
                    responsabilidades: 0,
                    funciones: [],
                    cursos: [],
                    comentarios: ''
                }
            },
            methods: {
                agregarFuncion: function () {
                    this.necesidad.funciones.push({
                        nombre: ''
                    });
                },
                agregarCurso: function () {
                    this.necesidad.cursos.push({
                        nombre: '',
                        justificacion: '',
                        prioridad: 1,
                    });
                },
                guardarNecesidad: function () {
                    $("#panel").niftyOverlay('show');
                    this.$http.post('/evaluaciones/necesidades_capacitacion', this.necesidad).then(function (response) {
                        swal('Completado', 'Ficha guardada', 'success');
                        $("#panel").niftyOverlay('hide');
                        this.cargarNecesidad();
                    }).catch(function (response) {
                        swal('Error', 'No se pudo guardar', 'error');
                        $("#panel").niftyOverlay('hide');
                    });
                },
                cargarNecesidad: function () {
                    $("#panel").niftyOverlay('show');
                    this.$http.get('/evaluaciones/necesidades_capacitacion/1').then(function (response) {
                        if(response.data.flag){
                            this.necesidad = response.data.necesidad;
                        }
                        $("#panel").niftyOverlay('hide');
                    }).catch(function (response) {
                        $("#panel").niftyOverlay('hide');
                    });
                }
            }
        });
    </script>
@endsection
