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
                    <h3 class="panel-title">ESCALA DE SATISFACCIÓN SOBRE LA METODOLOGÍA EMPLEADA PARA LA CAPACITACIÓN
                        DEL SISTEMA VIRTUAL DE APRENDIZAJE (SVA)</h3>
                </div>
                <form action="{{route('evaluaciones.autoevaluacion_campus.store')}}" method="POST">
                    {{csrf_field()}}
                    <div class="panel-body" id="panel" data-target="#panel">
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-thin text-lg">
                                    INSTRUCCIONES
                                </p>
                                <p>
                                    Estimado docente, a continuación se presenta un cuestionario, cuyas preguntas buscan
                                    obtener el grado de satisfacción de la metodología empleada para capacitar sobre el
                                    uso del SVA. Por favor, marque con una (x) la alternativa que corresponda con su
                                    apreciación.
                                </p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered table-condensed">
                                    <thead>
                                    <tr>
                                        <th class="text-center" rowspan="2">N°</th>
                                        <th rowspan="2">Competencias</th>
                                        <th class="text-center" colspan="5">Nivel de desempeño</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center" width="10%">Muy adecuado</th>
                                        <th class="text-center" width="10%">Adecuado</th>
                                        <th class="text-center" width="10%">Poco adecuado</th>
                                        <th class="text-center" width="10%">Algo adecuado</th>
                                        <th class="text-center" width="10%">Inadecuado</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($preguntas as $key=>$pregunta)
                                        <tr>
                                            <td>{{$pregunta->numero}}</td>
                                            <td>{{utf8_encode($pregunta->nombre)}}
                                            </td>
                                            @for($i = 5; $i>=1; $i = $i-1)
                                                <td class="text-center">
                                                    <input type="hidden" name="preguntas[{{$key}}][pregunta_id]"
                                                           value="{{$pregunta->id}}">
                                                    <input type="radio" required name="preguntas[{{$key}}][valoracion]"
                                                           value="{{$i}}" id="preguntas{{$i}}_{{$key}}"
                                                           class="magic-radio">
                                                    <label for="preguntas{{$i}}_{{$key}}"
                                                           style="vertical-align: top"></label>
                                                </td>
                                            @endfor
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit"
                                        class="btn btn-bordered-primary btn-hover-primary pull-right">
                                    <i class="ti-save"></i> Guardar mi respuesta
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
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
