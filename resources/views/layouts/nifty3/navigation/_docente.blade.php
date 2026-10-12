<div class="mainnav__categoriy pt-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Mi cuenta</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'trabajador_edit',
            'url' => route('trabajador.edit', user()),
            'icon' => 'pli-lock',
            'text' => 'Cambiar mi contraseña',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'trabajador_ficha_salud',
            'url' => route('trabajador.ficha_salud.create', user()->Trabajador),
            'icon' => 'pli-first-aid',
            'text' => 'Ficha de Salud',
        ])
    </ul>
</div>
<div class="mainnav__categoriy pt-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Seguridad</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => '2fa_registrar',
            'url' => route('2fa.register-device'),
            'icon' => 'pli-shield',
            'text' => 'Autenticación 2FA',
        ])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Docente</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'trabajador_horario',
            'url' => route('trabajador.horario.show', [user(), config('settings')->semestre]),
            'icon' => 'pli-calendar',
            'text' => 'Horarios',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'trabajador_carga',
            'url' => route('trabajador.carga.show', [user(), config('settings')->semestre]),
            'icon' => 'pli-book',
            'text' => 'Carga académica',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'trabajador_alumnos',
            'url' => route('trabajador.alumnos.index', [user()]),
            'icon' => 'pli-students',
            'text' => 'Lista de alumnos',
        ])
    </ul>
</div>

@if (config('settings')->permitir_llenado_docente)
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Legajos</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'ficha_create',
            'url' => route('trabajador.docente.create', user()),
            'icon' => 'pli-add',
            'text' => 'Registrar nueva',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'ficha_index',
            'url' => route('trabajador.docente.index', user()),
            'icon' => 'pli-notepad',
            'text' => 'Ver fichas',
        ])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Académico</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'silabo_index',
            'url' => route('trabajador.silabo.index', user()->getId()),
            'icon' => 'pli-book',
            'text' => 'Subir sílabos',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'formula_index',
            'url' => route('trabajador.formula.create', user()->getId()),
            'icon' => 'pli-formula',
            'text' => 'Registrar fórmulas',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'nota_index',
            'url' => route('trabajador.nota.index', user()->getId()),
            'icon' => 'pli-pen-2',
            'text' => 'Ingresar notas',
        ])
        {{--
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'plan_estudios_revision',
            'url' => route('plan_estudios.departamento.cursos.index', user()->DepartamentoAcademico),
            'icon' => 'pli-book-pen',
            'text' => 'Revisión de sumillas',
        ])
        NO EXISTE?
        --}}
    </ul>
</div>
@endif

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Asistencia</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'docente_asistencia',
            'url' => route('asistencia.trabajador.show', user()->Trabajador),
            'icon' => 'pli-check-2',
            'text' => 'Registro de asistencia',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'docente_asistencia_reportes',
            'url' => route('asistencia.trabajador.reporte.index', [user()->Trabajador, config('settings')->semestre]),
            'icon' => 'pli-pie-chart-3',
            'text' => 'Reportes de asistencia',
        ])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Evaluaciones</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        <li class="nav-item has-sub">
            <a href="#" id="evaluaciones_menu" class="mininav-toggle nav-link collapsed">
                <i class="pli-spell-check fs-5 me-2"></i>
                <span class="nav-label ms-1">Evaluaciones</span>
            </a>
            <ul class="mininav-content nav collapse">
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'evaluaciones_lista',
                    'url' => route('evaluaciones.evaluacion.index'),
                    'text' => 'Lista de evaluaciones',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'evaluaciones_progresos',
                    'url' => route('evaluaciones.progreso.index'),
                    'text' => 'Mis evaluaciones tomadas',
                ])
            </ul>
        </li>
    </ul>
</div>
