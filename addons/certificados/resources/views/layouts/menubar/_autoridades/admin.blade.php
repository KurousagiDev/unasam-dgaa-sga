<q-item-label header>Director de departamento</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Designación de tutores','icon' => 'mdi-karate', 'route' => route('tutoria.departamento.tutores.index', [user()->departamentos()->first()])])
<q-item-label header>Director de escuela</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Asignación de tutores','icon' => 'mdi-library', 'route' => route('tutoria.escuela.tutorados.index', [user()->escuelas()->first()])])
<q-item-label header>Procesos</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Derivaciones','icon' => 'done_all', 'route' => route('tutoria.bienestar.derivaciones.index')])
<q-item-label header>Otros</q-item-label>
@include('layouts.tutoria.menubar._list_item', ['title' => 'Reportes','icon' => 'mdi-notebook-multiple', 'route' => route('tutoria.escuela.reportes.consolidados')])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Documentos','icon' => 'mdi-notebook-multiple', 'route' => route('tutoria.escuela.reportes.documentos')])
@include('layouts.tutoria.menubar._list_item', ['title' => 'Monitoreo de sesiones','icon' => 'edit', 'route' => route('tutoria.escuela.monitoreo.index', [user()->escuelas()->first()])])
