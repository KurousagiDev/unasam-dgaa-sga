<div class="row">
    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'warning', 'icon' => 'fa-search', 'text' => 'Búsqueda de alumnos', 'a' => route('alumno.index')])
    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'danger', 'icon' => 'fa-search', 'text' => 'Búsqueda de docentes', 'a' => route('trabajador.index')])

    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'info', 'icon' => 'fa-group', 'text' => 'Fotos de los alumnos', 'a' => route('report.alumno.fotos')])

</div>
<div class="row">
    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'mint', 'icon' => 'fa-briefcase', 'text' => 'Alumnos desaprobados por 2, 3 y 4 veces', 'a' => route('report.terceravez')])
    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'purple', 'icon' => 'fa-book', 'text' => 'Tercera vez con el mismo docente', 'a' => route('report.terceravez_mismodocente')])
    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'mint', 'icon' => 'fa-check', 'text' => 'Validacion de DNI', 'a' => route('escuela.dni.index', [user()->escuelas()->first()->getId()])])
</div>
<div class="row">
    @include('home.widgets._widget_mainlink', ['size' => 8, 'bg' => 'danger', 'icon' => 'fa-group',
    'text' => 'Alternativas de docentes', 'desc' => 'Para alumnos que han llevado un mismo curso por 3 veces con el mismo docente', 'a' => route('escuela.report.alternativas_mismodocente', user()->escuelas->first())])
</div>
<div class="row">
    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'primary', 'icon' => 'fa-file', 'text' => 'Legajos Docentes',
    'a' => route('docente.index')])
    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'success', 'icon' => 'fa-file', 'text' => 'Estimación de matricula',
    'a' => route('escuela.matricula.comparacion', user()->escuelas()->first())])

</div>
<div class="row">
    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'info', 'icon' => 'fa-download', 'text' => 'Descargar fotos de los alumnos', 'a' => route('alumno.foto.export', config('settings')->semestre)])
    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'info', 'icon' => 'fa-download', 'text' => 'Descargar sílabos docentes', 'a' => route('silabo.export', config('settings')->semestre)])
</div>

<div class="row">
    @include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'info', 'icon' => 'fa-file', 'text' => 'Resoluciones', 'a' => '/resolucion'])
</div>

<div class="row">
    @include('home.widgets._widget_mainlink_small', ['size' => 8, 'bg' => 'danger', 'icon' => 'fa-external-link',
    'text' => 'Matriculas eliminadas por cruces de horario', 'a' => route('escuela.cruces.index', [user()->escuelas()->first()->getId()])])
</div>
