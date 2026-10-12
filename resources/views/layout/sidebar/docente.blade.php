@if (config('settings')->permitir_llenado_docente)
    <li>
        <a href="#">
            <i class="fa fa-bar-chart"></i>
            <span class="menu-title">Legajos</span>
            <i class="arrow"></i>
        </a>

        <ul class="collapse">
            <li id="ficha_create">
                <a href="{{route('trabajador.docente.create', user())}}">
                    <i class="fa fa-plus"></i>
                    <span class="menu-title">
              Registrar nueva
        </span>
                </a>
            </li>
            <li id="ficha_create">
                <a href="{{route('trabajador.docente.index', user())}}">
                    <i class="fa fa-search"></i>
                    <span class="menu-title">
              Ver fichas
        </span>
                </a>
            </li>

        </ul>
    </li>

    <li id="ficha_index">
        <a href="{{route('trabajador.silabo.index', user()->getId())}}">
            <i class="fa fa-book"></i>
            <span class="menu-title">
              Subir sílabos
           </span>
        </a>
    </li>
    <li id="formula_index">
        <a href="{{route('trabajador.formula.create', user()->getId())}}">
            <i class="fa fa-subscript"></i>
            <span class="menu-title">
              Registrar fórmulas
           </span>
        </a>
    </li>
    <li id="nota_index">
        <a href="{{route('trabajador.nota.index', user()->getId())}}">
            <i class="fa fa-sort-numeric-desc"></i>
            <span class="menu-title">
              Ingresar notas
           </span>
        </a>
    </li>
    {{--
    @if(user()->Condicion=='01'  || user()->contratado_ro == 1)
        <li id="nota_index">
            <a href="{{route('trabajador.precarga.show', [user(), '2017-1'])}}">
                <i class="fa fa-table"></i>
           <span class="menu-title">
              <strong>Precarga 2017-I</strong>
           </span>
            </a>
        </li>
    @endif
    --}}
@endif
{{--
@include('layout.sidebar._sidebar_item', ['id' => 'plan_estudios_departamento_cursos_index', 'url' => route('trabajador.ficha_salud.create', user()->Trabajador), 'icon' => 'pli-stethoscope','text' => 'Ficha de Salud', 'is_title' => true, 'new' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'plan_estudios_departamento_cursos_index', 'url' => route('plan_estudios.departamento.cursos.index', user()->DepartamentoAcademico), 'icon' => 'pli-book','text' => 'Revisión de sumillas', 'is_title' => true, 'new' => false])
--}}
<li id="trabajador_edit">
    <a href="/password/{{user()->getId()}}/reset">
        <i class="fa fa-lock"></i>
        <span class="menu-title">
              Cambiar mi contraseña
           </span>
    </a>
</li>
<li id="trabajador_horario">
    <a href="{{route('trabajador.horario.show', [user(), config('settings')->semestre])}}">
        <i class="fa fa-calendar"></i>
        <span class="menu-title">
              Horarios
           </span>
    </a>
</li>
<li id="trabajador_horario">
    <a href="{{route('trabajador.carga.show', [user(), config('settings')->semestre])}}">
        <i class="fa fa-list"></i>
        <span class="menu-title">
              Carga académica
           </span>
    </a>
</li>
<li id="trabajador_alumnos">
    <a href="{{route('trabajador.alumnos.index', [user()])}}">
        <i class="fa fa-list"></i>
        <span class="menu-title">
              Lista de alumnos
           </span>
    </a>
</li>
<li class="list-divider"></li>
<li class="list-header">Seguridad</li>

<li id="2fa_registrar">
    <a href="{{ route('2fa.register-device') }}">
        <i class="fa fa-shield"></i>
        <span class="menu-title">
              Autenticación 2FA
           </span>
    </a>
</li>


<li class="list-divider"></li>
<li class="list-header">Asistencia</li>
@include('layout.sidebar._sidebar_item', ['id' => 'docente_asistencia', 'url' => route('asistencia.trabajador.show', user()->Trabajador),
'icon' => 'ti-check-box', 'text' => 'Registro de asistencia de estudiantes', 'is_title' => true])

@include('layout.sidebar._sidebar_item', ['id' => 'docente_asistencia2', 'url' => route('asistencia.trabajador.reporte.index', [user()->Trabajador,  config('settings')->semestre]),
'icon' => 'ti-check-box', 'text' => 'Reportes de asistencia', 'is_title' => true])
{{--
@include('layout.sidebar._sidebar_item', ['id' => 'docente_asistencia3', 'url' => route('asistencia.trabajador.reporte.regularizar', user()->Trabajador),
'icon' => 'ti-write', 'text' => 'Regularización de asistencia', 'is_title' => true])
--}}

@include('layout.sidebar._sidebar_item', [
    'id' => 'evaluaciones_docentes',
    'url' => '/evaluaciones/opinionsga/docentes',
    'icon' => 'pli-check',
    'text' => 'Encuesta Uso del SGA',
    'is_title' => true,
])

<li class="list-divider"></li>
<li class="list-header">Evaluaciones</li>

<li>
    <a href="#">
        <i class="ti-layout-accordion-list"></i>
        <span class="menu-title">Evaluaciones</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        @include('layout.sidebar._sidebar_item', ['id' => 'evaluaciones_progresos_index', 'url' => route('evaluaciones.evaluacion.index'), 'text' => 'Lista de evaluaciones', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'evaluaciones_progresos_index', 'url' => route('evaluaciones.progreso.index'), 'text' => 'Mis evaluaciones tomadas', 'is_title' => false])
    </ul>
</li>
