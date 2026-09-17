@extends('layouts.nifty3.app')

@section('pagetitle', 'Horas reales de cursos')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Procesos</a></li>
            <li class="breadcrumb-item"><a href="#">General</a></li>
            <li class="breadcrumb-item"><a href="{{ route('procesos.general.cursos') }}">Cursos</a></li>
            <li class="breadcrumb-item active" aria-current="page">Horas reales</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Inconsistencias de HorasReales</h1>
    <p class="lead">
        Regla general: HorasReales = HorasTeoria + HorasPractica.
        Este módulo lista cursos con HorasReales nula o con valores que no cumplen la regla.
    </p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body d-flex flex-wrap gap-2 justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-warning text-dark me-2">
                            Nulos: <span v-text="totales.nulos"></span>
                        </span>
                        <span class="badge bg-danger">
                            Inconsistentes: <span v-text="totales.inconsistentes"></span>
                        </span>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                @click.prevent="cargar" :disabled="cargando">
                            Recargar
                        </button>
                        <button type="button" class="btn btn-primary btn-sm"
                                @click.prevent="corregirNulos"
                                :disabled="cargando || totales.nulos === 0">
                            Corregir nulos en bloque
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Cursos con HorasReales = NULL</h5>
                    <p class="text-muted mb-3">
                        Al corregir, se asignará HorasReales = HorasTeoria + HorasPractica.
                    </p>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm align-middle">
                            <thead>
                            <tr>
                                <th>Escuela</th>
                                <th>Curricula</th>
                                <th>Curso</th>
                                <th>Nombre</th>
                                <th>Ciclo</th>
                                <th>H. Teoria</th>
                                <th>H. Practica</th>
                                <th>H. Reales</th>
                                <th>Esperado</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-if="!cargando && nulos.length === 0">
                                <td colspan="9" class="text-center text-muted">No hay cursos con HorasReales nula.</td>
                            </tr>
                            <tr v-for="curso in nulos" :key="'n-' + curso.Escuela + '-' + curso.Curricula + '-' + curso.Curso">
                                <td class="text-center" v-text="curso.Escuela"></td>
                                <td class="text-center" v-text="curso.Curricula"></td>
                                <td v-text="curso.Curso"></td>
                                <td v-text="curso.Nombre"></td>
                                <td class="text-center" v-text="curso.Ciclo"></td>
                                <td class="text-center" v-text="curso.HorasTeoria"></td>
                                <td class="text-center" v-text="curso.HorasPractica"></td>
                                <td class="text-center text-warning fw-semibold">NULL</td>
                                <td class="text-center" v-text="curso.horas_esperadas"></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Cursos con HorasReales inconsistente</h5>
                    <p class="text-muted mb-3">
                        HorasReales distinta de HorasTeoria + HorasPractica. Estos no se corrigen automáticamente.
                    </p>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm align-middle">
                            <thead>
                            <tr>
                                <th>Escuela</th>
                                <th>Curricula</th>
                                <th>Curso</th>
                                <th>Nombre</th>
                                <th>Ciclo</th>
                                <th>H. Teoria</th>
                                <th>H. Practica</th>
                                <th>H. Reales</th>
                                <th>Esperado</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-if="!cargando && inconsistentes.length === 0">
                                <td colspan="9" class="text-center text-muted">No hay cursos inconsistentes.</td>
                            </tr>
                            <tr v-for="curso in inconsistentes"
                                :key="'i-' + curso.Escuela + '-' + curso.Curricula + '-' + curso.Curso">
                                <td class="text-center" v-text="curso.Escuela"></td>
                                <td class="text-center" v-text="curso.Curricula"></td>
                                <td v-text="curso.Curso"></td>
                                <td v-text="curso.Nombre"></td>
                                <td class="text-center" v-text="curso.Ciclo"></td>
                                <td class="text-center" v-text="curso.HorasTeoria"></td>
                                <td class="text-center" v-text="curso.HorasPractica"></td>
                                <td class="text-center text-danger fw-semibold" v-text="curso.HorasReales"></td>
                                <td class="text-center" v-text="curso.horas_esperadas"></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/app/maestros/cursos-horas-reales.js') }}?v=1"></script>
@endsection
