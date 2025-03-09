{{--
<q-item-label header>Presidente del comité de tutoría</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Monitoreo de sesiones','icon' => 'edit', 'route' => route('tutoria.escuela.monitoreo.index', [user()->escuelas()->first()])])

<q-item-label header>Docente tutor</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Tutorados','icon' => 'edit', 'route' => route('tutoria.trabajador.tutorados.index', ['ACO026'])])

<q-item-label header>Estudiante</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Ficha de perfil','icon' => 'edit', 'route' => route('tutoria.alumno.ficha.create', ['102.2502.061'])])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Encuesta de satisfacción','icon' => 'edit', 'route' => route('tutoria.departamento.tutores.index', [user()->departamentos()->first()]), 'new' => true])

@include('layouts.tutoria.menubar._list_item', ['title' => 'Atenciones especializadas','icon' => 'edit', 'route' => route('tutoria.departamento.tutores.index', [user()->departamentos()->first()]), 'new' => true])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Monitoreo de sesiones','icon' => 'edit', 'route' => route('tutoria.escuela.monitoreo.index', [user()->escuelas()->first()])])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Reportes','icon' => 'edit', 'route' => route('tutoria.escuela.reportes.consolidados', [user()->escuelas()->first()])])

<q-item-label header>Supervisor del comité de tutoría</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Supervisión al docente tutor','icon' => 'edit', 'route' => route('tutoria.departamento.tutores.index', [user()->departamentos()->first()]), 'new' => true])
--}}
<q-item-label header>Director de departamento</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Migración de tutores','icon' => 'mdi-arrow-collapse-right', 'route' => route('tutoria.departamento.tutores.migrar', [user()->departamentos()->first()]), 'new' => true])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Designación de tutores','icon' => 'mdi-account-convert', 'route' => route('tutoria.departamento.tutores.index', [user()->departamentos()->first()])])

<q-item-label header>Director de escuela</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Migración de tutorados','icon' => 'mdi-arrow-expand-right', 'route' => route('tutoria.escuela.tutorados.migrar', [user()->escuelas()->first()]), 'new' => true])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Asignación de tutorados','icon' => 'mdi-account-child', 'route' => route('tutoria.escuela.tutorados.index', [user()->escuelas()->first()])])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Reportes','icon' => 'mdi-chart-areaspline', 'route' => route('tutoria.escuela.reportes.consolidados', [user()->escuelas()->first()]), 'new' => true])

<q-item-label header>Bienestar universitario</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Atención de derivaciones','icon' => 'mdi-forwardburger', 'route' => route('tutoria.bienestar.derivaciones.index'), 'new' => true])
