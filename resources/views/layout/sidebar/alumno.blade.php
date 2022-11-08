<li class="list-header">Alumno</li>
{{-- Ver el perfil del alumno --}}
<li id="alumno_show">
    <a href="{{ route('alumno.show', [user()]) }}">
        <i class="fa fa-user"></i>
        <span class="menu-title">Ver Perfil</span>
    </a>
</li>
{{-- Editar el perfil del alumno --}}
<li id="alumno_edit">
    <a href="{{ route('alumno.edit', [user()]) }}">
        <i class="fa fa-edit"></i>
        <span class="menu-title">Editar Perfil</span>
    </a>
</li>
{{-- Modificar el password del alumno --}}
<li id="alumno_edit">
    <a href="{{ route('alumno.password.index', [user()]) }}">
        <i class="fa fa-lock"></i>
        <span class="menu-title">Cambio de contraseña</span>
    </a>
</li>

{{-- Reportes del Alumno --}}
<li class="list-divider"></li>


<li class="list-header">Reportes</li>

@include('layout.sidebar._sidebar_item', [
    'id' => 'plan_index',
    'url' => route('alumno.reportes', user()),
    'icon' => 'pli-pie-chart-3',
    'text' => 'Todos los reportes',
    'is_title' => true,
])

<li>
    <a href="#">
        <i class="fa fa-bar-chart"></i>
        <span class="menu-title">Actuales</span>
        <i class="arrow"></i>
    </a>

    <ul class="collapse">
        <li>
            <a href="{{ route('alumno.matricula.index', [user()->getId()]) }}">Ficha
                de Matricula</a>
        </li>
        <li><a href="{{ route('alumno.nota.index', user()) }}">Avance de Notas</a></li>
        <li>
            <a href="#">Consolidado de Notas<i class="arrow"></i></a>
            <ul class="collapse" aria-expanded="false">
                <li>
                    <a href="{{ route('alumno.consolidado_notas.show', [user()->getId(), config('settings')->semestre, 'tipo' => 'aprobados']) }}">
                        Cursos aprobados
                    </a>
                </li>
                <li>
                    <a
                       href="{{ route('alumno.consolidado_notas.show', [user()->getId(), config('settings')->semestre, 'tipo' => 'historico']) }}">Histórico</a>
                </li>
            </ul>
        </li>
        <li><a href="{{ route('alumno.boleta_notas.show', [user()->getId(), config('settings')->semestre]) }}">Boleta de
                notas general</a></li>
        <li><a href="{{ route('alumno.rci.show', user()) }}">RCI</a></li>
        <li><a href="{{ route('alumno.cursos_faltantes.show', user()) }}">Cursos faltantes</a></li>
        <li><a href="{{ route('alumno.veces_llevadas.show', user()) }}">Veces desaprobadas</a></li>
        <li><a href="{{ route('alumno.cuadro_meritos.index', user()) }}">Cuadro de méritos</a></li>
    </ul>
</li>

{{-- Sílabos --}}

<li>
    <a href="{{ route('alumno.silabo.index', [user()->getId()]) }}">
        <i class="fa fa-file-pdf-o"></i>
        <span class="menu-title">Sílabos</span>
    </a>
</li>

{{-- Curricula --}}
@include('layout.sidebar._sidebar_item', [
    'id' => 'plan_index',
    'url' => route('escuela.plancurricular.index', user()->escuela),
    'icon' => 'pli-bookmark',
    'text' => 'Plan curricular',
    'is_title' => true,
])


<li class="list-header">Procesos</li>
{{-- Matricula--}}

@if (config('settings.matricula'))
    <li>
        <a href="{{ route('alumno.matricula.create', user()) }}">
            <i class="fa fa-newspaper-o"></i>
            <span class="menu-title">Intención de matrícula {{ config('settings.semestre') }}</span>
            <!--span class="label label-success pull-right">N</span-->
        </a>
    </li>
@endif
@if (user()->Activo && !in_array(user()->proceso_ingreso, ['2021-2', '2022-1']))
    
    @include('layout.sidebar._sidebar_item', [
        'id' => 'evaluaciones_estudiantes',
        'url' => '/evaluaciones/seguimiento/estudiantes',
        'icon' => 'pli-check',
        'text' => 'Cuestionario seguimiento',
        'is_title' => true,
    ])
@endif
{{-- Prematricula --}}
@if (config('settings.prematricula'))
    <li>
        <a href="{{ route('alumno.prematricula.create', user()) }}">
            <i class="fa fa-newspaper-o"></i>
            <span class="menu-title">Prematrícula {{ config('settings.semestre') }}</span>
            <!--span class="label label-success pull-right">N</span-->
        </a>
    </li>
@endif
{{-- Sílabos --}}

{{-- Horarios --}}
<li>
    <a href="{{ route('alumno.matricula.index', [user()->getId()]) }}">
        <i class="fa fa-calendar"></i>
        <span class="menu-title">Horarios</span>
    </a>
</li>

{{-- Encuesta --}}
<li>
    <a href="{{ route('alumno.encuesta.index', [user()]) }}">
        <i class="fa fa-check-circle-o"></i>
        <span class="menu-title">Encuesta académica</span>
    </a>
</li>
<li>
    <a href="#">
        <i class="fa fa-file-text-o"></i>
        <span class="menu-title">Fichas socioeconómicas</span>
        <i class="arrow"></i>
    </a>

    <ul class="collapse">
        <li id="ficha_index">
            <a href="{{ route('alumno.ficha.index', user()) }}">
                <i class="fa fa-files-o"></i>
                <span class="menu-title">
                    <strong>Ver mis fichas</strong>
                </span>
            </a>
        </li>

        <li id="ficha_create">
            <a href="{{ route('alumno.ficha.create', user()) }}">
                <i class="fa fa-plus"></i>
                <span class="menu-title">
                    <strong>Nueva ficha</strong>
                </span>
            </a>
        </li>
    </ul>
</li>

<li class="list-header">Tesorería</li>

@include('layout.sidebar._sidebar_item', [
    'id' => 'alumno_voucher_create',
    'url' => '/alumno/' . user()->getId() . '/voucher/' . config('settings.semestre'),
    'icon' => 'pli-receipt',
    'text' => 'Registro de
váuchers',
    'is_title' => true,
])
@include('layout.sidebar._sidebar_item', [
    'id' => 'alumno_voucher_index',
    'url' => '/alumno/' . user()->getId() . '/vouchers',
    'icon' => 'pli-basket-coins',
    'text' => 'Listado de váuchers',
    'is_title' => true,
])


{{-- }}
<li class="list-header">Trámites</li>
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_alumno_solicitudes', 'url' => route('tramites.alumnos.solicitudes.create', user()->getId()), 'icon' => 'pli-notepad','text' =>
'FUT', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_alumno_retiro_materias', 'url' => route('tramites.alumnos.retiro_materias.create', user()->getId()), 'icon' => 'pli-file-delete','text' =>
'Retiro de materias', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_alumno_retiro_semestre', 'url' => route('tramites.alumnos.retiro_semestre.create', user()->getId()), 'icon' => 'pli-inbox-out','text' =>
'Retiro de semestre', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_alumno_retiro_semestre', 'url' => route('tramites.alumnos.academicos.index', user()->getId()), 'icon' => 'pli-folder-archive','text' =>
'Administración académica', 'is_title' => true]) --}}
