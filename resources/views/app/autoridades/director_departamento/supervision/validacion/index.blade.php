@extends('auditoria::layouts.app')
@section('pagetitle', 'Supervisión del cumplimiento de validación de actas - ' . $semestre)

{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Reportes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Validación de actas</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Validación de actas</h1>
    <p class="lead">
        Supervisión del cumplimiento de validación de actas
    </p>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row g-3" id="app">
        <div class="col-12 col-md-10 offset-md-1">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Legajos docentes</h5>
                    <p class="alert alert-dark">
                        Módulo de gestión para organizar y acceder a los legajos completos de los docentes, facilitando la
                        administración de su información profesional.
                    </p>
                    <form class="row g-3 align-items-center" id="form_semestre">
                        <div class="col-12 col-sm-4">
                            <div class="form-floating">
                                <select class="form-select" id="semestres" aria-label="Semestre" name="semestre"
                                    onchange="document.getElementById('form_semestre').submit();">
                                    @foreach ($semestres as $s)
                                        <option value="{{ $s->Semestre }}"
                                            {{ $s->Semestre === $semestre ? 'selected' : '' }}>
                                            {{ $s->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="semestres">Semestre: </label>
                                <input type="hidden" name="nifty" value="1">
                            </div>
                        </div>
                    </form>
                    <hr>
                    <div class="row g-3">
                        <div class="col-6">
                            <input type="hidden" id="api_url"
                                value="{{ route('api.departamento.actas.index', [$departamento_academico, 'semestre' => $semestre]) }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <table class="table table-bordered table-hover table-sm" id="docentes_table"
                                style="font-size: 11px; text-align: center">
                                <thead>
                                    <tr class="bg-gray">
                                        <th width="50%">Docente</th>
                                        <th width="20%">Actas</th>
                                        <th width="15%"></th>
                                        <th width="15%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="docente in docentes">
                                        <tr>
                                            <td class="text-left">
                                                <a target="_blank"
                                                    :href="'/trabajador/' + docente.Trabajador">@{{ docente.NombreCompleto }}</a>
                                            </td>
                                            <td>
                                                @{{ docente.resumen.actas }}/@{{ docente.resumen.total }}
                                                -
                                                @{{ obtenerPorcentaje(docente.resumen.actas, docente.resumen.total) }}%
                                                <div class="progress progress-sm">
                                                    <div :style="'width:' + obtenerPorcentaje(docente.resumen.actas, docente.resumen
                                                        .total) + '%'"
                                                        class="progress-bar"
                                                        :class="obtenerClase(docente.resumen.actas, docente.resumen.total)">
                                                        @{{ obtenerPorcentaje(docente.resumen.actas, docente.resumen.total) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <button class="btn btn-outline-secondary btn-xs"
                                                    v-if="!docente.viendo_cursos"
                                                    @click="docente.viendo_cursos = !docente.viendo_cursos">
                                                    Ver detalles
                                                </button>
                                                <button class="btn btn-secondary btn-xs" v-if="docente.viendo_cursos"
                                                    @click="docente.viendo_cursos = !docente.viendo_cursos">
                                                    Ocultar detalles
                                                </button>
                                            </td>
                                            <td>
                                                <a :href="'/departamento/{{ $departamento_academico->id }}/actas/' + docente
                                                    .Trabajador + '?semestre={{ $semestre }}'"
                                                    target="_blank" v-if="docente.resumen.actas == docente.resumen.total"
                                                    class="btn btn-primary btn-xs btn-round btn-labeled fa fa-print">
                                                    Imprimir constancia
                                                </a>
                                            </td>
                                        </tr>
                                        <tr v-if="docente.viendo_cursos" class="bg-gray-dark">
                                            <td colspan="4">
                                                <table class="table table-condensed">
                                                    <thead class="bg-dark-grey">
                                                        <tr>
                                                            <th>Escuela</th>
                                                            <th>Currícula</th>
                                                            <th>Curso</th>
                                                            <th>Nombre</th>
                                                            <th>Estado</th>
                                                            <th>Validado por</th>
                                                            <th>Fecha validación</th>
                                                        </tr>
                                                    </thead>
                                                    <tr v-for="curso in docente.cursos" v-if="curso.acta">
                                                        <td class="text-left">@{{ curso.escuela.nombre }}</td>
                                                        <td class="text-left">@{{ curso.Curricula }}</td>
                                                        <td class="text-left">@{{ curso.Curso }}</td>
                                                        <td class="text-left">
                                                            @{{ curso.nombre_curso }}
                                                        </td>
                                                        <td>
                                                            <div class="label label-success" v-if="curso.acta.aprobado">
                                                                Validado
                                                            </div>
                                                            <div class="label label-danger" v-else>No validado</div>
                                                        </td>
                                                        <td class="text-left">
                                                            @{{ curso.acta.usuario_aprueba }}
                                                        </td>
                                                        <td class="text-left">
                                                            @{{ curso.acta.updated_at }}
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </template>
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
    <script>
        new Vue({
            el: '#app',
            data: {
                docentes: [],
                docente: {},
                curso: {}
            },
            created: function() {},

            mounted: function() {

                //    $('#docentes_table').DataTable();
                this.fetchDocentes();
            },
            methods: {
                fetchDocentes: function(cursos) {
                    let self = this;
                    axios.get($("#api_url").val()).then(function(response) {
                        self.docentes = response.data;
                    }).catch(function() {});
                },
                obtenerPorcentaje: function(ingresados, total) {
                    return +((ingresados / total) * 100).toFixed(2);
                },
                obtenerClase: function(ingresados, total) {
                    if (this.obtenerPorcentaje(ingresados, total) <= 25) {
                        return 'progress-bar-danger'
                    }
                    if (this.obtenerPorcentaje(ingresados, total) <= 75) {
                        return 'progress-bar-warning'
                    }
                    if (this.obtenerPorcentaje(ingresados, total) <= 100) {
                        return 'progress-bar-success'
                    }
                    return 'progress-bar-pink'
                }
            }
        });
    </script>
@endsection
