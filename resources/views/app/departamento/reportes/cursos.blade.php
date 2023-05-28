@extends('layout.principal')
@section('pagetitle', 'Matriculados por curso - ' . $departamento->nombre . ', ' . $semestre)
@section('title')
    <hr class="new-section-sm bord-no mar-no">
    <div class="">
        <h3>Matriculados por curso</h3>
        <p class="text-light">{{ $departamento->nombre }}, {{ $semestre }}</p>
    </div>
    <hr class="new-section-md bord-no  mar-no">
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-xs-12">
            <div class="panel">
                <div class="panel-body">
                    <h5 class="panel-title">Cursos en el departamento</h5>
                    <div class="row">
                        <form id="form_semestre">
                            <div class="col-xs-12 col-sm-6 col-md-4">
                                <div class="form-group">
                                    <label for="escuela" class="control-label text-bold">Cambiar departamento
                                        académico</label>
                                    <select v-model="departamento" id="departamento" class="form-control">
                                        @foreach (user()->departamentos as $dep)
                                            <option value="{{ $dep->id }}">{{ $dep->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4">
                                <label for="semestres">Semestre: </label>
                                <select class="form-control" id="semestres" aria-label="Semestre" name="semestre" v-model="semestre">
                                    @foreach ($semestres as $s)
                                        <option value="{{ $s->id }}" {{ $s->id === $semestre ? 'selected' : '' }}>{{ $s->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4">
                                <label>&nbsp;</label><br>
                                <a :href="url_depa" class="btn btn-primary">Seleccionar</a>
                            </div>
                        </form>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-xs-12 table-responsive">
                            <table class="table table-bordered" id="tabla_cursos">
                                <thead>
                                    <tr>
                                        <th class="text-center">Código</th>
                                        <th>Escuela</th>
                                        <th>Curso</th>
                                        <th class="text-center">Tipo</th>
                                        <th class="text-center">Ciclo</th>
                                        <th class="text-center">Cr</th>
                                        <th class="text-center">HT</th>
                                        <th class="text-center">HP</th>
                                        <th>Docente</th>
                                        <th class="text-center">Sección</th>
                                        <th class="text-center">Grupos</th>
                                        <th class="text-center">Alumnos</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cursos as $curso)
                                        <tr>
                                            <td class="text-center">{{ $curso->codigo }}</td>
                                            <td>{{ $curso->escuela->nombre }}</td>
                                            <td>{{ $curso->nombre }}</td>
                                            <td class="text-center">{{ $curso->tipo }}</td>
                                            <td class="text-center">{{ $curso->ciclo->romano }}</td>
                                            <td class="text-center">{{ $curso->creditos }}</td>
                                            <td class="text-center">{{ $curso->horas_teoria }}</td>
                                            @if ($curso->horas_practica === $curso->horas_practica_reales)
                                                <td class="text-center">{{ $curso->horas_practica }}</td>
                                            @else
                                                <td class="text-center">{{ $curso->horas_practica }} ({{ $curso->horas_practica_reales }})</td>
                                            @endif
                                            <td>{{ $curso->docente->nombre_completo }}</td>
                                            <td class="text-center">{{ $curso->seccion }}</td>
                                            <td class="text-center">{{ $curso->grupos }}</td>
                                            <td class="text-center">{{ $curso->alumnos }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $(document).ready(function() {
            $("#tabla_cursos").dataTable();
        });

        new Vue({
            el: "#app",
            data: {
                departamento: {{$departamento->id}},
                semestre: '{{$semestre}}'
            },
            computed: {
                url_depa: function(){
                    return '/departamento/' + this.departamento + '/cursos?semestre=' + this.semestre;
                }
            }

        });
    </script>
@endsection
