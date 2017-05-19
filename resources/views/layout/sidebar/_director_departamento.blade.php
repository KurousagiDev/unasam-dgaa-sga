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
'icon' => 'fa-bolt', 'text' => 'Legajos docentes', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'trabajador_index', 'url' => route('trabajador.index'),
'icon' => 'fa-search', 'text' => 'Buscar docentes', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'trabajador_index2', 'url' => route('departamento.report.alternativas_mismodocente', user()->departamentos->first()),
'icon' => 'fa-search', 'text' => 'Cumplimiento SGA', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'trabajador_index', 'url' => route('departamento.precarga.create', user()->departamentos->first()),
'icon' => 'fa-search', 'text' => 'Precarga 2017-1', 'is_title' => true])
{{--}}
@include('layout.sidebar._sidebar_item', ['id' => 'trabajador_index', 'url' => route('nivelacion.departamento.precarga.create', user()->departamentos->first()),
'icon' => 'fa-search', 'text' => 'Carga 2017-0 - Recuperación', 'is_title' => true])
--}}