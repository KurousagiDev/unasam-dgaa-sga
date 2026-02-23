@extends('layouts.nifty3.app')
@section('pagetitle', 'Status asistencia docente')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Docentes</a></li>
            <li class="breadcrumb-item"><a
                   href="{{ route('trabajador.show', $trabajador) }}">{{ $trabajador->NombreCompleto }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Asistencia</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Diagnóstico de asistencia</h1>
    <p class="lead">
        Revisa si la programación de la asistencia del docente es correcta.
    </p>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row g-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <h5 class="card-title">Información</h5>
                        </div>
                        <div class="col-12 table-responsive">
                            <input type="hidden" id="datos" value="{{ json_encode($sesiones_simuladas) }}">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="text-center">Curso</th>
                                        <th colspan="4" class="text-center">Sesiones simuladas</th>
                                        <th colspan="4" class="text-center">Sesiones reales</th>
                                        <th rowspan="2" class="text-center">Acción</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center">N° Sesión</th>
                                        <th class="text-center">Día</th>
                                        <th class="text-center">Fecha inicio</th>
                                        <th class="text-center">Fecha fin</th>
                                        <th class="text-center">N° Sesión</th>
                                        <th class="text-center">Día</th>
                                        <th class="text-center">Fecha inicio</th>
                                        <th class="text-center">Fecha fin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @include('asistencia.docente.status._table')

                                </tbody>
                            </table>
                            {{ json_encode($sesiones_reales_no_programadas) }}
                            <hr>
                            {{ json_encode($sesiones_aproximadas_no_programadas) }}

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
        const {
            createApp
        } = Vue;

        createApp({
            data() {
                return {
                    sesiones: []
                }
            },
            mounted() {
                this.sesiones = JSON.parse(document.getElementById('datos').value);
            },
            methods: {
                corregir(sesion) {
                    sesion.loading = true;
                    axios.get('/asistencia/trabajador/status/' + sesion.curso_programado_id, {
                            params: {
                                type: sesion.curso_programado_type,
                                sesion: sesion.numero_sesion,
                            }
                        })
                        .then(response => {
                            sesion.loading = false;
                            sesion.loaded = true;
                        })
                        .catch(error => {});
                },
                eliminarSesionReal(id) {
                    Swal.fire({
                        title: "¿Está seguro de que desea eliminar la sesión real seleccionada?",
                        text: "Esta operación no puede ser revertida",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Sí, eliminar",
                        cancelButtonText: "Cancelar"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete('/asistencia/trabajador/status/' + id)
                                .then(response => {
                                 //   window.location.reload();
                                })
                                .catch(error => {});
                        }
                    });
                }
            }
        }).mount("#content")
    </script>
@endsection
