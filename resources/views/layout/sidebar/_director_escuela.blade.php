{{--Contraseñas alumnos--}}
@include('layout.sidebar._sidebar_item', ['id' => 'password_alumno_index', 'url' => route('escuela.alumno.password.index', user()->escuelas->first()),
'icon' => 'fa-lock', 'text' => 'Contraseñas de alumnos', 'is_title' => false])
{{--Matriculados sin pago--}}
@include('layout.sidebar._sidebar_item', ['id' => 'sinpago_index', 'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()),
'icon' => 'fa-remove', 'text' => 'Matriculados sin pago', 'is_title' => false])
{{--Alumnos en riesgo acdémico--}}
@include('layout.sidebar._sidebar_item', ['id' => 'riesgoacademico_index', 'url' => route('report.terceravez'),
'icon' => 'fa-briefcase', 'text' => 'Alumnos en riesgo académico', 'is_title' => false])
{{--Tercera vez mismo docente--}}
@include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('report.terceravez_mismodocente'),
'icon' => 'fa-book', 'text' => 'Tercera vez con el mismo docente', 'is_title' => false])
{{--Alternativas docentes--}}
@include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('escuela.report.alternativas_mismodocente', user()->escuelas->first()),
'icon' => 'fa-group', 'text' => 'Alternativas docentes', 'is_title' => false])
{{--Plan Curricular--}}
@include('layout.sidebar._sidebar_item', ['id' => 'plan_index', 'url' => route('escuela.plancurricular.index', user()->escuelas->first()),
'icon' => 'fa-file', 'text' => 'Plan curricular', 'is_title' => false])
{{--Horarios--}}
@include('layout.sidebar._sidebar_item', ['id' => 'plan_index', 'url' => route('escuela.horario.index', user()->escuelas->first()),
'icon' => 'fa-table', 'text' => 'Horarios', 'is_title' => false])

{{--Reportes de alumnos--}}
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'),
'icon' => 'fa-search', 'text' => 'Reportes de alumnos', 'is_title' => false])
