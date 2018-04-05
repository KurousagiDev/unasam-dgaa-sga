@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Generación automática de horarios - ' . $escuela->nombre)

{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Generación automática de horarios
                        <small>{{$escuela->nombre}}</small>
                    </h3>
                </div>
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            <h4>Sobre la generación de horarios</h4>
                        </div>
                        <div class="row">
                            <p>
                                Este horario autogenerado solo sera válido si usted termina con el proceso de
                                validación, siendo una propuesta
                                opcional que los directores de escuela pueden optar para evitar la mayor cantidad de
                                inconvenientes a la hora de generar horarios.

                            </p>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-4 col-md-offset-4">
                                <form action="/escuela/{{$escuela->id}}/horario/2018-1/generar" method="post">
                                    {{csrf_field()}}
                                    <button class="btn btn-bordered-primary btn-rounded btn-hover-primary btn-lg btn-block">
                                        Generar Horario
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="row">
                            <p class="text-muted">*Al hacer click en el botón "Generar Horario", usted acepta haber leído y tener
                                conocimiento de las condiciones mostradas en esta página.</p>
                        </div>
                    </div>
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
                semestre: '',
                semestres: [],
                ambientes: [],
                ambiente: '',
                ambientes_cargados: false,
                docente: 0
            },
            ready: function () {
                $("#seccion_semestres").niftyOverlay();
                var semestres = $("#semestres");
                var semestre = $("#semestre");

                this.semestres = JSON.parse(semestres.val());
                this.semestre = semestre.val();

                semestre.remove();
                semestres.remove();
                $("#seccion_semestres").niftyOverlay('show');

                this.$http.get('/api/escuela/' + {{$escuela->id}} +'/ambientes', {
                    semestre: semestre
                }).then(function (response) {
                    this.ambientes = response.data;
                    this.ambiente = this.ambientes[0].codigo;


                    this.ambientes_cargados = true;
                    $("#seccion_semestres").niftyOverlay('hide');
                });
            }
        });
    </script>
@endsection