<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Nueva funcionalidad</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">

        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'plataforma_tutoria',
            'url' => '/tutoria',
            'icon' => 'psi-doctor',
            'text' => 'Sistema de tutoría',
            'is_title' => true,
            'class' => '',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'plataforma_tutoria2',
            'url' => '/alumno/102.2502.061/ficha/crear',
            'icon' => 'psi-file',
            'text' => 'Ficha socioeconómica',
            'is_title' => true,
            'class' => '',
        ])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Alumnos</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'alumno_index',
            'url' => route('alumno.index'),
            'icon' => 'pli-search-people',
            'text' => 'Búsqueda',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'user_index',
            'url' => route('ficha.index'),
            'icon' => 'pli-layout-grid',
            'text' => 'Fichas socioeconómicas',
        ])


    </ul>
</div>
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Nuevo (Dir. Escuela)</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        {{-- Matriculados sin pago --}}
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'sinpago_index',
            'url' => route('escuela.matricula.sinpago.index'),
            'icon' => 'pli-coins',
            'text' => 'Matriculados sin pago',
        ])
        {{-- Alumnos en riesgo acdémico --}}
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'riesgoacademico_index',
            'url' => route('report.terceravez'),
            'icon' => 'pli-beta',
            'text' => 'Riesgo académico',
        ])
        {{-- Egresados --}}
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'reportes-escuela-egresados-index',
            'url' => route('reportes.escuela.egresados'),
            'icon' => 'pli-butterfly',
            'text' => 'Estudiantes egresados',
        ])
        {{-- Alumnos en riesgo de deserción --}}
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'reportes-escuela-desercion-index',
            'url' => route('reportes.escuela.riesgo_desercion'),
            'icon' => 'pli-cardiovascular',
            'text' => 'Riesgo de deserción',
        ])
        {{-- Alumnos matriculados --}}
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'escuela_cambio_grupos_index',
            'url' => route('escuela.alumnos.index', user()->escuelas->first()),
            'text' => 'Matriculados',
            'icon' => 'pli-paper',
            'is_title' => true,
        ])
        {{-- Suspendidos --}}
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'escuela_suspendidos_index',
            'url' => route('reportes.escuela.suspendidos', user()->escuelas->first()),
            'text' => 'Estudiantes suspendidos',
            'icon' => 'pli-cannon',
            'is_title' => true,
        ])
        {{-- Separados --}}
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'escuela_separados_index',
            'url' => route('reportes.escuela.separados', user()->escuelas->first()),
            'text' => 'Estudiantes separados',
            'icon' => 'pli-fire-flame-2',
            'is_title' => true,
        ])

        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'estado_alumno.index',
            'url' => route('estado_alumno.index'),
            'text' => 'Consulta del estado de los alumnos',
            'icon' => 'pli-bones',
            'is_title' => false,
        ])

    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Trámites</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">

        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'tramites_escuela_solicitudes',
            'url' => route('tramites.escuelas.solicitudes.index', '25'),
            'icon' => 'pli-notepad',
            'text' => 'Solicitudes',
            'is_title' => true,
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'tramites_escuela_solicitudes',
            'url' => '/tramites/alumnos/102.2502.061/solicitudes/crear',
            'icon' => 'pli-notepad',
            'text' => 'Crear una solicitud (Alumno)',
            'is_title' => true,
        ])


        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'tramites_escuela_retiro_materias',
            'url' => route('tramites.escuelas.retiro_materias.index', '8'),
            'icon' => 'pli-file-delete',
            'text' => 'Retiro de materias',
            'is_title' => true,
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'tramites_escuela_solicitudes',
            'url' => '/tramites/alumnos/232.0805.018/retiro_materias/crear',
            'icon' => 'pli-notepad',
            'text' => 'Solicitar retiro (Alumno)',
            'is_title' => true,
        ])


        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'tramites_escuela_retiro_semestre',
            'url' => route('tramites.escuelas.retiro_semestre.index', '8'),
            'icon' => 'pli-inbox-out',
            'text' => 'Retiro de semestre',
            'is_title' => true,
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'tramites_escuela_solicitudes',
            'url' => '/tramites/alumnos/232.0805.018/retiro_semestre/crear',
            'icon' => 'pli-notepad',
            'text' => 'Solicitar retiro de semestre (Alumno)',
            'is_title' => true,
        ])

        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'tramites_escuela_retiro_semestre',
            'url' => route('tramites.escuelas.academicos.viewAll', user()->escuelas->first()),
            'icon' => 'pli-folder-archive',
            'text' => 'Administración académica',
            'is_title' => true,
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'tramites_escuela_solicitudes',
            'url' => '/tramites/alumnos/221.2504.012/academicos',
            'icon' => 'pli-notepad',
            'text' => 'Solicitar documento (Alumno)',
            'is_title' => true,
        ])


    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Docentes</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'docente_index',
            'url' => route('trabajador.index'),
            'icon' => 'pli-search-people',
            'text' => 'Búsqueda',
        ])
        {{-- Legajos Docentes --}}
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'docente_index',
            'url' => route('docente.index', ['nifty' => 1]),
            'text' => 'Legajos docentes',
            'icon' => 'pli-notepad',
        ])

    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Universidad</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        <li class="nav-item has-sub">
            <a href="#" id="alumno_fichas" class="mininav-toggle nav-link collapsed"><i
                    class="pli-file fs-5 me-2"></i>
                <span class="nav-label ms-1">Escuelas</span>
            </a>
            <ul class="mininav-content nav collapse">
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'plan_index',
                    'url' => route('escuela.plancurricular.index', user()->escuelas->first()),
                    'text' => 'Plan curricular',
                    'is_title' => false,
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'horario_index',
                    'url' => route('escuela.horario.index', user()->escuelas->first()),
                    'text' => 'Horarios',
                    'is_title' => false,
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'cursos_virtuales_index',
                    'url' => route('escuela.virtuales.index', [user()->escuelas->first()]),
                    'text' => 'Solicitud de cursos',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'escuela_alumno_index',
                    'url' => route('escuela.reporte.consolidado.index', [
                        user()->escuelas->first(),
                        'semestre' => '2019-1',
                    ]),
                    'text' => 'Reporte consolidado',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'escuela_cuadro_meritos_index',
                    'url' => route('escuela.cuadro_meritos.index', user()->escuelas->first()),
                    'text' => 'Reporte de cuadro de méritos',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'escuela_equivalencias_index',
                    'url' => route('escuela.equivalencias.index', user()->escuelas->first()),
                    'text' => 'Reportes curriculares',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'escuela_cambio_grupos_index',
                    'url' => route('escuela.alumnos.index', user()->escuelas->first()),
                    'text' => 'Matriculados',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'escuela_encuestas_index',
                    'url' => route('escuela.encuesta.index', user()->escuelas->first()),
                    'text' => 'Encuestas por alumno',
                ])
            </ul>
        </li>
        <li class="nav-item has-sub">
            <a href="#" id="alumno_fichas" class="mininav-toggle nav-link collapsed"><i
                    class="pli-file fs-5 me-2"></i>
                <span class="nav-label ms-1">Facultades</span>
            </a>
            <ul class="mininav-content nav collapse">
                {{-- Facultades --}}
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'facultad_index',
                    'url' => route('facultad.index'),
                    'text' => 'Índice',
                ])
            </ul>
        </li>
        <li class="nav-item has-sub">
            <a href="#" id="alumno_fichas" class="mininav-toggle nav-link collapsed"><i
                    class="pli-file fs-5 me-2"></i>
                <span class="nav-label ms-1">Departamentos</span>
            </a>
            <ul class="mininav-content nav collapse">
                {{-- Carga --}}
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'departamento_carga_index',
                    'url' => route('departamento.carga.index', user()->departamentos->first()),
                    'text' => 'Carga y horarios docentes',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'departamento_procesos_cumplimiento_index',
                    'url' => route('departamento.cumplimiento.index', user()->departamentos->first()),
                    'text' => 'Cumplimiento SGA',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'departamento_cursos_index',
                    'url' => route('departamento.reportes.cursos', [user()->departamentos->first()]),
                    'text' => 'Matriculados por curso',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'departamento_procesos_carga_academica_index',
                    'url' => route('departamento.procesos.carga_academica', user()->departamentos()->first()),
                    'text' => 'Distribución de carga académica',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'departamento_procesos_cumplimiento_index2',
                    'url' => route('departamento.cumplimiento.indexNotas', user()->departamentos()->first()),
                    'text' => 'Ingreso de notas a tiempo',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'departamento_procesos_cumplimiento_index2',
                    'url' => route('departamento.cumplimiento.indexNotasTodo', user()->departamentos()->first()),
                    'text' => 'Ingreso de notas a tiempo (General)',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'departamento_actas_index',
                    'url' => route('departamento.actas.index', [user()->departamentos()->first()]),
                    'text' => 'Constancia de validación de actas',
                ])
            </ul>
        </li>
    </ul>
</div>
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Supervisiones</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'departamento_s04_index',
            'url' => route('supervision.departamento.s04.index', user()->departamentos->first()),
            'icon' => 'pli-ruler',
            'text' => 'Supervisión S04',
        ])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Otros</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'encuesta_academica_index',
            'url' => route('encuesta_academica.index', ['departamento' => user()->departamentos->first()->id]),
            'icon' => 'pli-calendar',
            'text' => 'Resultados encuestas',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'api_index',
            'url' => '/indicadores/api',
            'icon' => 'pli-link',
            'text' => 'API Indicadores',
        ])
    </ul>
</div>
