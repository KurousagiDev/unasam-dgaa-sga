<li class="list-header">Nueva funcionalidad</li>
@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_tutoria', 'url' => '/tutoria', 'icon' => 'psi-doctor', 'text' => 'Sistema de tutoría', 'is_title' => true, 'class'=> ''])
@include('layout.sidebar._sidebar_item', ['id' => 'plataforma_tutoria2', 'url' => '/alumno/102.2502.061/ficha/crear', 'icon' => 'psi-file', 'text' => 'Ficha socioeconómica', 'is_title' => true, 'class'=> ''])

<li class="list-header">Alumnos</li>
@include('layout.sidebar._sidebar_item', [
    'id' => 'alumno_index',
    'url' => route('alumno.index'),
    'icon' => 'ti-search',
    'text' => 'Búsqueda',
    'is_title' => true,
])
@include('layout.sidebar._sidebar_item', [
    'id' => 'user_index',
    'url' => route('ficha.index'),
    'icon' => 'pli-layout-grid',
    'text' => 'Fichas socioeconómicas',
    'is_title' => true,
])
<li class="list-header">Nuevos (Dir. Escuela)</li>
{{-- Matriculados sin pago --}}
@include('layout.sidebar._sidebar_item', [
    'id' => 'sinpago_index',
    'url' => route('escuela.matricula.sinpago.index'),
    'icon' => 'pli-coins',
    'text' => 'Matriculados sin pago',
    'is_title' => true,
])
{{-- Alumnos en riesgo acdémico --}}
@include('layout.sidebar._sidebar_item', [
    'id' => 'riesgoacademico_index',
    'url' => route('report.terceravez'),
    'icon' => 'pli-beta',
    'text' => 'Riesgo académico',
    'is_title' => true,
])
{{-- Egresados --}}
@include('layout.sidebar._sidebar_item', [
    'id' => 'reportes-escuela-egresados-index',
    'url' => route('reportes.escuela.egresados'),
    'icon' => 'pli-butterfly',
    'text' => 'Estudiantes egresados',
    'is_title' => true,
])
{{-- Alumnos en riesgo de deserción --}}
@include('layout.sidebar._sidebar_item', [
    'id' => 'reportes-escuela-desercion-index',
    'url' => route('reportes.escuela.riesgo_desercion'),
    'icon' => 'pli-cardiovascular',
    'text' => 'Riesgo de deserción',
    'is_title' => true,
])
{{-- Alumnos matriculados --}}
@include('layout.sidebar._sidebar_item', [
    'id' => 'escuela_cambio_grupos_index',
    'url' => route('escuela.alumnos.index', user()->escuelas->first()),
    'text' => 'Matriculados',
    'icon' => 'pli-paper',
    'is_title' => true,
])
{{-- Suspendidos --}}
@include('layout.sidebar._sidebar_item', [
    'id' => 'escuela_suspendidos_index',
    'url' => route('reportes.escuela.suspendidos', user()->escuelas->first()),
    'text' => 'Estudiantes suspendidos',
    'icon' => 'pli-cannon',
    'is_title' => true,
])
{{-- Separados --}}
@include('layout.sidebar._sidebar_item', [
    'id' => 'escuela_separados_index',
    'url' => route('reportes.escuela.separados', user()->escuelas->first()),
    'text' => 'Estudiantes separados',
    'icon' => 'pli-fire-flame-2',
    'is_title' => true,
])

@include('layout.sidebar._sidebar_item', [
    'id' => 'estado_alumno.index',
    'url' => route('estado_alumno.index'),
    'text' => 'Suspensiones y retiros',
    'icon' => 'pli-bones',
    'is_title' => false,
])


<li class="list-divider"></li>
<li class="list-header">Trámites</li>
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_escuela_solicitudes', 'url' => route('tramites.escuelas.solicitudes.index', user()->escuelas->first()), 'icon' => 'pli-notepad','text' =>
'Solicitudes', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_escuela_retiro_materias', 'url' => route('tramites.escuelas.retiro_materias.index', user()->escuelas->first()), 'icon' => 'pli-file-delete','text' =>
'Retiro de materias', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_escuela_retiro_semestre', 'url' => route('tramites.escuelas.retiro_semestre.index', user()->escuelas->first()), 'icon' => 'pli-inbox-out','text' =>
'Retiro de semestre', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_escuela_retiro_semestre', 'url' => route('tramites.escuelas.academicos.viewAll', user()->escuelas->first()), 'icon' => 'pli-folder-archive','text' =>
'Administración académica', 'is_title' => true])
<li class="list-divider"></li>
<li class="list-header">Docentes</li>
@include('layout.sidebar._sidebar_item', [
    'id' => 'docente_index',
    'url' => route('trabajador.index'),
    'icon' => 'pli-search-people',
    'text' => 'Búsqueda',
    'is_title' => true,
])
{{-- Legajos Docentes --}}
@include('layout.sidebar._sidebar_item', [
    'id' => 'docente_index',
    'url' => route('docente.index', ['nifty' => 1]),
    'text' => 'Legajos docentes',
    'icon' => 'pli-notepad',
    'is_title' => true,
])

<li class="list-divider"></li>
<li class="list-header">Universidad</li>
<li>
    <a href="#">
        <i class="fa fa-book"></i>
        <span class="menu-title">Escuelas</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        @include('layout.sidebar._sidebar_item', [
            'id' => 'plan_index',
            'url' => route('escuela.plancurricular.index', user()->escuelas->first()),
            'text' => 'Plan curricular',
            'is_title' => false,
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'horario_index',
            'url' => route('escuela.horario.index', user()->escuelas->first()),
            'text' => 'Horarios',
            'is_title' => false,
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'cursos_virtuales_index',
            'url' => route('escuela.virtuales.index', [user()->escuelas->first()]),
            'text' => 'Solicitud de cursos',
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'escuela_alumno_index',
            'url' => route('escuela.reporte.consolidado.index', [
                user()->escuelas->first(),
                'semestre' => '2019-1',
            ]),
            'text' => 'Reporte consolidado',
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'escuela_cuadro_meritos_index',
            'url' => route('escuela.cuadro_meritos.index', user()->escuelas->first()),
            'text' => 'Reporte de cuadro de méritos',
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'escuela_equivalencias_index',
            'url' => route('escuela.equivalencias.index', user()->escuelas->first()),
            'text' => 'Reportes curriculares',
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'escuela_cambio_grupos_index',
            'url' => route('escuela.alumnos.index', user()->escuelas->first()),
            'text' => 'Matriculados',
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'escuela_encuestas_index',
            'url' => route('escuela.encuesta.index', user()->escuelas->first()),
            'text' => 'Encuestas por alumno',
        ])
    </ul>
</li>

<li>
    <a href="#">
        <i class="ti-bookmark-alt"></i>
        <span class="menu-title">Facultades</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{-- Facultades --}}
        @include('layout.sidebar._sidebar_item', [
            'id' => 'facultad_index',
            'url' => route('facultad.index'),
            'text' => 'Índice',
        ])
    </ul>
</li>
<li>
    <a href="#">
        <i class="fa fa-building-o"></i>
        <span class="menu-title">Departamentos</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{-- Carga --}}
        @include('layout.sidebar._sidebar_item', [
            'id' => 'departamento_carga_index',
            'url' => route('departamento.carga.index', user()->departamentos->first()),
            'text' => 'Carga y horarios docentes',
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'departamento_procesos_cumplimiento_index',
            'url' => route('departamento.cumplimiento.index', user()->departamentos->first()),
            'text' => 'Cumplimiento SGA',
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'departamento_cursos_index',
            'url' => route('departamento.reportes.cursos', [user()->departamentos->first()]),
            'text' => 'Matriculados por curso',
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'departamento_procesos_carga_academica_index',
            'url' => route('departamento.procesos.carga_academica', user()->departamentos()->first()),
            'text' => 'Distribución de carga académica',
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'departamento_procesos_cumplimiento_index2',
            'url' => route('departamento.cumplimiento.indexNotas', user()->departamentos()->first()),
            'text' => 'Ingreso de notas a tiempo',
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'departamento_procesos_cumplimiento_index2',
            'url' => route('departamento.cumplimiento.indexNotasTodo', user()->departamentos()->first()),
            'text' => 'Ingreso de notas a tiempo (General)',
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'departamento_actas_index',
            'url' => route('departamento.actas.index', [user()->departamentos()->first()]),
            'text' => 'Constancia de validación de actas',
        ])
    </ul>
</li>

<li class="list-divider"></li>
<li class="list-header">Supervisiones</li>
@include('layout.sidebar._sidebar_item', [
    'id' => 'departamento_s04_index',
    'url' => route('supervision.departamento.s04.index', user()->departamentos->first()),
    'icon' => 'pli-ruler',
    'text' => 'Supervisión S04',
    'is_title' => true,
])


<li class="list-divider"></li>
<li class="list-header">Otros</li>
@include('layout.sidebar._sidebar_item', [
    'id' => 'encuesta_academica_index',
    'url' => route('encuesta_academica.index', ['departamento' => user()->departamentos()->first()->id]),
    'icon' => 'ti-calendar',
    'text' => 'Resultados encuestas',
    'is_title' => true,
])
@include('layout.sidebar._sidebar_item', [
    'id' => 'api_index',
    'url' => '/indicadores/api',
    'icon' => 'ti-link',
    'text' => 'API Indicadores',
    'is_title' => true,
])
