@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Generación automática de horarios - ' . $escuela->nombre)

{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-6">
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
                                Este horario autogenerado solo será valido y apto para su publicación, si usted
                                concluye satisfactoriamente con el proceso de la validación de horarios. Siendo esta una
                                propuesta opcional que los directores de escuela pueden optar para evitar
                                inconvenientes a la hora de programar los horarios.

                            </p>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-3">
                                <form action="/escuela/{{$escuela->id}}/horario/2018-1/generar" method="post">
                                    {{csrf_field()}}
                                    <button class="btn btn-bordered-primary btn-rounded btn-hover-primary">
                                        Generar Horario
                                    </button>
                                </form>
                            </div>
                            <div class="col-md-3">
                                <a href="#" class="btn btn-bordered-danger btn-rounded btn-hover-danger">
                                    Eliminar Horario Generado
                                </a>
                            </div>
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