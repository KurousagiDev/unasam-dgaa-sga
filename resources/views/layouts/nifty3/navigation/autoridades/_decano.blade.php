<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Mi cuenta</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'inicio',
            'url' => route('user.show', user()),
            'icon' => 'pli-home',
            'text' => 'Inicio',
        ])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Escuelas Profesionales</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'materias_solicitadas',
            'url' => route('app.facultad.materias.materias_escuela', [
                user()->facultades->first(),
                'semestre' => config('settings.semestre'),
            ]),
            'icon' => 'pli-file',
            'text' => 'Materias solicitadas',
        ])

        <li class="nav-item has-sub">
            <a href="#" class="mininav-toggle nav-link collapsed">
                <i class="pli-calendar fs-5 me-2"></i>
                <span class="nav-label ms-1">Horarios</span>
            </a>
            <ul class="mininav-content nav collapse">
                {{-- Distribución de horarios --}}
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'distribucion_horas',
                    'url' => route('app.facultad.horarios.distribucion', [
                        user()->facultades->first(),
                        'semestre' => config('settings.semestre'),
                    ]),
                    'text' => 'Distribución de horas',
                ])
                {{-- Cruces de horario --}}
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'cruces_horario',
                    'url' => route('app.escuela.horario.cruces.show', [
                        user()->escuelas->first(),
                        'semestre' => config('settings.semestre'),
                    ]),
                    'text' => 'Cruces de horario',
                ])
                {{-- Modificaciones de horario --}}
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'modificaciones_horario',
                    'url' => route('app.facultad.horarios.modificaciones', [
                        user()->facultades->first(),
                        'semestre' => config('settings.semestre'),
                    ]),
                    'text' => 'Modificaciones de horario',
                ])
            </ul>
        </li>

        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'matricula_index',
            'url' => route('app.facultad.matriculas.index', [
                user()->facultades->first(),
                'semestre' => config('settings.semestre'),
            ]),
            'icon' => 'pli-check',
            'text' => 'Matrícula',
        ])

        <li class="nav-item has-sub">
            <a href="#" class="mininav-toggle nav-link collapsed">
                <i class="pli-check fs-5 me-2"></i>
                <span class="nav-label ms-1">Sílabos</span>
            </a>
            <ul class="mininav-content nav collapse">
                {{-- Ingreso de sílabos --}}
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'ingresoobj',
                    'url' => route('app.facultad.silabos_escuela.objetivos', [
                        user()->facultades->first(),
                        'semestre' => config('settings.semestre'),
                    ]),
                    'text' => 'Sílabos por objetivos',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'silabosE',
                    'url' => route('app.facultad.silabos_escuela.competencias', [
                        user()->facultades->first(),
                        'semestre' => config('settings.semestre'),
                    ]),
                    'text' => 'Sílabos por competencias',
                ])
            </ul>
        </li>

        {{-- Ingreso de sílabos
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'alumno_index',
            'url' => route('alumno.index'),
            'icon' => 'pli-id-2',
            'text' => 'Estudiantes',
        ])
        --}}
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'plan_index',
            'url' => route('app.facultad.plan.index', [user()->facultades->first()]),
            'icon' => 'pli-file',
            'text' => 'Ver planes de estudios',
        ])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Departamentos Académicos</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'materias_aperturadas',
            'url' => route('app.facultad.materias.materias_departamento', [
                'semestre' => config('settings.semestre'),
                user()->facultades->first(),
            ]),
            'icon' => 'pli-file',
            'text' => 'Materias aperturadas',
        ])

        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'resolucion_index',
            'url' => route('departamento.carga.index', [user()->departamentos()->first()]),
            'icon' => 'pli-address-book-2',
            'text' => 'Carga académica',
        ])

        <li class="nav-item has-sub">
            <a href="#" class="mininav-toggle nav-link collapsed">
                <i class="pli-file fs-5 me-2"></i>
                <span class="nav-label ms-1">Sílabos</span>
            </a>
            <ul class="mininav-content nav collapse">
                {{-- Ingreso de sílabos --}}
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'ingreso_silabos',
                    'url' => route('app.facultad.silabos_departamento.objetivos', [
                        user()->facultades->first(),
                        'semestre' => config('settings.semestre'),
                    ]),
                    'text' => 'Sílabos por objetivos',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'silaboscom',
                    'url' => route('app.facultad.silabos_departamento.competencias', [
                        user()->facultades->first(),
                        'semestre' => config('settings.semestre'),
                    ]),
                    'text' => 'Sílabos por competencias',
                ])
            </ul>
        </li>

        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'recursos_index',
            'url' => route('app.facultad.recursos.index', [
                user()->facultades->first(),
                'semestre' => config('settings.semestre'),
            ]),
            'icon' => 'pli-list-view',
            'text' => 'Cumplimiento de ingreso de recursos al SGA',
        ])
        {{--
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'asistencia_show',
            'url' => route('departamento.asistencia.show', [user()->departamentos->first(), 'semestre' => config('settings.semestre')]),
            'icon' => 'pli-check',
            'text' => 'Uso del sistema de registro de asistencia',
        ])

        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'sva_show',
            'url' => route('departamento.sva.show', [user()->departamentos->first(), 'semestre' => config('settings.semestre')]),
            'icon' => 'pli-university',
            'text' => 'Uso del campus digital de aprendizaje',
        ]) --}}
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Secretario de consejo de facultad</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'resolucion_index',
            'url' => route('resolucion.index'),
            'icon' => 'pli-file',
            'text' => 'Resoluciones ingresadas',
        ])
    </ul>
</div>

<ul id="mainnav-menu" class="mainnav__menu nav flex-column">
    <li class="nav-item has-sub">
        <a href="#" class="mininav-toggle nav-link collapsed"><i class="pli-spell-check-abc fs-5 me-2"></i>
            <span class="nav-label ms-1">Supervisiones</span>
        </a>
        <ul class="mininav-content nav collapse">

            {{-- Formato S04 --}}
            @include('layouts.nifty3.navigation._sidebar_item', [
                'id' => 'departamento_s04_index',
                'url' => route('supervision.departamento.s04.index', user()->departamentos()->first()),
                'text' => 'Resumen S04',
            ])
            @include('layouts.nifty3.navigation._sidebar_item', [
                'id' => 'departamento_s04_create',
                'url' => route('supervision.departamento.s04.create', user()->departamentos()->first()),
                'text' => 'Supervisión S04',
            ])
    </li>
</ul>
