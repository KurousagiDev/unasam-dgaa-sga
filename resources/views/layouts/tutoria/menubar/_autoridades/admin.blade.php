<q-item-label header>Director de departamento</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Designación de tutores','icon' => 'mdi-karate', 'route' => route('tutoria.departamento.tutores.index', [user()->departamentos()->first()])])

<q-item-label header>Director de escuela</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Asignación de tutores','icon' => 'mdi-library', 'route' => route('tutoria.escuela.tutorados.index', [user()->escuelas()->first()])])

<q-item-label header>Otros</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Reportes','icon' => 'mdi-notebook-multiple', 'route' => route('tutoria.escuela.reportes.consolidados', [user()->escuelas()->first()])])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Monitoreo de sesiones','icon' => 'edit', 'route' => route('tutoria.escuela.monitoreo.index', [user()->escuelas()->first()])])
