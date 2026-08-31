@extends('auditoria::layouts.app')

@section('pagetitle', 'Auditoría - Preactas de notas')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Preactas</a></li>
            <li class="breadcrumb-item active" aria-current="page">Inicio</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Preactas</h1>
    <p class="lead">
        Auditoría de notas ingresadas: {{ $curso_programado->datoscurso->Nombre }}
    </p>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-12 col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <h3 class="card-title">Iteraciones</h3>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            <div class="list-group">
                                <a href="#" v-for="(batch, item) in batches" :key="item"
                                    :class="{ 'active': batch_id == item }" @click="seleccionarBatch(item)"
                                    class="list-group-item list-group-item-action d-flex align-items-center justify-content-between list-group-item-sm">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="ratio ratio-1x1 rounded-circle m-1 p-4"
                                                :class="{ 'text-primary': batch_id != item }">
                                                <div class="d-flex align-items-center justify-content-center fs-2">
                                                    @{{ item }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="h6 d-block">
                                                @{{ batch }}
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-9">
            <div class="card">
                <div class="card-body" v-if="notas">
                    <div class="row">
                        <div class="col-12">
                            <h3 class="card-title">Preactas de notas <small>Batch: @{{ notas.batch }}</small></h3>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>N</th>
                                        <th>Código</th>
                                        <th>Alumno</th>
                                        <th v-for="(formula_id, variable_id) in notas.variables" class="text-center">
                                            @{{ variable_id }} <br> @{{ formula_id }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(dato, index) in notas.datos">
                                        <td>@{{ dato.n }}</td>
                                        <td>@{{ dato.codigo }}</td>
                                        <td>@{{ dato.nombre_completo }}</td>
                                        <td v-for="(formula_id, variable_id) in notas.variables">
                                            <span>@{{ dato[formula_id] }}</span>
                                            <span v-if="notas.batch_anterior && notas_all[notas.batch_anterior] && notas_all[notas.batch_anterior].datos[dato.codigo]">
                                                <small
                                                    v-if="dato[formula_id] != notas_all[notas.batch_anterior].datos[dato.codigo][formula_id]">
                                                    ( @{{ notas_all[notas.batch_anterior].datos[dato.codigo][formula_id] }} )
                                                </small>
                                            </span>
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
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                batches: [],
                batch_id: 0,
                notas_all: {},
                notas: {}
            },
            mounted() {
                this.getBatch();
            },
            methods: {
                getBatch() {
                    axios.get("{{ route('auditoria.preactas.data', $curso_programado->CursoProgramado) }}")
                        .then(response => {
                            this.batches = response.data.batches;
                            this.notas_all = response.data.new_notas;

                            for (let i in this.batches) {
                                this.batch_id = i;
                                this.notas = this.notas_all[this.batch_id];
                                break;
                            }
                        })
                        .catch(error => {
                            console.log(error);
                        });
                },
                seleccionarBatch(batch_id) {
                    this.batch_id = batch_id;
                }
            },
            watch: {
                batch_id() {
                    this.notas = this.notas_all[this.batch_id];
                }
            }
        });
    </script>
@endsection
