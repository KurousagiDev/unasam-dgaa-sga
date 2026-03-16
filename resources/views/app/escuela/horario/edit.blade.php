@extends('layouts.nifty3.app')

@section('pagetitle', 'Horario - ' . $escuela->abreviatura)

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/escuela') }}" class="text-decoration-none">Escuela</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/escuela/' . $escuela->id) }}" class="text-decoration-none">{{ $escuela->nombre }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Programar horarios</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Horarios — {{ $escuela->nombre }}</h1>
    <p class="lead">{{ $escuela->abreviatura }}</p>
@endsection

@section('content')
    <div id="app" class="row">
        <div class="col-md-8">
            <div class="card border" id="tabla_horarios">
                <div class="card-header">
                    <div class="float-end" v-if="curso_iniciado" style="font-size: 14px">
                        <span class="badge bg-secondary text-uppercase" v-if="curso.virtual == 0">Presencial</span>
                        <span class="badge bg-secondary text-uppercase" v-if="curso.virtual == 1">No presencial</span>
                        <span class="badge bg-secondary text-uppercase" v-if="curso.virtual == 2">Semipresencial</span>
                    </div>
                    <h5 class="card-title mb-0" v-if="curso_iniciado">
                        @{{ curso.nombre }}
                        <small class="text-muted">{{ $escuela->abreviatura }}</small>
                        |
                        <span class="badge bg-primary">Horas Teoría: @{{ curso.horas_teoria }}</span>
                        <span class="badge bg-danger">Horas Práctica: @{{ curso.horas_practica }} (@{{ (curso.horas_reales - curso.horas_teoria) }})</span>
                    </h5>
                    <h5 class="card-title mb-0" v-else>Curso no seleccionado</h5>
                    <input type="hidden" id="escuela_datos" value="{{ $escuela }}">
                </div>
                <div class="card-body" v-if="curso">
                    <div class="row">
                        <div class="col-12 col-sm-6" v-for="(seccion, key) in secciones" :key="key">
                            <h6 class="fw-bold mb-2">Sección @{{ key }}</h6>
                            <div class="btn-group flex-wrap" role="group">
                                <template v-for="grupo in seccion" :key="grupo.grupo">
                                    <input type="radio" class="btn-check" name="seccion" :id="'seccion' + key + grupo.grupo"
                                           v-model="selecciones.seccion" :value="grupo" autocomplete="off"
                                           :disabled="grupo.integrado == 'H'">
                                    <label class="btn btn-outline-primary btn-sm mb-1"
                                           :for="'seccion' + key + grupo.grupo"
                                           :title="grupo.integrado == 'H' ? 'No se puede programar, este grupo corresponde a un grupo HIJO.' : 'Seleccionar'"
                                           :class="{ 'disabled': grupo.integrado == 'H' }">
                                        @{{ grupo.tipo }}@{{ grupo.tipo == 'P' ? ' - ' + grupo.grupo : '' }} - @{{ grupo.docente }}
                                    </label>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-header">
                    <div class="btn-group flex-wrap">
                        <a :href="'/ambiente/' + selecciones.ambiente.codigo + '/horario/{{ semestre_adelanto() }}'"
                           class="btn btn-outline-secondary btn-sm" target="_blank">Horario Ambiente</a>
                        <a :href="'/trabajador/' + selecciones.seccion.docente_id + '/horario/{{ semestre_adelanto() }}'"
                           class="btn btn-outline-secondary btn-sm" target="_blank">Horario docente</a>
                        <a :href="'/escuela/' + {{ $escuela->id }} + '/horario/{{ semestre_adelanto() }}?curricula=' + curso.curricula + '&ciclo=' + selecciones.curso.ciclo"
                           class="btn btn-outline-secondary btn-sm" target="_blank">Horario del ciclo</a>
                        @if(user()->administrador())
                        <button type="button" class="btn btn-sm" :class="is_admin ? 'btn-info' : 'btn-outline-danger'" @click="is_admin = !is_admin">
                            Habilitar cruces
                        </button>
                        @endif
                    </div>
                    <h5 class="card-title mb-0 mt-2">
                        <span class="badge bg-secondary">@{{ curso.nombre }}</span> |
                        <span class="badge bg-info">@{{ selecciones.ambiente.codigo }}</span> |
                        <span class="badge bg-success">@{{ selecciones.seccion.tipo }} - @{{ selecciones.seccion.seccion }} - @{{ selecciones.seccion.grupo }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if (user()->administrador() || user()->esJefeLaboratorio())
                        <input type="hidden" id="mostrar_todo" value="1">
                    @else
                        <input type="hidden" id="mostrar_todo" value="0">
                    @endif

                    <div class="row" v-if="horariosInicializados">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th class="text-center" @click="hora_12 = !hora_12">Hora</th>
                                        <th class="text-center">Lunes</th>
                                        <th class="text-center">Martes</th>
                                        <th class="text-center">Miércoles</th>
                                        <th class="text-center">Jueves</th>
                                        <th class="text-center">Viernes</th>
                                        <th class="text-center">Sábado</th>
                                    </tr>
                                </thead>
                                <tbody v-show="selecciones.seccion.integrado != 'H'">
                                    <template v-for="(periodo, idx) in periodos" :key="'p-' + idx">
                                        <tr v-if="periodo.tipo === 'receso'">
                                            <td class="fw-bold text-center bg-light" colspan="7">Receso @{{ periodo.inicio }} - @{{ periodo.fin }}</td>
                                        </tr>
                                        <tr v-else>
                                            @include('app.escuela.horario._edit.horario')
                                        </tr>
                                    </template>
                                </tbody>
                                <tbody v-show="selecciones.seccion.integrado == 'H'">
                                    <tr>
                                        <td colspan="7">
                                            No se puede programar, este curso corresponde a una sección o grupo HIJO.<br>
                                            <span class="fw-semibold">Por favor modifique el horario en el curso padre.</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border">
                <div class="card-header">
                    <div class="btn-group">
                        <button type="button" class="btn btn-outline-secondary btn-sm" @click="toggleListaHoras()">
                            <i class="pli-refresh"></i> @{{ lista_horas_visible ? 'Ver cursos y ambientes' : 'Ver lista de horas' }}
                        </button>
                    </div>
                    <h5 class="card-title mb-0 mt-2">@{{ lista_horas_visible ? 'Horario' : 'Cursos' }}</h5>
                </div>
                <div class="card-body" v-if="!lista_horas_visible">
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="input-group">
                                <input type="text" v-model="filtro.cursos" class="form-control" placeholder="Filtrar">
                                <span class="input-group-text"><i class="pli-data-search"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="overflow-auto" style="height: 200px;" id="lista_cursos">
                                <div>
                                    <div class="list-group list-group-flush" style="font-size: 11px">
                                        <a href="#" class="list-group-item list-group-item-action"
                                           v-for="curso in cursosFiltrados"
                                           :class="{ 'active': curso.seleccionado }"
                                           @click.prevent="seleccionarCurso(curso)">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-info">@{{ curso.ciclo }}</span>
                                                <span class="badge bg-success">@{{ curso.matriculados }} | @{{ curso.secciones }}</span>
                                            </div>
                                            <p class="mb-0 fw-bold small">@{{ curso.nombre }} <small class="text-muted">Cur: @{{ curso.curricula }}</small></p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body" v-if="lista_horas_visible" id="panel_horario_curso">
                    <div class="row">
                        <div class="col-12">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Día</th>
                                            <th>Hora</th>
                                            <th>Tipo</th>
                                            <th>Ambiente</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="horario in horario_curso" :key="horario.horario">
                                            <td>@{{ horario.dia }}</td>
                                            <td>@{{ horario.hinicio }} - @{{ horario.hfin }}</td>
                                            <td>@{{ horario.tipohora }}</td>
                                            <td>@{{ horario.ambiente }}</td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm btn-icon"
                                                        :onclick="'$(\'#btn_ocupado_' + horario.horario + '\').click()'">
                                                    <i class="pli-remove"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card border mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Ambientes</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="input-group">
                                <input type="text" v-model="filtro.ambientes" class="form-control" placeholder="Filtrar">
                                <span class="input-group-text"><i class="pli-data-search"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <h6 class="fw-bold">Presenciales</h6>
                        </div>
                        <div class="col-12">
                            <div class="overflow-auto" style="height: 200px;" id="lista_ambientes">
                                <div>
                                    <div class="list-group list-group-flush" style="font-size: 11px">
                                        <template v-for="ambiente in ambientesFiltrados">
                                        <a href="#" class="list-group-item list-group-item-action"
                                           v-if="ambiente.codigo != 'VIRT'"
                                           :class="{ 'active': ambiente.seleccionado }"
                                           @click.prevent="seleccionaAmbiente(ambiente)">
                                           
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-primary">@{{ ambiente.codigo }}</span>
                                            </div>
                                            <p class="mb-0 fw-bold small">@{{ ambiente.nombre }}</p>
                                        </a>
                                    </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            <h6 class="fw-bold">No presenciales</h6>
                        </div>
                        <div class="col-12">
                            <div class="list-group list-group-flush" style="font-size: 11px">
                                <template  v-for="ambiente in ambientes">
                                    <a href="#" class="list-group-item list-group-item-action"
                                    v-if="ambiente.codigo == 'VIRT'"
                                    :class="{ 'active': ambiente.seleccionado }"
                                    @click.prevent="seleccionaAmbiente(ambiente)">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-danger">@{{ ambiente.codigo }}</span>
                                        </div>
                                        <p class="mb-0 fw-bold small">@{{ ambiente.nombre }}</p>
                                     
                                 </a>
                                </template>    
                               
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        td { border-color: #7f7f7f !important; vertical-align: middle !important; }
        .pad-no { padding: 0.25rem !important; }
        .horario-celda { min-height: 2rem; padding: 0.15rem; width: 100%; }
        .horario-celda .btn { font-size: 0.75rem; white-space: nowrap; }
        @keyframes pli-spin { to { transform: rotate(360deg); } }
        .pli-spin { animation: pli-spin 0.8s linear infinite; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/plugins/select2.css') }}">
@endsection

@section('js')
    {{-- Vue 3 + axios (layout nifty3 ya los incluye). Standalone sin compilación. --}}
    <script src="{{ asset('js/app/escuela/horario-standalone.js') }}"></script>
@endsection
