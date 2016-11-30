@extends('layout.clean')
@section('form')
    <div class="cls-content" id="app">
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
                    <a target="_blank" :href="{{route('escuela.index')}}" class="list-group-item list-item-sm">Alumnos por escuela</a>

                    <a target="_blank" class="list-group-item list-item-sm" :href="'/facultad?semestre='+semestre">Alumnos por facultad</a>
                    <a class="list-group-item list-item-sm" href="#" v-on:click="mostrarMision()"
                       :class="{'active' : mostrar_mision}">Misión OGE</a>
                    <a class="list-group-item list-item-sm" v-on:click="mostrarEscuelas()"
                       :class="{'active' : mostrar_escuelas}"
                       href="#">Planes curriculares</a>
                </div>

                <hr v-if="mostrar_escuelas">
                <h5 v-if="mostrar_escuelas">Escuelas</h5>

                <div v-if="mostrar_escuelas" class="nano" style="height: 300px">
                    <div class="nano-content">
                        <div class="list-group">
                            @foreach($escuelas->sortBy('nombre') as $escuela)
                                <a class="list-group-item list-item-sm"
                                   href="{{route('escuela.plancurricular.show', [$escuela, $escuela->curriculas()->where('Vigente', '1')->orderBy('Curricula', 'Desc')->first()['Curricula']])}}">{{$escuela->nombre}}</a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <hr v-if="mostrar_mision">
                <h5 v-if="mostrar_mision">Misión OGE: </h5>
                <ul v-if="mostrar_mision">

                    <li>Programar, organizar y evaluar los currículos de las carreras profesionales en coordinación con
                        el
                        ViceRectorado Académico y las Facultades.
                    </li>
                    <li>Proponer directivas para mejorar el desarrollo de las actividades académicas acordes con el
                        Reglamento General de Estudios y el Sistema Integrado de Gestión Académica (SIGA).
                    </li>
                    <li>
                        Programar y evaluar el calendario académico y los horarios de clases en coordinación con las
                        Facultades.
                    </li>
                    <li>Programar, organizar y controlar la matrícula de todos los alumnos de la Universidad, en
                        coordinación con las Facultades y la Comisión de Admisión.
                    </li>
                    <li>Organizar el proceso de generación y asignación del código de los alumnos, docentes y cursos de
                        la
                        Universidad.
                    </li>
                </ul>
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
                mostrar_mision: false,
                semestre: ''
            },
            methods: {
                mostrarEscuelas: function () {
                    this.mostrar_escuelas = !this.mostrar_escuelas;
                },
                mostrarMision: function () {
                    this.mostrar_mision = !this.mostrar_mision;
                }
            }
        });
    </script>
@endsection