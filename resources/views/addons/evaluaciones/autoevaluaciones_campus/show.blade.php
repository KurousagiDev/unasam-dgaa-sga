@extends('print.layout')
{{--Titulo--}}
@section('title', 'FORMATOS DE DETECCIÓN DE NECESIDADES DE CAPACITACIÓN')
{{--Contenido--}}
@section('content')
    <div class="container">
        @foreach($formatos as $formato)
            <div class="row">
                <div class="col-xs-3">
                    <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                         width="250px" height="65px" alt="Unasam">
                </div>
                <div class="col-xs-6">
                    <h4 class="text-center">Universidad Nacional Santiago Antúnez de Mayolo <br></h4>
                    <h5 class="text-center">Vicerrectorado Académico<br>
                        Oficina General de Estudios</h5>
                </div>
            </div>
            <hr>
            <div class="row" id="app">
                <div class="col-xs-12">
                    <h4>FORMATO DE DETECCIÓN DE NECESIDADES DE CAPACITACIÓN</h4>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-6">
                    <p><b>Fecha de Aplicación: </b>{{\Carbon\Carbon::parse($formato->fecha_creacion)->format('d/m/Y H:i:s')}}
                    </p>

                </div>
                <div class="col-xs-6">

                </div>
            </div>
            <div class="row">
                <div class="col-xs-6">
                    <p><b>Nombre: </b> {{utf8_encode($formato->usuario->NombreCompleto)}}</p>
                </div>
                <div class="col-xs-6">
                    <p><b>Categoría: </b>{{utf8_encode($formato->usuario->categoria->Descripcion)}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-6">
                    <p><b>Entidad: </b></p>
                </div>
                <div class="col-xs-6">
                    <p><b>Dedicación: </b>{{utf8_encode($formato->usuario->dedicacion->Descripcion)}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-6">
                    <p><b>Email: </b>{{utf8_encode($formato->usuario->Email)}}</p>
                </div>
                <div class="col-xs-6">
                    <p><b>Telefono: </b>{{utf8_encode($formato->usuario->Celular)}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-6">
                    <p><b>Departamento: </b>{{$formato->usuario->departamento->nombre}}</p>
                </div>
                <div class="col-xs-6">
                    <p><b>Facultad: </b>{{$formato->usuario->departamento->facultad->nombre}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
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
                <div class="col-xs-12">
                    <p class="text-thin text-lg">
                        Parte I: DESCRIPCIÓN DE FUNCIONES
                    </p>
                    <p>
                        Enumere las principales tareas o funciones que desempeña el encuestado.
                    </p>
                </div>
            </div>
            @if($formato->funciones->count() > 0)
                <div class="row">
                    <div class="col-xs-12">
                        <ul>
                            @foreach($formato->funciones as $funcion)
                                <li>{{utf8_encode($funcion->nombre)}}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @else
                <div class="row">
                    <div class="col-xs-12">
                        <div class="alert alert-info">
                            No se registraron funciones
                        </div>
                    </div>
                </div>
            @endif
            <hr>
            <div class="row">
                <div class="col-xs-12">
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
                <div class="col-xs-12">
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
                            @for ($i = 0; $i < 5; $i++)
                                <td class="text-center">
                                    {{$formato->conocimiento == $i?'X':''}}
                                </td>
                            @endfor
                        </tr>
                        <tr>
                            <td>2</td>
                            <td><b>Calidad: </b>Capacidad para realizar su trabajo sin errores en tiempo y
                                forma.
                            </td>
                            @for ($i = 0; $i < 5; $i++)
                                <td class="text-center">
                                    {{$formato->callidad == $i?'X':''}}
                                </td>
                            @endfor
                        </tr>
                        <tr>
                            <td>3</td>
                            <td><b>Motivación para el logro: </b>Capacidad para trabajar bien
                                buscando alcanzar un estándar de excelencia; vencer obstáculos, aceptar
                                riesgos calculados y lograr metas establecidas por el área.
                            </td>
                            @for ($i = 0; $i < 5; $i++)
                                <td class="text-center">
                                    {{$formato->motivacion == $i?'X':''}}
                                </td>
                            @endfor
                        </tr>
                        <tr>
                            <td>4</td>
                            <td><b>Orientación al servicio del cliente: </b>
                                Capacidad para prestar servicio a sus clientes internos y externos en forma
                                amable, diligente, oportuna y eficiente.
                            </td>
                            @for ($i = 0; $i < 5; $i++)
                                <td class="text-center">
                                    {{$formato->orientacion == $i?'X':''}}
                                </td>
                            @endfor
                        </tr>
                        <tr>
                            <td>5</td>
                            <td><b>Establecimiento de Relaciones: </b>
                                Capacidad de establecer relaciones, crear y mantener contacto cordial con
                                las personas con las que trabaja.
                            </td>
                            @for ($i = 0; $i < 5; $i++)
                                <td class="text-center">
                                    {{$formato->establecimiento == $i?'X':''}}
                                </td>
                            @endfor
                        </tr>
                        <tr>
                            <td>6</td>
                            <td><b>Trabajo en Equipo: </b>Capacidad de trabajar colaborando en grupos
                                multidisciplinarios, ser capaz de entender y comprender a los demás,
                                aportando y aceptando ideas de otros que conlleven a la consecusión de metas
                                y objetivos comunes.
                            </td>
                            @for ($i = 0; $i < 5; $i++)
                                <td class="text-center">
                                    {{$formato->trabajo == $i?'X':''}}
                                </td>
                            @endfor
                        </tr>
                        <tr>
                            <td>7</td>
                            <td><b>Pensamiento Analítico: </b>Capacidad de comprender las
                                situaciones y resolver los problemas separando sus partes y meditando sobre
                                ellas de forma lógica y sistemática
                            </td>
                            @for ($i = 0; $i < 5; $i++)
                                <td class="text-center">
                                    {{$formato->pensamiento == $i?'X':''}}
                                </td>
                            @endfor
                        </tr>
                        <tr>
                            <td>8</td>
                            <td><b>Dirección de personas: </b>Capacidad de confiar a
                                los demás lo que es necesario hacer y lograr que se realice, teniendo
                                siempre en mente el cumplimiento de los objetivos y metas del área de
                                trabajo.
                            </td>
                            @for ($i = 0; $i < 5; $i++)
                                <td class="text-center">
                                    {{$formato->direccion == $i?'X':''}}
                                </td>
                            @endfor
                        </tr>
                        <tr>
                            <td>9</td>
                            <td><b>Toma de Decisiones: </b>Capacidad para elegir la
                                acción más adecuada de entre varias opciones, que contribuyan al logro de
                                metas y/o solución de problemas de su área de trabajo.
                            </td>
                            @for ($i = 0; $i < 5; $i++)
                                <td class="text-center">
                                    {{$formato->decisiones == $i?'X':''}}
                                </td>
                            @endfor
                        </tr>
                        <tr>
                            <td>10</td>
                            <td><b>Delegar responsabilidades: </b>Capacidad de confiar
                                en las habilidades y conocimientos de los colaboradores, asignando
                                responsabilidades necesarias para el cumplimiento de las actividades y
                                objetivos de desempeño del cargo.
                            </td>
                            @for ($i = 0; $i < 5; $i++)
                                <td class="text-center">
                                    {{$formato->responsabilidades == $i?'X':''}}
                                </td>
                            @endfor
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-xs-12">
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
            @if($formato->cursos->count() > 0)
                <div class="row">
                    <div class="col-xs-12">
                        <table class="table table-bordered table-condensed">
                            <thead>
                            <tr>
                                <th width="35%" rowspan="2">Curso requerido</th>
                                <th colspan="3">Prioridad</th>
                                <th width="35%" rowspan="2">Justificación</th>
                            </tr>
                            <tr>
                                <th>Baja</th>
                                <th>Media</th>
                                <th>Alta</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($formato->cursos as $curso)
                                <tr>
                                    <td>{{utf8_encode($curso->nombre)}}</td>
                                    @for ($i = 1; $i <= 3; $i++)
                                        <td class="text-center">
                                            {{$curso->prioridad == $i?'X':''}}
                                        </td>
                                    @endfor
                                    <td>{{utf8_encode($curso->justificacion)}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="row">
                    <div class="col-xs-12">
                        <div class="alert alert-info">
                            No se registraron cursos
                        </div>
                    </div>
                </div>
            @endif

            <hr>
            <div class="row">
                <div class="col-xs-12">
                    <p>Comentarios adicionales: </p>
                    {{utf8_encode($formato->comentarios)}}
                </div>
            </div>
            <hr>
            <div class="row mar-top" style="page-break-after: always">
                <div class="col-xs-12">
                    <p class="text-thin">La presente solicitud tiene por objetivo identificar las
                        necesidades de capacitación
                        de los encuestados, sin embargo, no compromete a la entidad a proporcionar la
                        capacitación aquí mencionada; la programación de cualquier curso estará sujeta al
                        proceso de aprobación de RR HH y las otras áreas correspondientes.</p>
                </div>
            </div>
        @endforeach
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
            ready: function () {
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
                        if (response.data.flag) {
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
