@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Evaluación de recursos digitales</h1>
@endsection
@section('breadcrumb')
    <li>{{$escuela->nombre}}</li>
    <li>{{$curso_programado->Semestre}}</li>
    <li class="active">{{$curso_programado->datoscurso->Nombre}}</li>
@endsection
@section('content')
    <div class="row" id="app" data-target="#app">
        <input type="hidden" id="ruta_update"
               value="{{route('escuela.evaluacion_recursos_digitales.update', [$escuela->escuela_id, $curso_programado->CursoProgramado])}}">
        <div class="col-md-12">
            <div class="panel panel-bordered-default">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        {{$curso_programado->datoscurso->Nombre}} - Sección: {{$curso_programado->Seccion}}
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                Muy adecuado = 24, Adecuado = 18, Poco adecuado = 12, Inadecuado = 6, Nada adecuado = 0
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th width="35%" class="text-center" rowspan="2"><b>CRITERIO</b></th>
                                    <th class="text-center" colspan="5"><b>ESCALAS DE VALORACIÓN</b></th>
                                    <th width="5%" class="text-center" rowspan="2"><b>TOTAL</b></th>
                                </tr>
                                <tr>
                                    <th class="text-center">Nada adecuado<br>0</th>
                                    <th class="text-center">Inadecuado<br>1</th>
                                    <th class="text-center">Poco adecuado<br>2</th>
                                    <th class="text-center">Adecuado<br>3</th>
                                    <th class="text-center">Muy adecuado<br>4</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                        <b>1. Descripción Didáctica</b><br>
                                        El recurso define perfectamente las capacidades y las competencias propuestas en
                                        el curso. Esta descripción del recurso aporta valor y coherencia didáctica al
                                        mismo.
                                    </td>
                                    <td  class="text-center" v-for="i in 5">
                                        <label class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-primary">
                                            <input type="radio" name="descripcion_didactica" :value="i" v-model="descripcion_didactica">
                                        </label>
                                    </td>
                                    <td>@{{ descripcion_didactica }}</td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>2. Calidad de los contenidos</b><br>
                                        El recurso muestra una adecuada presentación, derechos del autor, información
                                        veraz y actualizada, relación con las capacidades propuestas en el sílabo, nivel
                                        adecuado a los tipos de estudiantes y a los estilos de aprendizaje.
                                    </td>
                                    <td  class="text-center" v-for="i in 5">
                                        <label class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-primary">
                                            <input type="radio" name="calidad_contenidos" :value="i" v-model="calidad_contenidos">
                                        </label>
                                    </td>
                                    <td>@{{ calidad_contenidos }}</td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>3. Interactividad</b><br>
                                        Se asegura la interacción del alumno con el recurso, contiene actividades
                                        diversas, el aprendizaje es dirigido y se registra el progreso en dichas
                                        actividades.
                                    </td>
                                    <td  class="text-center" v-for="i in 5">
                                        <label class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-primary">
                                            <input type="radio" name="interactividad" :value="i" v-model="interactividad">
                                        </label>
                                    </td>
                                    <td>@{{ interactividad }}</td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>4. Motivación</b><br>
                                        El recurso está vinculado a las experiencias vitales del estudiante, desarrolla
                                        su autonomía, se adecúa al ritmo de aprendizaje y presenta los contenidos de
                                        manera atractiva e innovadora, incrementando la competencia social del
                                        estudiante.
                                    </td>
                                    <td  class="text-center" v-for="i in 5">
                                        <label class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-primary">
                                            <input type="radio" name="motivacion" :value="i" v-model="motivacion">
                                        </label>
                                    </td>
                                    <td>@{{ motivacion }}</td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>5. Capacidad para generar aprendizaje</b><br>
                                        El recurso digital promueve el aprendizaje significativo, promueve la
                                        creatividad e innovación, y estimula el espíritu crítico y la reflexión.
                                    </td>
                                    <td  class="text-center" v-for="i in 5">
                                        <label class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-primary">
                                            <input type="radio" name="capacidad_aprendizaje" :value="i" v-model="capacidad_aprendizaje">
                                        </label>
                                    </td>
                                    <td>@{{ capacidad_aprendizaje }}</td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>6. Formato y diseño</b><br>
                                        El medio educativo presenta una clara organización, es intuitivo. Presenta
                                        medios audiovisuales de calidad que facilitan el aprendizaje y añaden dinamismo.
                                        Contiene múltiples formatos (texto, imagen, audio o vídeo). La información e
                                        instrucciones que detalla son precisas. El medio es también personalizable.
                                    </td>
                                    <td  class="text-center" v-for="i in 5">
                                        <label :for="'formato'+i" class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-primary">
                                            <input type="radio" name="formato" :id="'formato'+i" :value="i" v-model="formato">
                                        </label>
                                    </td>
                                    <td>@{{ formato }}</td>
                                </tr>
                                <tr>
                                    <td colspan="6" class="text-right"><b>Total:</b></td>
                                    <td>
                                        @{{ total }}
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <hr>
                   <div class="row">
                       <div class="col-md-12 text-right">
                           <button type="submit" id="submitButton" class="btn btn-lg btn-primary btn-labeled fa fa-save"
                                   data-target="#app" @click="guardar()"> Guardar evaluacion
                           </button>
                       </div>
                   </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td, th {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                descripcion_didactica: '{{$evaluacion->descripcion_didactica}}',
                calidad_contenidos: '{{$evaluacion->calidad_contenidos}}',
                interactividad: '{{$evaluacion->interactividad}}',
                motivacion: '{{$evaluacion->motivacion}}',
                capacidad_aprendizaje: '{{$evaluacion->capacidad_aprendizaje}}',
                formato: '{{$evaluacion->formato}}'
            },
            ready: function () {
                $("#app").niftyOverlay();
            },
            computed: {
                total: function(){
                    return parseInt(this.descripcion_didactica) +
                        parseInt(this.calidad_contenidos) +
                        parseInt(this.interactividad) +
                        parseInt(this.motivacion) +
                        parseInt(this.capacidad_aprendizaje) +
                        parseInt(this.formato);
                }
            },
            methods: {
                guardar: function (valido) {
                    let ruta = $("#ruta_update").val();
                    let self = this;

                    let titulo = '¿Guardar evaluación?';
                    let subtitulo = 'Esta evaluación será guardada con un puntaje de: ' + this.total;
                    swal({
                            title: titulo, text: subtitulo, type: "warning", showCancelButton: true, closeOnConfirm: false,
                            cancelButtonText: 'Cancelar', confirmButtonText: 'Sí', showLoaderOnConfirm: true
                        }, function () {
                            self.$http.patch(ruta, self.$data).then(function (response) {
                                swal('Correcto', 'Evaluación guardada', 'success');
                                self.valido = response.data.valido;
                            }).catch(function (response) {
                                swal('Error', response.data.message, 'error');
                            });
                        }
                    );
                },
                notificar() {
                    let self = this;
                    swal({
                            title: 'Enviar notificación',
                            text: '¿Desea enviar esta notificación al docente?',
                            type: "warning",
                            showCancelButton: true,
                            closeOnConfirm: false,
                            cancelButtonText: 'Cancelar',
                            confirmButtonText: 'Sí, enviar',
                            showLoaderOnConfirm: true
                        }, function () {
                            self.$http.post('/api/notificacion_incumplimiento', {
                                mensaje: self.mensaje,
                                curso_programado_id: '{{$curso_programado->CursoProgramado}}',
                                url: '/trabajador/{{$curso_programado->TrabajadorTeoria}}/silabo_competencias/{{$curso_programado->CursoProgramado}}/mostrarSilabo',
                                motivo_notificacion: 'silabo_competencias',
                                trabajador_id: '{{$curso_programado->TrabajadorTeoria}}',
                                semestre: '{{$curso_programado->Semestre}}',
                                color: 'mint'
                            }).then(function (response) {
                                swal('Correcto', 'Notificado', 'success');
                                //self.valido = response.data.valido;
                            }).catch(function (response) {
                                swal('Error', response.data.message, 'error');
                            });
                        }
                    );
                }
            }
        });
    </script>
@endsection