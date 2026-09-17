@extends('layouts.nifty3.app')

@section('pagetitle', 'Edición general de cursos')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Procesos</a></li>
            <li class="breadcrumb-item"><a href="#">General</a></li>
            <li class="breadcrumb-item active" aria-current="page">Cursos</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Edición general de cursos</h1>
    <p class="lead">Filtros por escuela y currícula con edición rápida.</p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <input type="hidden" value="{{ $escuelas }}" id="escuelas">

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Filtro de cursos</h5>
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <div class="form-group">
                                <label for="escuela_id" class="form-label">Escuela</label>
                                <select class="form-control" id="escuela_id" v-model="escuelaSeleccionadaId">
                                    <option value="">Seleccionar Escuela...</option>
                                    <option v-for="escuela in escuelas" :key="escuela.escuela_id" :value="escuela.escuela_id"
                                            v-text="escuela.nombre"></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="form-group">
                                <label for="curricula_id" class="form-label">Currícula</label>
                                <select class="form-control" id="curricula_id" v-model="curriculaSeleccionadaId"
                                        :disabled="!escuelaSeleccionada">
                                    <option value="">Seleccionar Currícula...</option>
                                    <option v-for="curricula in curriculasDisponibles" :key="curricula.Curricula"
                                            :value="curricula.Curricula"
                                            v-text="curricula.Curricula + ' - ' + curricula.Descripcion"></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <button class="btn btn-primary form-control"
                                    @click.prevent="buscarCursos"
                                    :disabled="!puedeBuscar">
                                Buscar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Cursos</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm align-middle">
                            <thead>
                            <tr>
                                <th>Curso</th>
                                <th>Nombre</th>
                                <th>Ciclo</th>
                                <th>Creditos</th>
                                <th>Horas Teoria</th>
                                <th>Horas Practica</th>
                                <th>Horas Reales</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-if="cursos.length === 0">
                                <td colspan="8" class="text-center text-muted">No hay cursos para mostrar.</td>
                            </tr>
                            <tr v-for="curso in cursos" :key="curso.Curso">
                                <td v-text="curso.Curso"></td>
                                <td v-text="curso.Nombre"></td>
                                <td class="text-center" v-text="curso.Ciclo"></td>
                                <td class="text-center" v-text="curso.NumeroCreditos"></td>
                                <td class="text-center" v-text="curso.HorasTeoria"></td>
                                <td class="text-center" v-text="curso.HorasPractica"></td>
                                <td class="text-center" v-text="curso.HorasReales"></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary"
                                            @click.prevent="abrirModalEdicion(curso)">
                                        Editar
                                    </button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade"
             :class="{ show: editModal }"
             :style="{ display: editModal ? 'block' : 'none' }"
             tabindex="-1"
             role="dialog"
             aria-modal="true"
             @keydown.esc="cerrarModalEdicion">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">
                            Editar Curso - <span v-text="item.Curso"></span>
                        </h4>
                        <button type="button" class="btn-close" aria-label="Close"
                                @click.prevent="cerrarModalEdicion"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_curso" class="form-label">Curso</label>
                                    <input type="text" id="edit_curso" class="form-control" :value="item.Curso" readonly disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_nombre" class="form-label">Nombre</label>
                                    <input type="text" id="edit_nombre" class="form-control" v-model="item.Nombre">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_ciclo" class="form-label">Ciclo</label>
                                    <select id="edit_ciclo" class="form-control" v-model="item.Ciclo">
                                        <option value="">Seleccionar Ciclo...</option>
                                        <option v-for="ciclo in ciclos" :key="ciclo.id" :value="ciclo.Ciclo"
                                                v-text="ciclo.Ciclo"></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="edit_creditos" class="form-label">NumeroCreditos</label>
                                    <input type="number" step="0.01" id="edit_creditos" class="form-control"
                                           v-model="item.NumeroCreditos">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="edit_horas_teoria" class="form-label">HorasTeoria</label>
                                    <input type="number" step="0.01" id="edit_horas_teoria" class="form-control"
                                           v-model="item.HorasTeoria">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="edit_horas_practica" class="form-label">HorasPractica</label>
                                    <input type="number" step="0.01" id="edit_horas_practica" class="form-control"
                                           v-model="item.HorasPractica">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="edit_horas_reales" class="form-label">HorasReales</label>
                                    <input type="number" step="0.01" id="edit_horas_reales" class="form-control"
                                           v-model="item.HorasReales">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" @click.prevent="cerrarModalEdicion">Cancelar</button>
                        <button type="button" class="btn btn-primary" @click.prevent="guardarEdicion">Guardar cambios</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="editModal" class="modal-backdrop fade show"></div>
    </div>
@endsection

@section('css')
    <style>
        th {
            vertical-align: middle !important;
            text-align: center;
        }
    </style>
@endsection

@section('js')
    <script src="{{ asset('js/app/maestros/cursos-general.js') }}?v=3"></script>
@endsection
