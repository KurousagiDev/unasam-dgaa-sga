{{--Legajos Docentes--}}
@include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('docente.index'),
'icon' => 'fa-bolt', 'text' => 'Legajos docentes', 'is_title' => false])
{{--Alumnos en riesgo acdémico--}}
@include('layout.sidebar._sidebar_item', ['id' => 'riesgoacademico_index', 'url' => route('report.terceravez'),
'icon' => 'fa-briefcase', 'text' => 'Alumnos en riesgo académico', 'is_title' => false])
{{--Tercera vez mismo docente--}}
@include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('report.terceravez_mismodocente'),
'icon' => 'fa-book', 'text' => 'Tercera vez con el mismo docente', 'is_title' => false])
{{--Alternativas docentes--}}
@include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('escuela.report.alternativas_mismodocente', user()->escuelas->first()),
'icon' => 'fa-group', 'text' => 'Alternativas docentes', 'is_title' => false])
