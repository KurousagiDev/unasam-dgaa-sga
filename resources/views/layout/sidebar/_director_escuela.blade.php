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
