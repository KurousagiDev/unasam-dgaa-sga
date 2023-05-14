<q-item-label header>Bienestar universitario</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Derivaciones','icon' => 'done_all', 'route' => route('tutoria.bienestar.derivaciones.index')])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Monitoreo de sesiones','icon' => 'edit', 'route' => route('tutoria.escuela.monitoreo.index', [user()->escuelas()->first()])])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Reportes','icon' => 'edit', 'route' => route('tutoria.escuela.reportes.consolidados', [user()->escuelas()->first()])])
