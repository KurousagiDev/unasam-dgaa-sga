@extends('layout.principal')
@section('pagetitle', 'Lectura de anuncios - Docentes')
@section('title')
    <h1 class="page-header text-overflow">Lectura de anuncios</h1>
    <p class="text-light">Revisa si los docentes completaron el anuncio seleccionado y marca o desmarca el llenado</p>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Docentes</h3>
                </div>
                <div class="panel-body">
                    <form method="GET" action="{{ route('configuraciones.lecturas_anuncios') }}" class="form-horizontal">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="anuncio_id" class="control-label">Anuncio</label>
                                    <select id="anuncio_id" name="anuncio_id" class="form-control" onchange="this.form.submit()">
                                        @forelse ($anuncios as $anuncio)
                                            <option value="{{ $anuncio }}" {{ (string) $anuncioId === (string) $anuncio ? 'selected' : '' }}>
                                                {{ $anuncio }}
                                            </option>
                                        @empty
                                            <option value="">No hay anuncios registrados</option>
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="q" class="control-label">Buscar docente</label>
                                    <div class="input-group">
                                        <input type="text" id="q" name="q" class="form-control"
                                               value="{{ $busqueda }}"
                                               placeholder="Código, DNI o nombre">
                                        <span class="input-group-btn">
                                            <button type="submit" class="btn btn-primary">Buscar</button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <p class="text-muted">
                        Anuncio <strong>@{{ anuncioId || '—' }}</strong>
                        · {{ $docentes->total() }} docentes activos
                        @if ($busqueda)
                            · búsqueda "{{ $busqueda }}"
                        @endif
                    </p>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-condensed">
                            <thead>
                            <tr>
                                <th>Código</th>
                                <th>DNI</th>
                                <th>Nombre</th>
                                <th>Departamento</th>
                                <th class="text-center">Completó el anuncio</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="docente in docentes">
                                <td>@{{ docente.id }}</td>
                                <td>@{{ docente.dni }}</td>
                                <td>@{{ docente.nombre }}</td>
                                <td>@{{ docente.departamento }}</td>
                                <td class="text-center">
                                    <label class="form-checkbox form-icon form-success mar-no">
                                        <input type="checkbox"
                                               v-model="docente.lleno"
                                               v-on:change="toggle(docente)"
                                               v-bind:disabled="guardando || !anuncioId">
                                        <span v-if="docente.lleno">Sí</span>
                                        <span v-else>No</span>
                                    </label>
                                </td>
                            </tr>
                            <tr v-if="docentes.length === 0">
                                <td colspan="5" class="text-center text-muted">No hay docentes para el filtro seleccionado</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center">
                        {!! $docentes->render() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                docentes: {!! json_encode($lista) !!},
                anuncioId: {!! json_encode($anuncioId) !!},
                guardando: false
            },
            methods: {
                toggle: function (docente) {
                    var self = this;
                    var valor = docente.lleno ? 1 : 0;
                    this.guardando = true;
                    this.$http.patch('{{ route('configuraciones.lecturas_anuncios.toggle') }}', {
                        trabajador_id: docente.id,
                        anuncio_id: this.anuncioId,
                        valor: valor
                    }).then(function () {
                        self.guardando = false;
                    }).catch(function () {
                        docente.lleno = !valor;
                        self.guardando = false;
                        swal('Error', 'No se pudo actualizar la lectura', 'error');
                    });
                }
            }
        });
    </script>
@endsection
