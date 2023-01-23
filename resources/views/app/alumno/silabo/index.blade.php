@extends('layouts.nifty3.app')
@section('pagetitle', 'Lista de sílabos - ' . $alumno->NombreCompleto)

{{-- Cabecera --}}
@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Alumno</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Sílabos</li>
                </ol>
            </nav>
            <!-- END : Breadcrumb -->
            <h1 class="page-title mb-0 mt-2">Sílabos</h1>
            <p class="lead">
                Vea todos los sílabos que sus docentes han ingresado al SGA.
            </p>
        </div>

    </div>

@endsection

{{-- Content --}}
@section('content')
    <div class="row">
        <div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2">
            <div class="card" id="app">
                <div class="card-body">
                    <h5 class="card-title">Lista de sílabos por semestre</h5>
                    <div class="alert alert-light">Seleccione primero un semestre de la lista y luego el curso del que desea ver el sílabo.</div>
                    <input type="hidden" id="semestres" value="{{ $semestres }}">
                    <div class="row g-5">
                        <div class="col-12 col-md-4 table-responsive">
                            <h5>Semestres</h5>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">Semestre</th>
                                        <th class="text-center">Cursos</th>
                                        <th class="text-center">Selección</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(key, semestre) in semestres">
                                        <td class="text-center">@{{ key }}</td>
                                        <td class="text-center">@{{ semestre.length }}</td>
                                        <td class="text-center">
                                            <button v-if="key != '2016-1'" class="btn btn-secondary"
                                                    @click="selectSemestre(semestre)">
                                                Ver cursos
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-12 col-md-8 table-responsive" v-if="cursos.length > 0">
                            <h5>Cursos</h5>
                            <table class="table ">
                                <thead>
                                    <tr>
                                        <th>Curso</th>
                                        <th class="text-center">Tipo</th>
                                        <th>Control</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(key, curso) in cursos">
                                        <td><span class="fw-bold">@{{ curso.datos_curso.Nombre }}</span> <br>
                                            @{{ curso.datos_curso.Curso }}</td>
                                        <td class="text-center" v-if="curso.CursoProgramado">
                                            <h5 v-if="!!curso.CursoProgramado.silabo_competencia">
                                                <span class="badge bg-green"><i class="pli-yes me-2"></i>Por competencias</span>
                                            </h5>
                                            <h5 v-if="!!curso.silabo && !curso.CursoProgramado.silabo_competencia">
                                                <span class="badge bg-cyan"><i class="pli-yes me-2"></i>Por objetivos</span>
                                            </h5>
                                        </td>
                                        <td class="text-center" colspan="2" v-else>
                                            <h5>
                                                <span class="badge bg-light text-dark">No se está dictando este semestre</span>
                                            </h5>
                                        </td>
                                        <td v-if="curso.CursoProgramado">
                                            <a v-if="!!curso.CursoProgramado.silabo_competencia"
                                               class="btn btn-primary"
                                               :href="'/alumno/{{ $alumno->getId() }}/silabo/' + curso.CursoProgramado.CursoProgramado">
                                                Ver sílabo
                                            </a>

                                            <a v-if="!!curso.silabo && !curso.CursoProgramado.silabo_competencia"
                                               class="btn btn-purple"
                                               :href="'/res/silabos/' + curso.silabo.slug + '.pdf'">

                                                Ver sílabo
                                            </a>

                                            <h5 v-if="!curso.silabo && !curso.CursoProgramado.silabo_competencia">
                                                <span class="badge bg-danger">- No encontrado -</span>
                                            </h5>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{-- Custom Imports --}}
@section('css')

@endsection
@section('js')
    <script src="{{ elixir('js/main.js') }}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                semestres: [],
                cursos: []
            },
            ready: function() {
                var semestres = $("#semestres");
                this.semestres = JSON.parse(semestres.val());
                semestres.remove();
            },
            methods: {
                selectSemestre: function(semestre) {
                    this.cursos = semestre;
                }
            }
        });
    </script>
@endsection
