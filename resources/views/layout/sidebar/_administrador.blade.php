<li class="list-divider"></li>
<li class="list-header">Alumnos</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'icon' => 'ti-search','text' => 'Busqueda', 'is_title' => true])
<li>
    <a href="#">
        <i class="fa fa-file-text"></i>
        <span class="menu-title">Reportes</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Contraseñas--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'password_alumno_index', 'url' => route('escuela.alumno.password.index', user()->escuelas->first()), 'text' => 'Contraseñas', 'is_title' => false])
        {{--Matriculados sin pago--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'sinpago_index', 'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()), 'text' => 'Matriculados sin pago', 'is_title' => false])
    </ul>
</li>
<li>
    <a href="#">
        <i class="ti-package"></i>
        <span class="menu-title">Procesos</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Búsqueda de alumnos--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'text' => 'Alumnos', 'is_title' => false])
        {{--Búsqueda de docentes--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'trabajador_index', 'url' => route('trabajador.index'), 'text' => 'Docentes', 'is_title' => false])
    </ul>
</li>

<li class="list-divider"></li>
<li class="list-header">Autenticación y Seguridad</li>
{{--Usuarios--}}
@include('layout.sidebar._sidebar_item', ['id' => 'user_index', 'url' => route('user.index'), 'icon' => 'fa fa-group', 'text' => 'Usuarios', 'is_title' => true])
{{--Roles--}}
@include('layout.sidebar._sidebar_item', ['id' => 'role_index', 'url' => route('rol.index'), 'icon' => 'ti-id-badge', 'text' => 'Roles', 'is_title' => true])
{{--Permisos--}}
@include('layout.sidebar._sidebar_item', ['id' => 'permiso_index', 'url' => route('permiso.index'), 'icon' => 'ti-layout-grid2-thumb', 'text' => 'Permisos', 'is_title' => true])

<li class="list-divider"></li>
<li class="list-header">Datos</li>
<li>
    <a href="#">
        <i class="ti-layout-accordion-list"></i>
        <span class="menu-title">Tablas generales</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        @include('layout.sidebar._sidebar_item', ['id' => 'semestre_index', 'url' => route('semestre.index'), 'text' => 'Semestres', 'is_title' => false])
    </ul>
</li>


{{--Legajos Docentes--}}
@include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('docente.index'),
'icon' => 'fa fa-bolt', 'text' => 'Legajos docentes', 'is_title' => true])
{{--Alumnos en riesgo acdémico--}}
@include('layout.sidebar._sidebar_item', ['id' => 'riesgoacademico_index', 'url' => route('report.terceravez'),
'icon' => 'fa fa-briefcase', 'text' => 'Alumnos en riesgo académico', 'is_title' => true])
{{--Tercera vez mismo docente--}}
@include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('report.terceravez_mismodocente'),
'icon' => 'fa fa-book', 'text' => 'Tercera vez con el mismo docente', 'is_title' => true])
{{--Alternativas docentes--}}
@include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('escuela.report.alternativas_mismodocente', user()->escuelas->first()),
'icon' => 'fa fa-group', 'text' => 'Alternativas docentes', 'is_title' => true])
{{--Plan Curricular--}}
@include('layout.sidebar._sidebar_item', ['id' => 'plan_index', 'url' => route('escuela.plancurricular.index', user()->escuelas->first()),
'icon' => 'fa fa-file', 'text' => 'Plan curricular', 'is_title' => true])
{{--Horarios--}}
@include('layout.sidebar._sidebar_item', ['id' => 'plan_index', 'url' => route('escuela.horario.index', user()->escuelas->first()),
'icon' => 'fa fa-table', 'text' => 'Horarios', 'is_title' => true])

