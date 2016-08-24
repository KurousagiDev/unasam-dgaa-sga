@include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'warning', 'icon' => 'fa-search', 'text' => 'Búsqueda de alumnos', 'a' => route('alumno.index')])
@include('home.widgets._widget_mainlink', ['size' => 4, 'bg' => 'info', 'icon' => 'fa-group', 'text' => 'Fotos de los alumnos', 'a' => route('report.alumno.fotos')])
