@extends('layouts.nifty3.app')
@section('pagetitle', 'Fichas de datos del docente')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('docente.index') }}">Fichas</a></li>
            <li class="breadcrumb-item active" aria-current="page">Mis fichas</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Mis fichas de datos</h1>
    <p class="lead">
        Ficha del semestre vigente y historial de legajos anteriores
    </p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        {{-- Featured: semestre actual --}}
        <div class="col-12">
            <div class="card border-primary border-2">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h5 class="card-title mb-0">
                            <i class="pli-calendar-4 me-1"></i>
                            Semestre actual
                        </h5>
                        <small class="text-muted">{{ $semestreActual }}</small>
                    </div>
                    @if ($fichaActual)
                        <span class="badge bg-success">Ficha registrada</span>
                    @else
                        <span class="badge bg-warning text-dark">Sin ficha</span>
                    @endif
                </div>
                <div class="card-body">
                    @if ($fichaActual)
                        <div class="row g-3 align-items-center">
                            <div class="col-12 col-lg-7">
                                <h4 class="mb-1">
                                    {{ $fichaActual->apellido_paterno }} {{ $fichaActual->apellido_materno }} {{ $fichaActual->nombres }}
                                </h4>
                                <div class="row g-2 text-muted">
                                    <div class="col-12 col-sm-6">
                                        <small class="text-uppercase d-block">DNI</small>
                                        <span class="text-dark">{{ $fichaActual->dni }}</span>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <small class="text-uppercase d-block">Email</small>
                                        <span class="text-dark">{{ $fichaActual->email ?: '—' }}</span>
                                    </div>
                                    <div class="col-12">
                                        <small class="text-uppercase d-block">Departamento académico</small>
                                        <span class="text-dark">
                                            {{ $fichaActual->departamento ? $fichaActual->departamento->nombre : 'No registrado' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-5">
                                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                                    <a href="{{ route('trabajador.docente.show', [$fichaActual->trabajador, 'docente' => $fichaActual]) }}"
                                       class="btn btn-outline-info"
                                       target="_blank">
                                        <i class="pli-eye me-1"></i> Ver
                                    </a>
                                    <a href="{{ route('trabajador.docente.show', [$fichaActual->trabajador, 'docente' => $fichaActual, 'op' => 'download']) }}"
                                       class="btn btn-outline-secondary">
                                        <i class="pli-download me-1"></i> Descargar
                                    </a>
                                    <a href="{{ route('trabajador.docente.edit', [$fichaActual->trabajador, $fichaActual]) }}"
                                       class="btn btn-warning">
                                        <i class="pli-pencil me-1"></i> Editar
                                    </a>
                                    <form action="{{ route('trabajador.docente.destroy', [$fichaActual->trabajador, $fichaActual]) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('¿Eliminar esta ficha del semestre actual?');">
                                        {{ csrf_field() }}
                                        {{ method_field('DELETE') }}
                                        <button type="submit" class="btn btn-outline-danger">
                                            <i class="pli-trash me-1"></i> Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="row g-4 align-items-center">
                            <div class="col-12 col-lg-5">
                                <h4 class="mb-2">Aún no hay ficha para {{ $semestreActual }}</h4>
                                <p class="text-muted mb-0">
                                    Puede copiar una ficha de un semestre anterior o crear una nueva desde cero.
                                </p>
                            </div>
                            <div class="col-12 col-lg-7">
                                @if ($historial->count())
                                    <div class="row g-2 align-items-end mb-3">
                                        <div class="col-12 col-sm-7">
                                            <label for="semestre_origen" class="form-label mb-1">Copiar desde semestre</label>
                                            <select id="semestre_origen" class="form-select" v-model="semestreOrigen">
                                                <option v-for="item in historial" :key="item.id" :value="item.id"
                                                        v-text="item.semestre + ' — ' + item.nombre"></option>
                                            </select>
                                        </div>
                                        <div class="col-12 col-sm-5">
                                            <a class="btn btn-primary w-100"
                                               :href="urlCopia"
                                               :class="{ disabled: !urlCopia }">
                                                <i class="pli-file-copy me-1"></i> Copiar al semestre actual
                                            </a>
                                        </div>
                                    </div>
                                    <div class="text-muted small mb-3">o</div>
                                @endif
                                <a href="{{ route('trabajador.docente.create', $trabajador) }}"
                                   class="btn btn-outline-primary">
                                    <i class="pli-add me-1"></i> Crear ficha nueva
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Historial --}}
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="card-title mb-0">Historial</h5>
                            <small class="text-muted">Fichas de semestres anteriores</small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center" width="12%">Semestre</th>
                                    <th>Apellidos y nombres</th>
                                    <th>DNI</th>
                                    <th>Departamento Académico</th>
                                    <th>Email</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($historial as $ficha)
                                    <tr>
                                        <td class="text-center fw-semibold">{{ $ficha->semestre }}</td>
                                        <td>
                                            {{ $ficha->apellido_paterno }} {{ $ficha->apellido_materno }} {{ $ficha->nombres }}
                                        </td>
                                        <td>{{ $ficha->dni }}</td>
                                        <td>{{ $ficha->departamento ? $ficha->departamento->nombre : 'No registrado' }}</td>
                                        <td>{{ $ficha->email }}</td>
                                        <td class="text-center text-nowrap">
                                            <a href="{{ route('trabajador.docente.show', [$ficha->trabajador, 'docente' => $ficha]) }}"
                                               class="btn btn-sm btn-outline-info"
                                               target="_blank"
                                               data-bs-toggle="tooltip"
                                               title="Ver ficha">
                                                <i class="pli-eye me-1"></i> Ver
                                            </a>
                                            <a href="{{ route('trabajador.docente.show', [$ficha->trabajador, 'docente' => $ficha, 'op' => 'download']) }}"
                                               class="btn btn-sm btn-outline-secondary"
                                               data-bs-toggle="tooltip"
                                               title="Descargar">
                                                <i class="pli-download me-1"></i> Descargar
                                            </a>
                                            @if (!$fichaActual)
                                                <a href="{{ route('trabajador.docente.copy', [$ficha->trabajador, $ficha]) }}"
                                                   class="btn btn-sm btn-outline-primary"
                                                   data-bs-toggle="tooltip"
                                                   title="Copiar al semestre actual">
                                                    <i class="pli-file-copy me-1"></i> Copiar
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            No hay fichas históricas registradas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        @if (!$fichaActual && $historial->count())
            Vue.createApp({
                data: function () {
                    return {
                        semestreOrigen: {{ $historial->first()->id }},
                        historial: {!! json_encode($historial->map(function ($ficha) use ($trabajador) {
                            return [
                                'id' => $ficha->id,
                                'semestre' => $ficha->semestre,
                                'nombre' => trim($ficha->apellido_paterno . ' ' . $ficha->apellido_materno . ' ' . $ficha->nombres),
                                'copyUrl' => route('trabajador.docente.copy', [$trabajador, $ficha]),
                            ];
                        })->values()->all()) !!}
                    };
                },
                computed: {
                    urlCopia: function () {
                        var seleccionado = this.historial.find(function (item) {
                            return item.id == this.semestreOrigen;
                        }.bind(this));
                        return seleccionado ? seleccionado.copyUrl : '#';
                    }
                }
            }).mount('#app');
        @endif

        @if (Session::has('message'))
            Swal.fire({
                icon: '{{ Session::get('type') == 'danger' ? 'error' : (Session::get('type') == 'warning' ? 'warning' : 'success') }}',
                title: '',
                text: '{{ Session::get('message') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif
    </script>
@endsection
