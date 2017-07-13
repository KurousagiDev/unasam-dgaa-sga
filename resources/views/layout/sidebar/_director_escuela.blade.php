<li class="list-header">Alumnos</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'icon' => 'ti-search','text' => 'Búsqueda', 'is_title' => true])
<li>
    <a href="#">
        <i class="fa fa-file-pdf-o"></i>
        <span class="menu-title">Reportes</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Contraseñas--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'password_alumno_index', 'url' => route('escuela.alumno.password.index', user()->escuelas->first()), 'text' => 'Contraseñas', 'is_title' => false])
        {{--Matriculados sin pago--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'sinpago_index', 'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()), 'text' => 'Matriculados sin pago', 'is_title' => false])
        {{--Alumnos en riesgo acdémico--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'riesgoacademico_index', 'url' => route('report.terceravez'), 'text' => 'Riesgo académico', 'is_title' => false])
        {{--Tercera vez mismo docente--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('report.terceravez_mismodocente'), 'text' => 'Tercera vez con el mismo docente', 'is_title' => false])
        {{--Matriculas Eliminadas--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'docente_index2', 'url' => route('escuela.cruces.index', [user()->escuelas()->first()->getId()]), 'text' => 'Matriculas Eliminadas', 'is_title' => false])
    </ul>
</li>
<li class="list-divider"></li>

<li class="list-header">Escuela</li>
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_horario_index', 'url' => route('escuela.horario.index', user()->escuelas->first()), 'icon' => 'ti-calendar','text' => 'Programación de horarios', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_horario_index', 'url' => route('escuela.horario.index', user()->escuelas->first()), 'icon' => 'ti-printer','text' => 'Impresión de horarios', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_plancurricular_index', 'url' => route('escuela.plancurricular.index', user()->escuelas->first()),'icon' => 'ti-agenda', 'text' => 'Planes curriculares', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_plancurricular_index', 'url' => route('escuela.plancurricular.index', user()->escuelas->first()),'icon' => 'ti-control-backward', 'text' => 'Reportes históricos', 'is_title' => true])
<li class="list-divider"></li>

<li class="list-header">Reportes</li>



<li>
    <a href="#">
        <i class="fa fa-file-pdf-o"></i>
        <span class="menu-title">Reportes</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Contraseñas--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_encuesta_index', 'url' => route('escuela.encuesta.index', user()->escuelas->first()), 'text' => 'Reporte Encuestas Alumno', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'password_alumno_index', 'url' => route('escuela.alumno.password.index', user()->escuelas->first()), 'text' => 'Matriculados por cursos', 'is_title' => false])
        {{--Matriculados sin pago--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'sinpago_index', 'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()), 'text' => 'Matriculados por grupo', 'is_title' => false])
        {{--Alumnos en riesgo acdémico--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'riesgoacademico_index', 'url' => route('report.terceravez'), 'text' => 'Matriculados general', 'is_title' => false])
        {{--Tercera vez mismo docente--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('report.terceravez_mismodocente'), 'text' => 'Tercera vez con el mismo docente', 'is_title' => false])
        {{--Matriculas Eliminadas--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'docente_index2', 'url' => route('escuela.cruces.index', [user()->escuelas()->first()->getId()]), 'text' => 'Matriculas Eliminadas', 'is_title' => false])
    </ul>
</li>
<li class="list-divider"></li>

{{--Búsqueda de alumnos--}}
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'icon' => 'ti-search','text' => 'Búsqueda de alumnos', 'is_title' => true])
{{--Contraseñas alumnos--}}
@include('layout.sidebar._sidebar_item', ['id' => 'password_alumno_index', 'url' => route('escuela.alumno.password.index', user()->escuelas->first()),
'icon' => 'fa fa-lock', 'text' => 'Contraseñas de alumnos', 'is_title' => true])
{{--Matriculados sin pago--}}
@include('layout.sidebar._sidebar_item', ['id' => 'sinpago_index', 'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()),
'icon' => 'fa fa-remove', 'text' => 'Matriculados sin pago', 'is_title' => true])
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

{{--Reportes de alumnos--}}
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'),
'icon' => 'fa fa-search', 'text' => 'Reportes de alumnos', 'is_title' => true])

@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index2', 'url' => route('escuela.cruces.index', [user()->escuelas()->first()->getId()]),
'icon' => 'fa fa-search', 'text' => 'Matriculas eliminadas por cruce de horario', 'is_title' => true])
