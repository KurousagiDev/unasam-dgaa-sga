<div class="row">
    @include('home.widgets._widget_mainlink_small', ['size' => 6, 'bg' => 'mint', 'icon' => 'fa-briefcase', 'text' => 'Alumnos con riesgo académico', 'a' => route('report.terceravez')])
    @include('home.widgets._widget_mainlink_small', ['size' => 4, 'bg' => 'purple', 'icon' => 'fa-book', 'text' => 'Tercera vez con el mismo docente', 'a' => route('report.terceravez_mismodocente')])
</div>
<div class="row">
    @include('home.widgets._widget_mainlink_small', ['size' => 8, 'bg' => 'danger', 'icon' => 'fa-group',
    'text' => 'Alternativas de docentes', 'desc' => 'Para alumnos que han llevado una misma materia por 3 veces con el mismo docente', 'a' => route('escuela.report.alternativas_mismodocente', user()->escuelas->first())])
</div>
<div class="row">
    @include('home.widgets._widget_mainlink_small', ['size' => 4, 'bg' => 'info', 'icon' => 'fa-file', 'text' => 'Plan Curricular', 'a' => route('escuela.plancurricular.index', user()->escuelas->first())])
    @include('home.widgets._widget_mainlink_small', ['size' => 4, 'bg' => 'pink', 'icon' => 'fa-lock', 'text' => 'Contraseñas de alumnos', 'a' => route('escuela.alumno.password.index', user()->escuelas->first())])
    @include('home.widgets._widget_mainlink_small', ['size' => 4, 'bg' => 'primary', 'icon' => 'fa-file', 'text' => 'Horarios', 'a' => route('escuela.horario.index', user()->escuelas->first())])
</div>
{{--
@include('home.widgets._widget_mainlink_small', ['size' => 4, 'bg' => 'danger', 'icon' => 'fa-remove', 'text' => 'Docentes sin formulas o notas', 'a' => route('report.silabo', user()->escuelas->first())])
@include('home.widgets._widget_mainlink_small', ['size' => 4, 'bg' => 'purple', 'icon' => 'fa-book', 'text' => 'Docentes que subieron sus sílabos', 'a' => route('report.silabo', user()->escuelas->first())])

@include('home.widgets._widget_mainlink_small', ['size' => 4, 'bg' => 'primary', 'icon' => 'fa-table', 'text' => 'Malla curricular', 'a' => route('escuela.malla.edit', [
user()->escuelas->first(), App\Curricula::where('Escuela', user()->escuelas()->first()->getId())->where('Vigente',1)->first()->Curricula
])])

@include('home.widgets._widget_mainlink_small', ['size' => 4, 'bg' => 'warning', 'icon' => 'fa-cubes', 'text' => 'Proyección de matrícula', 'a' => route('escuela.matricula.proyeccion', user()->escuelas->first())])

--}}

<div class="row">
@include('home.widgets._widget_mainlink_small', ['size' => 8, 'bg' => 'success', 'icon' => 'fa-search', 'text' => 'Búsqueda de alumnos para matrícula', 'a' => route('alumno.index')])
</div>
<div class="row">
@include('home.widgets._widget_mainlink_small', ['size' => 4, 'bg' => 'mint', 'icon' => 'fa-external-link',
'text' => 'Programación de horarios', 'a' => 'http://104.196.164.66'])
</div>
<div class="row">
    @include('home.widgets._widget_mainlink_small', ['size' => 8, 'bg' => 'danger', 'icon' => 'fa-external-link',
    'text' => 'Matriculas eliminadas por cruces de horario', 'a' => route('escuela.cruces.index', [user()->escuelas()->first()->getId()])])
</div>
