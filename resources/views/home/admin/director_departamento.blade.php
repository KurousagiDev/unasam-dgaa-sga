<div class="row">
    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'danger', 'icon' => 'fa-search', 'text' => 'Búsqueda de docentes', 'a' => route('trabajador.index')])
    @include('home.widgets._widget_mainlink', ['size' => 6, 'bg' => 'info', 'icon' => 'fa-briefcase', 'text' => 'Silabos y fórmulas docentes',
    'a' => route('director_departamento.formula', user()->departamentos->first())])
</div>
<div class="row">
    @include('home.widgets._widget_mainlink', ['size' => 8, 'bg' => 'primary', 'icon' => 'fa-briefcase', 'text' => 'Cumplimiento de ingreso de recursos al SGA',
    'a' => route('departamento.cumplimiento.index', user()->departamentos->first())])
</div>
<div class="row">
    @include('home.widgets._widget_mainlink', ['size' => 8, 'bg' => 'mint', 'icon' => 'fa-group',
 'text' => 'Alternativas de docentes', 'desc' => 'Para alumnos que han llevado una misma materia por 3 veces con el mismo docente',
 'a' => route('departamento.report.alternativas_mismodocente', user()->departamentos->first())])
</div>
<div class="row">
    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'primary', 'icon' => 'fa-file', 'text' => 'Legajos Docentes',
  'a' => route('docente.index')])
</div>
<div class="row">
    @include('home.widgets._widget_mainlink', ['size' => 8, 'bg' => 'success', 'icon' => 'fa-group',
 'text' => 'Registro de precarga', 'desc' => 'Confirmación y distribución de precarga 2017-1',
 'a' => route('departamento.precarga.create', user()->departamentos->first())])
</div>
<div class="row">
    @include('home.widgets._widget_mainlink', ['size' => 8, 'bg' => 'success', 'icon' => 'fa-group',
 'text' => 'Ciclo de recuperación 2017-0', 'desc' => 'Registro de carga académica 2017-0',
 'a' => route('nivelacion.departamento.precarga.create', user()->departamentos->first())])
</div>
<div class="row">
    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'info', 'icon' => 'fa-download', 'text' => 'Descargar sílabos docentes', 'a' => route('silabo.export', config('settings')->semestre)])
</div>