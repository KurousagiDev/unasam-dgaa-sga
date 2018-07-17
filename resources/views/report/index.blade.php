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
                    <a target="_blank" :href="'/escuela?semestre='+semestre" class="list-group-item list-item-sm">Estudiantes matriculados
                        por programa de estudio</a>
                    <a target="_blank" class="list-group-item list-item-sm" :href="'/facultad?semestre='+semestre">Estudiantes matriculados
                        por facultad</a>
                    <a target="_blank" :href="'/egresados?semestre='+semestre" class="list-group-item list-item-sm">Estudiantes egresados
                        por programa de estudio</a>
                    <a target="_blank" class="list-group-item list-item-sm" :href="'/egresados?semestre='+semestre+'&facultad=1'">Estudiantes egresados
                        por facultad</a>

                    <a class="list-group-item list-item-sm" href="#" v-on:click="mostrarMision()"
                       :class="{'active' : mostrar_mision}">Misión OGE</a>
                    <a class="list-group-item list-item-sm" v-on:click="mostrarEscuelas()"
                       :class="{'active' : mostrar_escuelas}"
                       href="#">Planes curriculares</a>
                    <a class="list-group-item list-item-sm" v-on:click="mostrarMallas()"
                       :class="{'active' : mostrar_mallas}"
                       href="#">Mallas curriculares</a>
                </div>

                <hr v-if="mostrar_escuelas">
                <h5 v-if="mostrar_escuelas">Programas de estudio - Planes curriculares</h5>

                <div v-if="mostrar_escuelas" class="nano" style="height: 1000px">
                    <div class="nano-content">
                        <div class="list-group">
                            @foreach($escuelas->sortBy('nombre') as $escuela)
                                <a class="list-group-item list-item-sm"
                                   href="{{route('escuela.plancurricular.show', [$escuela, $escuela->curriculas()->where('Vigente', '1')->orderBy('Curricula', 'Desc')->first()['Curricula']])}}">{{$escuela->nombre}}</a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <hr v-if="mostrar_mallas">
                <h5 v-if="mostrar_mallas">Programas de estudio - Mallas curriculares</h5>

                <div v-if="mostrar_mallas" class="nano" style="height: 1000px">
                    <div class="nano-content">
                        <div class="list-group">
                            @foreach($escuelas->sortBy('nombre') as $escuela)
                                <a class="list-group-item list-item-sm"
                                   href="/res/mallas_firmadas/{{strtoupper($escuela->nombre)}}.pdf">{{strtoupper($escuela->nombre)}}</a>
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
    {{--}}
    <div class="list-group">
        <a class="list-group-item list-item-sm" href="/res/nombre/Administracion.pdf">Administracion</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Agronomia.pdf">Agronomia</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Arqueologia.pdf">Arqueologia</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Arquitectura y urbanismo.pdf">Arquitectura y urbanismo</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Ciencias de la comunicacion.pdf">Ciencias de la comunicacion</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Comunicacion lengua y literatura.pdf">Comunicacion lengua y literatura</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Comunicacion, lingüística y literatura.pdf">Comunicacion, lingüística y literatura</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Contabilidad.pdf">Contabilidad</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Derecho.pdf">Derecho</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Economia.pdf">Economia</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Educacion primaria e interculturalidad.pdf">Educacion primaria e interculturalidad</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Enfermeria.pdf">Enfermeria</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Estadistica e informatica.pdf">Estadistica e informatica</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Industrias alimentarias.pdf">Industrias alimentarias</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Ingenieria agricola.pdf">Ingenieria agricola</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Ingenieria ambiental.pdf">Ingenieria ambiental</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Ingenieria civil.pdf">Ingenieria civil</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Ingenieria de minas.pdf">Ingenieria de minas</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Ingenieria de sistemas e informatica.pdf">Ingenieria de sistemas e informatica</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Ingenieria industrial.pdf">Ingenieria industrial</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Ingenieria sanitaria.pdf">Ingenieria sanitaria</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Lengua extranjera: ingles.pdf">Lengua extranjera: ingles</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Matematica.pdf">Matematica</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Matematica e informatica..pdf">Matematica e informatica.</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Obstetricia.pdf">Obstetricia</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Primaria y educacion bilingue intercultural.pdf">Primaria y educacion bilingue intercultural</a>
        <a class="list-group-item list-item-sm" href="/res/nombre/Turismo.pdf">Turismo</a>
    </div>
    --}}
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
                },
                mostrarMallas: function () {
                    this.mostrar_mallas = !this.mostrar_mallas;
                },
                mostrarMision: function () {
                    this.mostrar_mision = !this.mostrar_mision;
                }
            }
        });
    </script>
@endsection