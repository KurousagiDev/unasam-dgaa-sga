@include('layout.sidebar._sidebar_item', ['id' => 'departamento_show', 'url' => route('departamento.show', user()->departamentos->first()),
'icon' => 'ti-file', 'text' => 'Inicio', 'is_title' => true])
<li class="list-divider"></li>
<li id="tercera">
    <a href="{{route('director_departamento.formula', user()->departamentos->first())}}">
        <i class="fa fa-briefcase"></i>
           <span class="menu-title">
              <strong>Fórmulas docentes</strong>
           </span>
    </a>
</li>
<li id="malla_create">
    <a href="{{route('departamento.report.alternativas_mismodocente', user()->departamentos->first())}}">
        <i class="fa fa-cubes"></i>
           <span class="menu-title">
              <strong>Alternativas docentes</strong>
           </span>
    </a>
</li>
@include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('docente.index'),
'icon' => 'ti ti-user', 'text' => 'Legajos docentes', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'trabajador_index', 'url' => route('trabajador.index'),
'icon' => 'ti-search', 'text' => 'Buscar docentes', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'trabajador_index2', 'url' => route('departamento.cumplimiento.index', user()->departamentos->first()),
'icon' => 'ti-check-box', 'text' => 'Cumplimiento SGA', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'trabajador_index', 'url' => route('departamento.precarga.create', user()->departamentos->first()),
'icon' => 'ti-file', 'text' => 'Precarga 2017-1', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'encuesta_academica_index', 'url' => route('encuesta_academica.index'),
'icon' => 'ti-calendar', 'text' => 'Resultados encuesta 2017-1', 'is_title' => true])
{{--Plan Curricular--}}
@include('layout.sidebar._sidebar_item', ['id' => 'plan_index', 'url' => route('escuela.plancurricular.index', '01'),
'icon' => 'fa fa-file', 'text' => 'Planes curriculares', 'is_title' => true])
{{--}}
@include('layout.sidebar._sidebar_item', ['id' => 'trabajador_index', 'url' => route('nivelacion.departamento.precarga.create', user()->departamentos->first()),
'icon' => 'fa-search', 'text' => 'Carga 2017-0 - Recuperación', 'is_title' => true])
--}}