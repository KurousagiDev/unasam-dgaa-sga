@extends('layout.principal')
@section('pagetitle', 'Encuesta')
{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Encuesta de Análisis de Objetividad</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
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
                        HONESTIDAD en las respuestas que permitirán evaluar la objetividad de su calificación en la encuesta de evaluación al
                        desempeño docente.
                        <br>
                        Seleccione la alternativa que considere válida, en cada uno de los
                        indicadores, de acuerdo a la escala siguiente:
                    </p>
                </div>
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <tbody>
                        <tr>

                            <td>0. No tiene influencia</td>
                            <td>1. Tiene mínima influencia</td>
                            <td>2. Tiene poca influencia</td>
                            <td>3. Tienen algo de influencia</td>
                            <td>4. Tienen influencia regular</td>
                            <td>5. Puede influir como no puede influir</td>
                            </tr>
                            <tr>
                            <td>6. Tiene bastante influencia</td>
                            <td>7. Tiene una importante influencia</td>
                            <td>8. Tiene mucha influencia</td>
                            <td>9. Tiene muchísima influencia</td>
                            <td>10. Máxima influencia</td>
                                <td></td>
                            </tr>
                        </th>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-12">
                    <h5 align="right">Escala de Valoración (Demo)</h5>
                    <h4>Encuesta: </h4>  <img src="/images/slider.gif" width="200" height="55" align="right">
                    <input type="hidden" id="preguntas" value="{{$preguntas}}">
                </div>

                <form id="form" action="{{route('alumno.mostrarencuesta.store', [$alumno, 'curso'=>$rendimiento])}}"
                      method="POST"
                      v-ajax complete="Encuesta guardada">
                    <div class="col-md-12">
                        <br>
                        <table class="table table-striped table-hover table-bordered" style="border: solid 2px">
                            <thead>
                            <tr>
                                <th width="4%" style="vertical-align: middle;line-height: 24px">N°</th>
                                <th style="vertical-align: middle;line-height: 24px">Indicador de desempeño
                                    docente
                                </th>
                                <th style="line-height: 12px" width="27%">Escala de Valoración</th>
                            </tr>

                            </thead>
                            <tbody>
                            <tr v-for="(index, pregunta) in preguntas">
                                <td style="text-align: center; vertical-align: middle;padding: 1px">@{{index+1}}</td>
                                <td style="vertical-align: middle;padding: 1px">
                                    <strong>@{{pregunta.PREGUNTA}}</strong>
                                </td>
                                <td style="vertical-align: middle;padding: 1px" align="center">

                                    <input id="ex1" class="sliderex1" type="text" data-slider-ticks="[nulo,0,10]"  data-slider-ticks-snap-bounds="0.1"
                                           data-slider-ticks-labels='["Nulo","0","10"]' ticks_positions="[0, 5, 100]"
                                           data-slider-min="0" data-slider-max="1" data-slider-step="0.1"
                                    data-slider-value="-1" :name="'pregunta' + pregunta.id" v-model="pregunta.respuesta">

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
@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-slider/10.0.2/css/bootstrap-slider.min.css">
    <style>
        #ex1Slider .slider-selection{
            background: #bababa;
        }
    </style>
    @endsection
@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-slider/10.0.2/bootstrap-slider.js"></script>

    <script>
        new Vue({
            el: '#app',
            data: {
                preguntas: [],
                visible: true
            },
            created: function () {
                this.preguntas = JSON.parse($("#preguntas").val());
                Vue.nextTick(function(){

                    $('.sliderex1').slider({
                        ticks: [-1, 0, 10],
                        ticks_positions: [0, 5, 100],
                        ticks_labels: ['-', '0', '10'],
                        step: 1
                    });
                });

            },
            ready: function () {
                $("#preguntas").remove();
            },
            methods: {
                validar: function () {
                    for (index in this.preguntas) {
                        var pregunta = this.preguntas[index];
                        if (!pregunta.respuesta || pregunta.respuesta==-1) {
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
                   window.location = route('alumno.encuesta.index');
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