@extends('layouts.nifty4.app')

@section('header')
<style>
.formula-preview-math math { font-size: 1.1rem; vertical-align: middle; display: inline; }
</style>
    <div class="content__wrap py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('medicina.carga.index') }}" class="text-decoration-none">Medicina - Carga</a></li>
                <li class="breadcrumb-item active" aria-current="page">Fórmulas</li>
            </ol>
        </nav>
        <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Fórmulas</h1>
        <p class="lead">Seleccione departamento académico, semestre y curso.</p>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-secondary mb-2 border-2">
                <div class="card-header toolbar">
                    <div class="toolbar-start">
                        <h5 class="m-0">Filtros</h5>
                    </div>
                    <div class="toolbar-end">
                        <button type="button" class="btn btn-icon btn-secondary btn-xs" data-bs-toggle="collapse" data-bs-target="#medicina-formulas-filtros" aria-expanded="true" aria-controls="medicina-formulas-filtros">
                            <i class="psi-min"></i>
                        </button>
                    </div>
                </div>
                <div id="medicina-formulas-filtros" class="collapse show">
                    <div class="card-body">
                        <form action="{{ route('medicina.formulas.index') }}" method="GET" class="row g-2 align-items-end">
                            <div class="col-12 col-md-6 col-lg-3">
                                <label for="departamento" class="form-label">Departamento académico</label>
                                <select name="departamento" id="departamento" class="form-select" onchange="this.form.submit()">
                                    @foreach ($departamentos as $dep)
                                        <option value="{{ $dep->id }}" {{ (string) $dep->id === (string) $departamento ? 'selected' : '' }}>
                                            {{ $dep->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6 col-lg-3">
                                <label for="semestre" class="form-label">Semestre</label>
                                <select name="semestre" id="semestre" class="form-select" onchange="this.form.submit()">
                                    @foreach ($semestres as $s)
                                        <option value="{{ $s->Semestre }}" {{ (string) $s->Semestre === (string) $semestre ? 'selected' : '' }}>
                                            {{ $s->nombre ?? $s->Semestre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6 col-lg-3">
                                <label for="curso_id" class="form-label">Curso</label>
                                <select name="curso_id" id="curso_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">-- Seleccione un curso --</option>
                                    @foreach ($cursos as $c)
                                        <option value="{{ $c->id }}" {{ (string) $c->id === (string) $curso_id ? 'selected' : '' }}>
                                            {{ $c->Curso }} - {{ $c->Nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @if($curso)
                            <div class="col-12 col-md-6 col-lg-3">
                                <label for="docente_id" class="form-label">Docente</label>
                                <select name="docente_id" id="docente_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">-- Seleccione docente --</option>
                                    @foreach ($opcionesDocente as $opt)
                                        <option value="{{ $opt['valor'] }}" {{ (string) $opt['valor'] === (string) $docente_id ? 'selected' : '' }}>
                                            {{ $opt['etiqueta'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                            <div class="col-12 col-lg-2">
                                <button type="submit" class="btn btn-primary">Aplicar</button>
                            </div>
                        </form>

                        @if($cursos->isEmpty())
                            <div class="alert alert-info mt-3 mb-0">
                                No hay cursos con múltiples docentes para el departamento y semestre seleccionados. Utilice <a href="{{ route('medicina.carga.index') }}?departamento={{ $departamento }}&semestre={{ urlencode($semestre) }}">Carga</a> para configurarlos.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($curso)
        <div id="app-formulas" class="row">
            <div class="col-12">
                <div class="card border">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="m-0">{{ $curso->Curso }} — {{ $curso->Nombre }}</h5>
                            <p class="text-muted small mb-0">Defina las variables de la fórmula. Puede asignar un docente por variable (por defecto el principal).</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-primary btn-sm" @click="addCriterio">
                                <i class="psi-plus"></i> Agregar criterio
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" @click="addDosSubcriteriosATodas">
                                <i class="psi-plus"></i> Agregar 2 subcriterios a cada variable
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="form-formulas">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 8%;">Variable</th>
                                            <th style="width: 25%;">Descripción</th>
                                            <th style="width: 8%;">Peso</th>
                                            <th style="width: 12%;">Fecha programada</th>
                                            <th style="width: 22%;">Docente</th>
                                            <th style="width: 10%;">Control</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(variable, idx) in variables" :key="idx">
                                            <tr>
                                                <td>
                                                    <input type="text" class="form-control form-control-sm" v-model="variable.variable"
                                                           placeholder="Ej. EP" maxlength="4" required>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control form-control-sm" v-model="variable.descripcion"
                                                           placeholder="Descripción" required>
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control form-control-sm" v-model.number="variable.peso"
                                                           placeholder="Peso" min="0" step="0.01" required>
                                                </td>
                                                <td>
                                                    <input type="date" class="form-control form-control-sm" v-model="variable.fecha_programada"
                                                           placeholder="Fecha">
                                                </td>
                                                <td>
                                                    <select class="form-select form-select-sm" v-model="variable.docente_id">
                                                        <option v-for="opt in opcionesDocente" :key="opt.valor" :value="opt.valor">@{{ opt.etiqueta }}</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-icon btn-sm btn-outline-danger" @click.prevent="destroyVariable(idx)" title="Eliminar">
                                                        <i class="psi-remove"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-icon btn-sm" :class="variable.visible ? 'btn-info' : 'btn-outline-secondary'" @click.prevent="toggleDetalles(variable)" title="Ver detalles">
                                                        <i class="psi-check"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr v-show="variable.visible" class="table-light">
                                                <td colspan="5" class="small text-muted">Composición de la variable</td>
                                                <td>
                                                    <button type="button" class="btn btn-xs btn-outline-primary" @click.prevent="addDetalle(variable)">+ Componente</button>
                                                </td>
                                            </tr>
                                            <tr v-show="variable.visible && variable.detalles.length > 0">
                                                <td colspan="6" class="p-2">
                                                    <table class="table table-sm table-bordered mb-0">
                                                        <thead class="table-light">
                                                            <tr class="small">
                                                                <th style="width: 10%;">Variable</th>
                                                                <th style="width: 22%;">Descripción</th>
                                                                <th style="width: 8%;">Peso</th>
                                                                <th style="width: 12%;">Fecha</th>
                                                                <th style="width: 30%;">Docente</th>
                                                                <th style="width: 8%;"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="(detalle, dIdx) in variable.detalles" :key="dIdx">
                                                                <td><input type="text" class="form-control form-control-sm" v-model="detalle.variable" placeholder="Var" maxlength="4"></td>
                                                                <td><input type="text" class="form-control form-control-sm" v-model="detalle.descripcion" placeholder="Descripción"></td>
                                                                <td><input type="number" class="form-control form-control-sm" v-model.number="detalle.peso" min="0" step="0.01"></td>
                                                                <td><input type="date" class="form-control form-control-sm" v-model="detalle.fecha_programada"></td>
                                                                <td>
                                                                    <select class="form-select form-select-sm" v-model="detalle.docente_id">
                                                                        <option v-for="opt in opcionesDocente" :key="opt.valor" :value="opt.valor">@{{ opt.etiqueta }}</option>
                                                                    </select>
                                                                </td>
                                                                <td><button type="button" class="btn btn-icon btn-sm btn-outline-danger" @click.prevent="destroyDetalle(variable.detalles, dIdx)"><i class="psi-remove"></i></button></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">
                                <button type="button" class="btn btn-primary" @click="guardar">
                                    <i class="psi-check"></i> Guardar
                                </button>
                            </div>
                        </form>
                        <div class="mt-3 pt-3 border-top">
                            <p class="small fw-bold mb-1">Vista previa de la fórmula:</p>
                            <div class="formula-preview-math mb-2" v-html="formulaPreviewMath"></div>
                            <p class="text-muted small mb-0">
                                Suma de pesos:
                                <math xmlns="http://www.w3.org/1998/Math/MathML" class="ml-1"><mrow><mo>∑</mo><mo>=</mo><mn>@{{ sumarPesosTexto }}</mn></mrow></math>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="alert alert-light border text-center py-5">
                    <p class="text-muted mb-0">Seleccione un curso para gestionar fórmulas.</p>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('js')
    @if($curso && isset($opcionesDocente))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    (function() {
        var opcionesDocente = {!! json_encode($opcionesDocente) !!};
        var defaultDocenteId = '';
        if (opcionesDocente.length) {
            var principal = opcionesDocente.find(function(o) { return o.es_principal; });
            defaultDocenteId = principal ? principal.valor : opcionesDocente[0].valor;
        }
        var variablesIniciales = [
            { variable: 'EP', descripcion: 'Examen parcial', peso: 2, fecha_programada: '', detalles: [], visible: false, docente_id: defaultDocenteId },
            { variable: 'EF', descripcion: 'Examen final', peso: 2, fecha_programada: '', detalles: [], visible: false, docente_id: defaultDocenteId },
            { variable: 'PP', descripcion: 'Promedio de prácticas', peso: 1, fecha_programada: '', detalles: [], visible: false, docente_id: defaultDocenteId },
            { variable: 'PT', descripcion: 'Promedio de trabajos', peso: 1, fecha_programada: '', detalles: [], visible: false, docente_id: defaultDocenteId }
        ];
        Vue.createApp({
            data: function() {
                return {
                    opcionesDocente: opcionesDocente,
                    variables: JSON.parse(JSON.stringify(variablesIniciales))
                };
            },
            computed: {
                formulaPreview: function() {
                    return this.getFormulaText(this.variables);
                },
                formulaPreviewMath: function() {
                    var arr = this.variables;
                    if (!arr.length) return '<math xmlns="http://www.w3.org/1998/Math/MathML"><mrow><mo>—</mo></mrow></math>';
                    var parts = [];
                    for (var i = 0; i < arr.length; i++) {
                        var v = arr[i];
                        var p = (v.peso % 1 !== 0) ? parseFloat(v.peso).toFixed(2) : String(v.peso);
                        var vari = (v.variable || '?').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                        parts.push('<mn>' + p + '</mn><mo>&#xD7;</mo><mo>(</mo><mi>' + vari + '</mi><mo>)</mo>');
                    }
                    var mrow = '<mrow>' + parts.join('<mo>+</mo>') + '</mrow>';
                    return '<math xmlns="http://www.w3.org/1998/Math/MathML" class="formula-math">' + mrow + '</math>';
                },
                sumarPesosTexto: function() {
                    return this.sumarPesosVariable(this.variables);
                }
            },
            methods: {
                addCriterio: function() {
                    this.variables.push({
                        variable: '',
                        descripcion: '',
                        peso: 1,
                        fecha_programada: '',
                        detalles: [],
                        visible: false,
                        docente_id: defaultDocenteId
                    });
                },
                destroyVariable: function(idx) {
                    this.variables.splice(idx, 1);
                },
                toggleDetalles: function(variable) {
                    variable.visible = !variable.visible;
                },
                addDetalle: function(variable) {
                    variable.detalles.push({ variable: '', descripcion: '', peso: 1, fecha_programada: '', docente_id: defaultDocenteId });
                },
                addDosSubcriteriosATodas: function() {
                    this.variables.forEach(function(v) {
                        v.visible = true;
                        v.detalles.push({ variable: '', descripcion: '', peso: 1, fecha_programada: '', docente_id: defaultDocenteId });
                        v.detalles.push({ variable: '', descripcion: '', peso: 1, fecha_programada: '', docente_id: defaultDocenteId });
                    });
                },
                destroyDetalle: function(detalles, dIdx) {
                    detalles.splice(dIdx, 1);
                },
                sumarPesosVariable: function(arr) {
                    var sum = 0;
                    for (var i = 0; i < arr.length; i++) sum += parseFloat(arr[i].peso) || 0;
                    return sum.toFixed(2);
                },
                getFormulaText: function(arr) {
                    var parts = [];
                    for (var i = 0; i < arr.length; i++) {
                        var v = arr[i];
                        var p = (v.peso % 1 !== 0) ? parseFloat(v.peso).toFixed(2) : v.peso;
                        parts.push(p + '(' + (v.variable || '?') + ')');
                    }
                    return parts.join(' + ') || '—';
                },
                guardar: function() {
                    var form = document.getElementById('form-formulas');
                    if (form && !form.checkValidity()) {
                        form.reportValidity();
                        return;
                    }
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ title: 'Guardado', text: 'Se guardó correctamente.', icon: 'success' });
                    } else {
                        alert('Se guardó correctamente.');
                    }
                }
            }
        }).mount('#app-formulas');
    })();
    </script>
    @endif
@endsection
