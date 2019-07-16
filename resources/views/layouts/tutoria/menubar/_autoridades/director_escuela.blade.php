<q-item-label header>Director de escuela</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Asignación de tutores','icon' => 'mdi-library', 'route' => route('tutoria.escuela.tutorados.index', [user()->escuelas()->first()])])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Monitoreo de sesiones','icon' => 'edit', 'route' => route('tutoria.escuela.monitoreo.index', [user()->escuelas()->first()])])
