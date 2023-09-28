
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Mi cuenta</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'departamento_show',
            'url' => route('departamento.show', user()->departamentos->first()),
            'icon' => 'pli-home',
            'text' => 'Inicio',
        ])
        </ul>
</div>


<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Docentes</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'trabajador_index', 'url' => route('trabajador.index'), 'icon' => 'pli-file-search', 'text' => 'Búsqueda'])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'trabajador_create',
            'url' => route('trabajador.create'),
            'icon' => 'pli-add',
            'text' => 'Agregar docente'
        ])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Procesos</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        {{-- Distribución de carga académica --}}
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'departamento_procesos_carga_academica_index',
            'url' => route(
                'departamento.procesos.carga_academica',
                user()->departamentos()->first()),
            'icon' => 'pli-ruler',
            'text' => 'Distribución de carga académica',
        ])
        {{-- Supervisión de cumplimiento de ingreso de recursos al SGA --}}
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'departamento_procesos_cumplimiento_index',
            'url' => route(
                'departamento.cumplimiento.index',
                user()->departamentos()->first()),
            'icon' => 'pli-check',
            'text' => 'Cumplimiento SGA',
        ])
        {{-- Validación de fórmulas --}}
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'departamento_formula_index',
            'url' => route('departamento.formula.index', user()->departamentos->first()),
            'icon' => 'pli-pencil',
            'text' => 'Validación de fórmulas',
        ])
        {{-- Revisión de sumillas --}}
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'plan_estudios_plan_index',
            'url' => route(
                'plan_estudios.departamento.cursos.index',
                user()->departamentos()->first()),
            'icon' => 'pli-book',
            'text' => 'Revisión de sumillas'
        ]) </ul>
</div>


<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Integración</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'integracion_index',
            'url' => route('integracion.index.departamento'),
            'icon' => 'pli-pie-chart',
            'text' => 'Sistemas integrados',
        ])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Reportes</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [ 'id' => 'cursos_adaptacion_no_presencial_index', 'url' => route('departamento.analisis_no_presencial', [user()->departamentos->first()]), 'icon' => 'pli-file', 'text' => '2. Alcances de la adaptación' ])
        @include('layouts.nifty3.navigation._sidebar_item', [ 'id' => 'departamento_actas_index', 'url' => route( 'departamento.actas.index', user()->departamentos()->first()), 'icon' => 'pli-check', 'text' => 'Constancia de validación de actas', ])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'docente_index', 'url' => route('docente.index'), 'icon' => 'pli-user', 'text' => 'Legajos docentes'])
        @include('layouts.nifty3.navigation._sidebar_item', [ 'id' => 'docente_index', 'target' => '_blank', 'url' => route('silabo.export.index', config('settings')->semestre), 'icon' => 'pli-file', 'text' => 'Sílabos docentes' ])
        @include('layouts.nifty3.navigation._sidebar_item', [ 'id' => 'trabajador_index', 'url' => route( 'departamento.carga.index', user()->departamentos()->first()), 'icon' => 'pli-table', 'text' => 'Carga y horarios docentes' ])
        @include('layouts.nifty3.navigation._sidebar_item', [ 'id' => 'trabajador_index', 'url' => route( 'departamento.horario.index', user()->departamentos()->first()), 'icon' => 'pli-calendar', 'text' => 'Reportes de horarios', ])
    </ul>
</div>




<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Otros</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [ 'id' => 'encuesta_academica_index', 'url' => route('encuesta_academica.index', [ 'departamento' => user()->departamentos()->first()->id, ]), 'icon' => 'pli-calendar', 'text' => 'Resultados encuestas' ])
        @if (user()->escuelas()->count() > 0)
            @include('layouts.nifty3.navigation._sidebar_item', [ 'id' => 'plan_index', 'url' => route( 'escuela.plancurricular.index', user()->escuelas()->first()->escuela_id), 'icon' => 'pli-file', 'text' => 'Planes curriculares' ])
        @endif
    </ul>
</div>



