@extends('layout.principal')
@section('pagetitle', 'Encuesta estudiantil ' . $rendimiento->Semestre)

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Encuesta estudiantil {{$rendimiento->Semestre}}</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
    <li><a href="{{route('alumno.encuesta.index', $alumno)}}">Encuesta {{$rendimiento->Semestre}}</a></li>
    <li>
        <a href="{{route('alumno.encuesta.create', [$alumno, 'curso' => $rendimiento])}}">{{$rendimiento->curso->Nombre}}</a>
    </li>
@endsection

{{--Content--}}
@section('content')
    <div class="row">
        <div class="panel panel-bordered-primary panel-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">{{$rendimiento->curso->Nombre}}</h3>
            </div>
            <div class="panel-body">
                <div class="col-md-12">
                    <p>
                        <span class="text-bold">INSTRUCCIONES:</span> <br>
                        Esta encuesta tiene carárcter anónimo y confidencial; pero exige VERACIDAD Y
                        HONESTIDAD en las respuestas que permitirán evaluar el desepeño docente y el desarrollo de las
                        asignaturas.
                        <br>
                        Selecciona la alternativa que consideres válida al desempeño del docente, en cada uno de los
                        indicadores, de acuerdo a la calificación siguiente:
                    </p>
                </div>
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <tbody>
                        <tr>
                            <td>1. Nunca</td>
                            <td>2. Muy pocas veces</td>
                            <td>3. A veces</td>
                            <td>4. Frecuentemente</td>
                            <td>5. Siempre</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-12">
                    <h4>Encuesta: </h4>
                    <input type="hidden" id="preguntas" value="{{$preguntas}}">
                </div>
                <form id="form" action="{{route('alumno.encuesta.store', [$alumno, 'curso' => $rendimiento])}}"
                      method="POST"
                      v-ajax complete="Encuesta guardada">
                    <div class="col-md-12">
                        <table class="table table-striped table-hover table-bordered" style="border: solid 2px">
                            <thead>
                            <tr>
                                <th rowspan="2" width="4%" style="vertical-align: middle;line-height: 24px">N°</th>
                                <th rowspan="2" style="vertical-align: middle;line-height: 24px">Indicador de desempeño
                                    docente
                                </th>
                                <th colspan="5" style="line-height: 12px">Valoración</th>
                            </tr>
                            <tr>
                                <th width="3%">1</th>
                                <th width="3%">2</th>
                                <th width="3%">3</th>
                                <th width="3%">4</th>
                                <th width="3%">5</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="(index, pregunta) in preguntas">
                                <td style="text-align: center; vertical-align: middle;padding: 1px">@{{index+1}}</td>
                                <td style="vertical-align: middle;padding: 1px">
                                    <strong>@{{pregunta.descripcion}}</strong>
                                </td>
                                <td style="padding: 2px">
                                    <label class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info">
                                        <input type="radio" :name="'pregunta' + pregunta.pregunta" value="1"
                                               v-model="pregunta.respuesta">
                                    </label>
                                </td>
                                <td style="padding: 2px">
                                    <label class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info">
                                        <input type="radio" :name="'pregunta' + pregunta.pregunta" value="2"
                                               v-model="pregunta.respuesta">
                                    </label>
                                </td>
                                <td style="padding: 2px">
                                    <label class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-primary">
                                        <input type="radio" :name="'pregunta' + pregunta.pregunta" value="3"
                                               v-model="pregunta.respuesta">
                                    </label>
                                </td>
                                <td style="padding: 2px">
                                    <label class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-primary">
                                        <input type="radio" :name="'pregunta' + pregunta.pregunta" value="4"
                                               v-model="pregunta.respuesta">
                                    </label>
                                </td>
                                <td style="padding: 2px">
                                    <label class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint">
                                        <input type="radio" :name="'pregunta' + pregunta.pregunta" value="5"
                                               v-model="pregunta.respuesta">
                                    </label>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </form>
                <div class="col-md-12">
                    <button type="submit" id="submitButton" class="btn btn-primary btn-labeled fa fa-save"
                            data-target="#app" v-on:click="validar()" v-show="visible">Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')

@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                preguntas: [],
                visible: true
            },
            created: function () {
                this.preguntas = JSON.parse($("#preguntas").val());

            },
            ready: function () {
                $("#preguntas").remove();
            },
            methods: {
                validar: function () {
                    for (index in this.preguntas) {
                        var pregunta = this.preguntas[index];
                        if (!pregunta.respuesta) {
                            this.notify('danger', 'Error', 'Necesita responder la pregunta ' + (parseInt(index) + 1));
                            return true;
                        }
                    }

                    $('<input type="submit">').hide().appendTo('#form').click().remove();
                },
                submit: function () {
                    $('#submitButton').niftyOverlay('show');
                    this.visible = false;
                    return true;
                },
                reset: function () {
                    this.visible = true;
                    $('#submitButton').niftyOverlay('hide');

                },
                error: function () {
                    this.visible = true;
                    $('#submitButton').niftyOverlay('hide');

                }
            }
        });
    </script>
@endsection