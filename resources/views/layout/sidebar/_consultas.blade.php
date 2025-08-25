<li class="list-header">Alumnos</li>
@include('layout.sidebar._sidebar_item', [
    'id' => 'alumno_index',
    'url' => route('alumno.index'),
    'icon' => 'ti-search',
    'text' => 'Búsqueda',
    'is_title' => true,
])
<li>
    <a href="#">
        <i class="fa fa-file-pdf-o"></i>
        <span class="menu-title">Reportes</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{-- Matriculados sin pago --}}
        @include('layout.sidebar._sidebar_item', [
            'id' => 'sinpago_index',
            'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()),
            'text' => 'Matriculados sin pago',
            'is_title' => false,
        ])
        {{-- Alumnos en riesgo acdémico --}}
        @include('layout.sidebar._sidebar_item', [
            'id' => 'riesgoacademico_index',
            'url' => route('report.terceravez'),
            'text' => 'Riesgo académico',
            'is_title' => false,
        ])
        {{-- Tercera vez mismo docente --}}
        @include('layout.sidebar._sidebar_item', [
            'id' => 'docente_index',
            'url' => route('report.terceravez_mismodocente'),
            'text' => 'Tercera vez con el mismo docente',
            'is_title' => false,
        ])
    </ul>
</li>
@include('layout.sidebar._sidebar_item', [
    'id' => 'escuela_alumno_index',
    'url' => route('escuela.alumnos.index', user()->escuelas->first()),
    'icon' => 'ti-id-badge',
    'text' => 'Reporte de matriculados',
    'is_title' => true,
])

<li class="list-divider"></li>
<li class="list-header">Docentes</li>
@include('layout.sidebar._sidebar_item', [
    'id' => 'alumno_index',
    'url' => route('trabajador.index'),
    'icon' => 'fa fa-search',
    'text' => 'Búsqueda',
    'is_title' => true,
])
<li>
    <a href="#">
        <i class="ti-file"></i>
        <span class="menu-title">Reportes</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{-- Legajos Docentes --}}
        @include('layout.sidebar._sidebar_item', [
            'id' => 'docente_index',
            'url' => route('docente.index'),
            'text' => 'Legajos docentes',
            'is_title' => false,
        ])
        {{-- Alternativas docentes --}}
        @include('layout.sidebar._sidebar_item', [
            'id' => 'docente_index',
            'url' => route('escuela.report.alternativas_mismodocente', user()->escuelas->first()),
            'text' => 'Alternativas docentes',
            'is_title' => false,
        ])
    </ul>
</li>

<li class="list-divider"></li>
<li class="list-header">Universidad</li>
<li>
    <a href="#">
        <i class="fa fa-book"></i>
        <span class="menu-title">Escuelas</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{-- Escuelas --}}
        @include('layout.sidebar._sidebar_item', [
            'id' => 'escuela_index',
            'url' => route('user.escuela.index', user()),
            'text' => 'Índice',
            'is_title' => false,
        ])
        {{-- Plan Curricular --}}
        @include('layout.sidebar._sidebar_item', [
            'id' => 'plan_index',
            'url' => route('escuela.plancurricular.index', user()->escuelas->first()),
            'text' => 'Plan curricular',
            'is_title' => false,
        ])
        {{-- Horarios --}}
        @include('layout.sidebar._sidebar_item', [
            'id' => 'horario_index',
            'url' => route('escuela.horario.index', user()->escuelas->first()),
            'text' => 'Horarios',
            'is_title' => false,
        ])

        @if(user()->id == 54)
            {{-- ESTP --}}
            @include('layout.sidebar._sidebar_item', [
                'id' => 'estp_egresados',
                'url' => '/estp/egresados',
                'text' => 'Egresados',
                'is_title' => false,
            ])
            @include('layout.sidebar._sidebar_item', [
                'id' => 'estp_docentes',
                'url' => '/estp/docentes',
                'text' => 'Docentes',
                'is_title' => false,
            ])
            @include('layout.sidebar._sidebar_item', [
                'id' => 'estp_alumnos',
                'url' => '/estp/alumnos',
                'text' => 'Alumnos matriculados',
                'is_title' => false,
            ])
        @endif
    </ul>
</li>

<li class="list-divider"></li>
<li class="list-header">Fichas socioeconómicas</li>

<li id="ficha_index">
    <a href="{{ route('ficha.index') }}">
        <i class="fa fa-search"></i>
        <span class="menu-title">
            <strong>Ver fichas registradas</strong>
        </span>
    </a>
</li>

@if (user()->id === 97)
    <li class="list-divider"></li>
    <li class="list-header">Procesos</li>
    @include('layout.sidebar._sidebar_item', [
        'id' => 'evaluacion_recursos_digita2les_index',
        'url' => '/certificaciones/alumnos',
        'icon' => 'pli-check',
        'text' => 'Emisión de certificados',
        'is_title' => true,
    ])
    @include('layout.sidebar._sidebar_item', [
        'id' => 'evaluacion_recursos_digitales_index',
        'url' => route('escuela.evaluacion_recursos_digitales.index', [user()->escuelas->first()]),
        'icon' => 'pli-check-2',
        'text' => 'Evaluación de recursos digitales',
        'is_title' => true,
    ])
    @include('layout.sidebar._sidebar_item', [
        'id' => 'escuela_alumno_index',
        'url' => route('escuela.alumnos.index', user()->escuelas->first()),
        'icon' => 'ti-id-badge',
        'text' => 'Reporte de matriculados',
        'is_title' => true,
    ])

    <li class="list-divider"></li>
    <li class="list-header">Campus Digital</li>
    @include('layout.sidebar._sidebar_item', [
        'id' => 'departamento_sva_show',
        'url' => route('escuela.sva.seleccion', [user()->escuelas()->first(), config('settings.semestre')]),
        'icon' => 'ti-notepad',
        'text' => 'Uso del campus digital',
        'is_title' => true,
        'new' => true,
    ])
@endif

@if (user()->es_supervisor)
    <li class="list-divider"></li>
    <li class="list-header">Procesos</li>
    {{-- Supervisión de cumplimiento de ingreso de recursos al SGA --}}
    @include('layout.sidebar._sidebar_item', [
        'id' => 'departamento_procesos_cumplimiento_index',
        'url' => route('departamento.cumplimiento.index', user()->departamentos()->first()),
        'icon' => 'ti-check-box',
        'text' => 'Cumplimiento SGA',
        'is_title' => true,
    ])
    @include('layout.sidebar._sidebar_item', [
        'id' => 'departamento_procesos_cumplimiento_index2',
        'url' => route('departamento.cumplimiento.indexNotas', user()->departamentos()->first()),
        'icon' => 'ti-check-box',
        'text' => 'Ingreso de notas a tiempo',
        'is_title' => true,
    ])
@endif


<li class="list-divider"></li>
<li class="list-header">Supervisiones</li>
@if (user()->es_supervisor)
    @include('layout.sidebar._sidebar_item', [
        'id' => 'departamento_s04_index',
        'url' => route('supervision.departamento.s04.index', user()->departamentos->first()),
        'text' => 'Resumen S04',
        'is_title' => true,
    ])
    @include('layout.sidebar._sidebar_item', [
        'id' => 'departamento_s04_create',
        'url' => route('supervision.departamento.s04.create', user()->departamentos->first()),
        'text' => 'Supervisión S04',
        'is_title' => true,
    ])
    @include('layout.sidebar._sidebar_item', [
        'id' => 'departamento_s05_index',
        'url' => route('supervision.escuela.s05.index', user()->escuelas->first()),
        'text' => 'Resumen S05',
        'is_title' => true,
    ])
    @include('layout.sidebar._sidebar_item', [
        'id' => 'departamento_s05_create',
        'url' => route('supervision.escuela.s05.create', user()->escuelas->first()),
        'text' => 'Supervisión S05',
        'is_title' => true,
    ])
@else
    @include('layout.sidebar._sidebar_item', [
        'id' => 'supervision_asistencia_index',
        'url' => route('supervision.asistencia.index'),
        'text' => 'Supervisión docente',
        'is_title' => true,
        'icon' => 'pli-folder-with-document',
    ])
    @include('layout.sidebar._sidebar_item', [
        'id' => 'departamento_s04_index',
        'url' => route('supervision.departamento.s04.create', user()->departamentos()->first()),
        'icon' => 'ti-ruler-pencil',
        'text' => 'Supervisión S04',
        'is_title' => true,
    ])
@endif


<li class="list-divider"></li>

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
            'is_title' => false,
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
        @include('layout.sidebar._sidebar_item', ['id' => 'actividad_semestral_index', 'url' => route('actividad_semestral.index'), 'text' => 'Actividad semestral'])

        @include('layout.sidebar._sidebar_item', [
            'id' => 'departamento_carga_index',
            'url' => route('departamento.carga.index', user()->departamentos()->first()),
            'text' => 'Carga y horarios docentes',
            'is_title' => true,
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'departamento_carga_index',
            'url' => '/actas/create',
            'text' => 'Preactas',
            'is_title' => true,
        ])
        @include('layout.sidebar._sidebar_item', [
            'id' => 'departamento_procesos_cumplimiento_index',
            'url' => route('departamento.cumplimiento.index', user()->departamentos()->first()),
            'text' => 'Cumplimiento SGA',
            'is_title' => true,
        ])
    </ul>
</li>
<li>
    <a href="#">
        <i class="ti-bookmark-alt"></i>
        <span class="menu-title">Ver planes</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{-- planes de estudios actualizados --}}
        @include('layout.sidebar._sidebar_item', [
            'id' => 'plan_calidad',
            'url' => route('plan_calidad'),
            'text' => 'planes de estudio',
            'is_title' => false,
        ])
    </ul>
</li>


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
