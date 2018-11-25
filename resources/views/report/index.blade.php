@extends('layout.clean')
@section('form')
    <div class="cls-content" id="app">
        <div class="col-md-6">
            <div class="cls-content-lg panel">
                <div class="panel-body">
                    <h4 class="pad-btm">Reportes de licenciamiento</h4>
                    Semestre:
                    <select name="semestre" id="semestre" v-model="semestre">
                        @foreach($semestres as $key=>$semestre)
                            <option value="{{$semestre->Semestre}}" {{$key==0?'selected':''}}>{{$semestre->Semestre}}</option>
                        @endforeach
                    </select>
                    <hr>

                    <div class="list-group">
                        <a target="_blank" :href="'/escuela?semestre='+semestre" class="list-group-item list-item-sm">
                            Estudiantes matriculados por programa de estudio <i class="fa fa-external-link"></i></a>
                        <a target="_blank" class="list-group-item list-item-sm" :href="'/facultad?semestre='+semestre">
                            Estudiantes matriculados por facultad <i class="fa fa-external-link"></i></a>
                        <a target="_blank" :href="'/egresados?semestre='+semestre" class="list-group-item list-item-sm">
                            Estudiantes egresados por programa de estudio <i class="fa fa-external-link"></i></a>
                        <a target="_blank" class="list-group-item list-item-sm"
                           :href="'/egresados?semestre='+semestre+'&facultad=1'">
                            Estudiantes egresados por facultad <i class="fa fa-external-link"></i></a>

                        <a class="list-group-item list-item-sm" href="#" v-on:click="mostrarMision()"
                           :class="{'active' : mostrar_mision}">Misión y visión</a>
                        <a class="list-group-item list-item-sm" v-on:click="mostrarEscuelas()"
                           :class="{'active' : mostrar_escuelas}"
                           href="#">Planes curriculares</a>
                        <a class="list-group-item list-item-sm" v-on:click="mostrarMallas()"
                           :class="{'active' : mostrar_mallas}"
                           href="#">Mallas curriculares</a>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-6" v-if="mostrar_escuelas || mostrar_mallas || mostrar_mision">
            <div class="cls-content-lg panel">
                <div class="panel-body">

                    <h3 v-if="mostrar_escuelas">Programas de estudio - Planes curriculares</h3>

                    <div v-if="mostrar_escuelas" class="nano" style="height: 300px">
                        <div class="nano-content">
                            <div class="list-group">
                                @foreach($escuelas->sortBy('nombre') as $escuela)
                                    <a class="list-group-item list-item-sm"
                                       href="https://storage.googleapis.com/unasam-bucket-1/Indicador 2/MV1. PLAN DE ESTUDIO P{{$escuela->codigo_plan_curricular}}.PDF">{{$escuela->nombre}}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <h3 v-if="mostrar_mallas">Programas de estudio - Mallas curriculares</h3>

                    <div v-if="mostrar_mallas" class="nano" style="height: 300px">
                        <div class="nano-content">
                            <div class="list-group">
                                @foreach($escuelas->sortBy('nombre') as $escuela)
                                    <a class="list-group-item list-item-sm"
                                       href="/res/mallas_firmadas/{{$escuela->nombre}}.pdf">{{$escuela->nombre}}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <ul v-if="mostrar_mision">
                        <div class="col-md-12 text-center">
                            <h3>Misión</h3>
                            <p>Formar Profesionales líderes y emprendedores con valores éticos, comprometidos con el
                                desarrollo sostenible de la región a través de la investigación con responsabilidad
                                social.</p>
                        </div>
                        <div class="col-md-12 text-center">
                            <h3>Visión</h3>
                            <p>Ser reconocidos nacional e internacionalmente por la calidad en la formación profesional
                                científica, tecnológica y humanística.</p>
                        </div>
                    </ul>
                </div>
            </div>
        </div>

    </div>
@endsection
@section('css')
    <style>
        .cls-header {
            background-color: rgba(0, 0, 0, 0.45) !important;
        }

        .bg-img {
            opacity: 0.95 !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                mostrar_escuelas: false,
                mostrar_mallas: false,
                mostrar_mision: false,
                semestre: ''
            },
            methods: {
                mostrarEscuelas: function () {
                    this.mostrar_escuelas = !this.mostrar_escuelas;
                    this.mostrar_mallas = false;
                    this.mostrar_mision = false;
                    Vue.nextTick(function(){
                        $(".nano").nanoScroller();
                    });
                },
                mostrarMallas: function () {
                    this.mostrar_mallas = !this.mostrar_mallas;
                    this.mostrar_escuelas = false;
                    this.mostrar_mision = false;
                    Vue.nextTick(function(){
                        $(".nano").nanoScroller();
                    });
                },
                mostrarMision: function () {
                    this.mostrar_mision = !this.mostrar_mision;
                    this.mostrar_escuelas = false;
                    this.mostrar_mallas = false;
                    Vue.nextTick(function(){
                        $(".nano").nanoScroller();
                    });
                }
            }
        });
    </script>
@endsection